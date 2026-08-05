@extends('layout.backend')

@section('title', 'Category Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">{{ $category->Name }}</h1>
    <div>
        <a href="{{ route('category.edit', $category) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('category.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <p><strong>Description:</strong> {{ $category->Description ?: '—' }}</p>
        <p class="mb-0"><strong>Products:</strong> {{ $category->products->count() }}</p>
    </div>
</div>

@if($category->products->isNotEmpty())
<div class="card shadow">
    <div class="card-header">Products in this category</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Qty</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($category->products as $product)
                <tr>
                    <td>{{ $product->Name }}</td>
                    <td>{{ $product->Qty }}</td>
                    <td>${{ number_format($product->Price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
