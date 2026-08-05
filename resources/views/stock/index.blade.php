@extends('layout.backend')

@section('title', 'Stock')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">Stock Page</h1>
        <p class="text-muted mb-0">Admin &amp; manager only</p>
    </div>
    <a href="{{ route('stock.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add Stock
    </a>
</div>

@php
    $lowStockItems = $products->filter(fn ($p) => (int) $p->Qty < 5);
    $showLowStockAlert = request()->boolean('low_stock') && $lowStockItems->isNotEmpty();
@endphp

@if($showLowStockAlert)
<div class="alert alert-danger d-flex align-items-center mb-3" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <div>
        <strong>{{ $lowStockItems->count() }} product(s)</strong> have stock below 5.
        Items below are highlighted in red — please restock soon.
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-lg-5">
        <div class="card shadow" id="current-quantities">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Current Product Quantities</span>
                @if($lowStockItems->isNotEmpty())
                    <span class="badge bg-danger">{{ $lowStockItems->count() }} need stock</span>
                @endif
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        @php $isLow = (int) $product->Qty < 5; @endphp
                        <tr class="{{ $isLow ? 'low-stock-row' : '' }}"
                            @if($isLow) id="low-stock-{{ $product->ID }}" @endif>
                            <td class="{{ $isLow ? 'text-white fw-semibold' : '' }}">{{ $product->Name }}</td>
                            <td class="{{ $isLow ? 'text-white' : '' }}">{{ $product->category->Name ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $isLow ? 'bg-light text-danger' : ($product->Qty > 0 ? 'bg-success' : 'bg-danger') }}">
                                    {{ $product->Qty }}
                                </span>
                            </td>
                            <td>
                                @if($isLow)
                                    <span class="low-stock-msg">need more stock now</span>
                                @else
                                    <span class="text-success small">OK</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow">
            <div class="card-header">Stock In History</div>
            <div class="card-body">
                <table id="myTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Qty Added</th>
                            <th>Date</th>
                            <th>Added By</th>
                            <th width="90">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stocks as $stock)
                        <tr>
                            <td>{{ $stock->ID }}</td>
                            <td>{{ $stock->ProductName }}</td>
                            <td>{{ $stock->Qty }}</td>
                            <td>{{ $stock->Date?->format('Y-m-d') }}</td>
                            <td>
                                @if($stock->AddedByName)
                                    <span class="badge bg-primary">{{ $stock->AddedByName }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('stock.destroy', $stock) }}" method="POST"
                                      onsubmit="return confirm('Delete this stock record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    new DataTable('#myTable');

    @if(request()->boolean('low_stock'))
    var $target = $('#current-quantities');
    if ($target.length) {
        $('html, body').animate({ scrollTop: $target.offset().top - 80 }, 400);
        $('tr.low-stock-row').addClass('low-stock-flash');
    }
    @endif
});
</script>
@endpush
