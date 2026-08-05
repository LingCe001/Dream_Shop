@extends('layout.backend')

@section('title', 'Add Stock')

@section('content')
@php
    $lowStockProducts = $products->filter(fn ($p) => (int) $p->Qty < 5)->sortBy('Qty');
    $okProducts = $products->filter(fn ($p) => (int) $p->Qty >= 5)->sortBy('Name');
    $oldIds = collect(old('product_ids', []))->map(fn ($id) => (string) $id);
@endphp

<h1 class="mt-2 mb-3">Add Stock</h1>

@if($lowStockProducts->isNotEmpty())
<div class="alert alert-danger d-flex align-items-center mb-3 col-lg-6" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <div>
        <strong>{{ $lowStockProducts->count() }} product(s)</strong> have stock below 5 —
        they are highlighted in red in the list below.
    </div>
</div>
@endif

<div class="card shadow col-lg-6">
    <div class="card-body">
        <form method="POST" action="{{ route('stock.store') }}" id="stock-add-form">
            @csrf

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label mb-0">Product <span class="text-danger">*</span></label>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-outline-secondary" id="btn-select-all">Select all</button>
                        <button type="button" class="btn btn-outline-secondary" id="btn-clear-all">Clear</button>
                    </div>
                </div>
                <div class="form-text mb-2">Check one or more products to add stock.</div>

                <div class="product-check-list border rounded" id="product-check-list">
                    @if($lowStockProducts->isNotEmpty())
                    <div class="product-check-group-label text-danger">
                        ⚠ Need more stock (qty below 5)
                    </div>
                    @foreach($lowStockProducts as $product)
                    <label class="product-check-item low-stock-item {{ $oldIds->contains((string) $product->ID) ? 'is-checked' : '' }}">
                        <input type="checkbox"
                               name="product_ids[]"
                               value="{{ $product->ID }}"
                               class="form-check-input product-check"
                               data-low-stock="1"
                               data-qty="{{ $product->Qty }}"
                               @checked($oldIds->contains((string) $product->ID))>
                        <span class="product-check-name">{{ $product->Name }}</span>
                        <span class="product-check-meta">
                            qty: {{ $product->Qty }}
                            <span class="badge bg-danger ms-1">need more stock now</span>
                        </span>
                    </label>
                    @endforeach
                    @endif

                    @if($okProducts->isNotEmpty())
                    <div class="product-check-group-label">
                        In stock (OK)
                    </div>
                    @foreach($okProducts as $product)
                    <label class="product-check-item {{ $oldIds->contains((string) $product->ID) ? 'is-checked' : '' }}">
                        <input type="checkbox"
                               name="product_ids[]"
                               value="{{ $product->ID }}"
                               class="form-check-input product-check"
                               data-qty="{{ $product->Qty }}"
                               @checked($oldIds->contains((string) $product->ID))>
                        <span class="product-check-name">{{ $product->Name }}</span>
                        <span class="product-check-meta text-muted">current qty: {{ $product->Qty }}</span>
                    </label>
                    @endforeach
                    @endif
                </div>

                <div id="selected-hint" class="mt-2 small text-muted">
                    Selected: <strong id="selected-count">0</strong> product(s)
                </div>
                <div id="low-stock-hint" class="low-stock-select-hint mt-2 d-none" role="status">
                    need more stock now
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Qty to add <span class="text-danger">*</span></label>
                <input type="number" name="Qty" class="form-control" value="{{ old('Qty', 1) }}" min="1" required>
                <div class="form-text">Same quantity will be added to every checked product.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="Date" class="form-control"
                       value="{{ old('Date', date('Y-m-d')) }}" required>
            </div>

            <button type="submit" class="btn btn-success" id="btn-submit-stock">Add Stock</button>
            <a href="{{ route('stock.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    var $checks = $('.product-check');
    var $count = $('#selected-count');
    var $hint = $('#low-stock-hint');
    var $submit = $('#btn-submit-stock');

    function updateSelectionUI() {
        var $checked = $checks.filter(':checked');
        var n = $checked.length;
        $count.text(n);
        $submit.prop('disabled', n === 0);

        $checks.each(function () {
            $(this).closest('.product-check-item').toggleClass('is-checked', this.checked);
        });

        var lowCount = $checked.filter('[data-low-stock="1"]').length;
        if (lowCount > 0) {
            $hint.removeClass('d-none').text(
                lowCount + ' selected product(s) need more stock now'
            );
        } else {
            $hint.addClass('d-none');
        }
    }

    $checks.on('change', updateSelectionUI);

    $('#btn-select-all').on('click', function () {
        $checks.prop('checked', true);
        updateSelectionUI();
    });

    $('#btn-clear-all').on('click', function () {
        $checks.prop('checked', false);
        updateSelectionUI();
    });

    $('#stock-add-form').on('submit', function (e) {
        if ($checks.filter(':checked').length === 0) {
            e.preventDefault();
            alert('Please select at least one product.');
        }
    });

    updateSelectionUI();
});
</script>
@endpush
