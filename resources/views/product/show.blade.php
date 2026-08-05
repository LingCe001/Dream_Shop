@extends('layout.backend')

@section('title', 'Product Details')

@section('content')
@php
    $canManage = auth()->user()->hasLevel(['admin', 'manager']);
    $isSales = auth()->user()->isSales();
    $isLow = $product->isLowStock();
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">{{ $product->Name }}</h1>
    <div>
        @if($canManage)
            <a href="{{ route('product.edit', $product) }}" class="btn btn-warning">Edit</a>
        @endif
        @if($isSales && $isLow)
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#msgModal">
                <i class="fas fa-envelope me-1"></i> Message Manager / Admin
            </button>
        @endif
        <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

@if($isLow)
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle me-1"></i>
    <strong>Low stock</strong> — qty is {{ $product->Qty }} (below 5). Please request more stock.
</div>
@endif

<div class="row g-4">
    <div class="col-md-4">
        <div class="product-detail-frame mx-auto">
            @if($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->Name }}">
            @else
                <div class="product-img-placeholder">
                    <i class="fas fa-image fa-3x"></i>
                </div>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <p><strong>Category:</strong> {{ $product->category->Name ?? '—' }}</p>
                <p>
                    <strong>Qty:</strong> {{ $product->Qty }}
                    @if($isLow)
                        <span class="badge bg-danger ms-1">need more stock now</span>
                    @else
                        <span class="badge bg-success ms-1">OK</span>
                    @endif
                </p>
                <p><strong>Price:</strong> ${{ number_format($product->Price, 2) }}</p>
                <p><strong>Barcode:</strong> <code>{{ $product->Barcode ?: '—' }}</code></p>
                @if($product->Barcode)
                <div class="barcode-box mt-2 p-3 border rounded bg-white text-center">
                    <svg id="product-barcode"></svg>
                    <div class="small text-muted mt-1">{{ $product->Barcode }}</div>
                </div>
                @endif
                @if($canManage)
                <p class="mb-0 mt-3"><strong>Image file:</strong> {{ $product->Imgae ?: '—' }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if($isSales && $isLow)
<div class="modal fade" id="msgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('stock-messages.store') }}" class="modal-content">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->ID }}">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Message Manager / Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Message</label>
                <textarea name="Message" class="form-control" rows="3">Please add more stock for "{{ $product->Name }}" (current qty: {{ $product->Qty }}).</textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Send Message</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($product->Barcode)
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
JsBarcode('#product-barcode', @json($product->Barcode), {
    format: 'CODE128',
    displayValue: false,
    height: 60,
    margin: 8,
    width: 2
});
</script>
@endif
@endpush
