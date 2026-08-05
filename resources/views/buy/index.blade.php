@extends('layout.backend')

@section('title', 'Buy Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mt-2">Buy Products</h1>
        <p class="text-muted mb-0">Place order → pay with QR → wait for staff confirmation</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-secondary fs-6">Customer</span>
        <a href="{{ route('messages.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-envelope me-1"></i> Messages
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-store me-1"></i> Shop
        </a>
    </div>
</div>

<form method="GET" action="{{ route('buy.index') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Search product..."
               value="{{ $search }}">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->ID }}" @selected($categoryId == $cat->ID)>{{ $cat->Name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-search me-1"></i> Search
        </button>
    </div>
</form>

@if($products->isEmpty())
    <div class="alert alert-info">No products available to buy right now.</div>
@else
<div class="row g-3 mb-5">
    @foreach($products as $product)
    <div class="col-6 col-sm-6 col-md-4 col-xl-3">
        <div class="card product-card h-100 shadow-sm border-0">
            <a href="{{ route('buy.show', $product) }}" class="product-img-link text-decoration-none" title="Buy {{ $product->Name }}">
                <div class="product-img-frame">
                    @if($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->Name }}">
                    @else
                        <div class="product-img-placeholder">
                            <i class="fas fa-image fa-2x"></i>
                        </div>
                    @endif
                </div>
            </a>
            <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-1 text-truncate" title="{{ $product->Name }}">{{ $product->Name }}</h5>
                <p class="text-muted small mb-2">{{ $product->category->Name ?? 'N/A' }}</p>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <strong class="text-primary">${{ number_format($product->Price, 2) }}</strong>
                    <span class="badge bg-success">Stock: {{ $product->Qty }}</span>
                </div>
                <div class="mt-auto d-grid gap-2">
                    <a href="{{ route('buy.show', $product) }}" class="btn btn-success">
                        <i class="fas fa-shopping-cart me-1"></i> Buy
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-receipt me-1"></i> My orders</span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($myOrders as $order)
                <tr>
                    <td><code>{{ $order->InvoiceNo }}</code></td>
                    <td>{{ $order->ProductName }}</td>
                    <td>{{ $order->Qty }}</td>
                    <td>${{ number_format($order->TotalPrice, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->payLabel() }}</span>
                    </td>
                    <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('buy.invoice', $order) }}" class="btn btn-sm btn-outline-primary">
                            Invoice / QR
                        </a>
                        @if($order->isPending())
                        <form action="{{ route('buy.pay', $order) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Mark Pay ready? Staff will be notified.')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="fas fa-money-bill-wave me-1"></i> Pay
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No orders yet. Buy something above!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
