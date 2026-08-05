@extends('layout.backend')

@section('title', 'Sale History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">Sale History</h1>
        <p class="text-muted mb-0">Visible to admin · manager · sales · customer</p>
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Search product or seller..."
               value="{{ $search }}">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100" type="submit">Search</button>
    </div>
</form>

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="small">Total Sales</div>
                <div class="fs-4">{{ $sales->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="small">Items Sold</div>
                <div class="fs-4">{{ $totalQty }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <div class="small">Revenue</div>
                <div class="fs-4">${{ number_format($totalRevenue, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Sold By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->ID }}</td>
                    <td>{{ $sale->ProductName }}</td>
                    <td>{{ $sale->Qty }}</td>
                    <td>${{ number_format($sale->Price, 2) }}</td>
                    <td>${{ number_format($sale->TotalPrice, 2) }}</td>
                    <td>{{ $sale->SoldByName }}</td>
                    <td>{{ $sale->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>$(function(){ new DataTable('#myTable'); });</script>
@endpush
