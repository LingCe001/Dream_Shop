@extends('layout.backend')

@section('title', 'Buy '.$product->Name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">Buy: {{ $product->Name }}</h1>
        <p class="text-muted mb-0">Set quantity → place order → pay with bank QR → wait for staff confirm</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-store me-1"></i> Back to Shop
    </a>
</div>

<div class="row g-4">
    <div class="col-md-5">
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

    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <i class="fas fa-shopping-cart me-1"></i> Order details
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Product:</strong> {{ $product->Name }}</p>
                <p class="mb-1"><strong>Category:</strong> {{ $product->category->Name ?? '—' }}</p>
                <p class="mb-1"><strong>Unit price:</strong>
                    <span class="text-primary fw-bold" id="unitPrice" data-price="{{ $product->Price }}">
                        ${{ number_format($product->Price, 2) }}
                    </span>
                </p>
                <p class="mb-3"><strong>In stock:</strong>
                    <span class="badge bg-success">{{ $product->Qty }}</span>
                </p>

                <div class="mb-3 p-3 bg-light rounded border">
                    <strong class="d-block mb-1">Description</strong>
                    <p class="mb-0 text-muted">
                        {{ $product->category->Description ?: 'No description available for this product.' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('buy.store') }}" id="buyForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->ID }}">

                    <div class="mb-3">
                        <label class="form-label" for="Qty">Quantity <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg">
                            <button type="button" class="btn btn-outline-secondary" id="qtyMinus" aria-label="Decrease quantity">−</button>
                            <input type="number" name="Qty" id="Qty" class="form-control text-center"
                                   value="{{ old('Qty', 1) }}" min="1" max="{{ $product->Qty }}" required>
                            <button type="button" class="btn btn-outline-secondary" id="qtyPlus" aria-label="Increase quantity">+</button>
                        </div>
                        <div class="form-text">Max available: {{ $product->Qty }}</div>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded border">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5">Total to pay</span>
                            <strong class="fs-3 text-success" id="totalPrice">
                                ${{ number_format($product->Price, 2) }}
                            </strong>
                        </div>
                    </div>

                    <div class="alert alert-info small">
                        After you place the order you will get an <strong>invoice</strong> with a
                        <strong>bank QR</strong> to pay. Sales / admin / manager must confirm your payment
                        before the order is complete.
                    </div>

                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-success btn-lg px-5"
                                onclick="return confirm('Place this order? You will pay with bank QR next.')">
                            <i class="fas fa-check me-1"></i> Place Order
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const maxQty = {{ (int) $product->Qty }};

function updateTotal() {
    const price = parseFloat(document.getElementById('unitPrice').dataset.price || 0);
    let qty = parseInt(document.getElementById('Qty').value || 0, 10);
    if (isNaN(qty) || qty < 1) qty = 1;
    if (qty > maxQty) qty = maxQty;
    document.getElementById('Qty').value = qty;
    document.getElementById('totalPrice').textContent = '$' + (price * qty).toFixed(2);
}

document.getElementById('Qty')?.addEventListener('input', updateTotal);
document.getElementById('qtyMinus')?.addEventListener('click', function () {
    const el = document.getElementById('Qty');
    el.value = Math.max(1, (parseInt(el.value || 1, 10) - 1));
    updateTotal();
});
document.getElementById('qtyPlus')?.addEventListener('click', function () {
    const el = document.getElementById('Qty');
    el.value = Math.min(maxQty, (parseInt(el.value || 1, 10) + 1));
    updateTotal();
});
updateTotal();
</script>
@endpush
