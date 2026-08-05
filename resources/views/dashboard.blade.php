@extends('layout.backend')

@section('title', 'Shop - Dream Shop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mt-2">Shop</h1>
        <p class="text-muted mb-0">Browse products with photos · Search by name or category</p>
    </div>
    <span class="badge bg-secondary fs-6">{{ ucfirst(auth()->user()->level) }}</span>
</div>

<form method="GET" action="{{ route('dashboard') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Search product name..."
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
    <div class="alert alert-info">No products found.</div>
@else
@php
    $isCustomer = auth()->user()->hasLevel(['customer']);
    $isStaff = auth()->user()->hasLevel(['admin', 'sales', 'manager']);
@endphp
<div class="row g-3">
    @foreach($products as $product)
    @php
        if ($isCustomer && $product->Qty > 0) {
            $cardUrl = route('buy.show', $product);
        } elseif ($isStaff && $product->Qty > 0) {
            $cardUrl = route('sale.index', ['product_id' => $product->ID]);
        } else {
            $cardUrl = null;
        }
    @endphp
    <div class="col-6 col-sm-6 col-md-4 col-xl-3">
        <div class="card product-card h-100 shadow-sm border-0">
            @if($cardUrl)
                <a href="{{ $cardUrl }}" class="product-img-link text-decoration-none" title="{{ $isCustomer ? 'Buy' : 'Sell' }} {{ $product->Name }}">
            @endif
            <div class="product-img-frame">
                @if($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->Name }}">
                @else
                    <div class="product-img-placeholder">
                        <i class="fas fa-image fa-2x"></i>
                    </div>
                @endif
            </div>
            @if($cardUrl)
                </a>
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-1 text-truncate" title="{{ $product->Name }}">{{ $product->Name }}</h5>
                <p class="text-muted small mb-2">
                    {{ $product->category->Name ?? 'N/A' }}
                </p>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="text-primary">${{ number_format($product->Price, 2) }}</strong>
                    <span class="badge {{ $product->Qty > 0 ? 'bg-success' : 'bg-danger' }}">
                        Qty: {{ $product->Qty }}
                    </span>
                </div>
                @if($isCustomer && $product->Qty > 0)
                <a href="{{ route('buy.show', $product) }}" class="btn btn-success btn-sm mt-auto w-100">
                    <i class="fas fa-shopping-cart me-1"></i> Buy
                </a>
                @elseif($isCustomer)
                <button class="btn btn-secondary btn-sm mt-auto w-100" disabled>Out of stock</button>
                @elseif($isStaff && $product->Qty > 0)
                <a href="{{ route('sale.index', ['product_id' => $product->ID]) }}" class="btn btn-primary btn-sm mt-auto w-100">
                    <i class="fas fa-cash-register me-1"></i> Sale
                </a>
                @elseif($isStaff)
                <button class="btn btn-secondary btn-sm mt-auto w-100" disabled>Out of stock</button>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
