@extends('layout.backend')

@section('title', 'Stock Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Stock Messages</h1>
        <p class="text-muted mb-0">Requests from sales when products are low</p>
    </div>
    <a href="{{ route('stock.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add Stock
    </a>
</div>

<div class="card shadow">
    <div class="card-body table-responsive">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Qty then</th>
                    <th>From (Sales)</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th width="200">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr class="{{ $msg->Status === 'pending' ? 'table-warning' : '' }}">
                    <td>{{ $msg->ID }}</td>
                    <td>
                        <strong>{{ $msg->ProductName }}</strong>
                        @if($msg->ProductID)
                            <div class="small">
                                <a href="{{ route('product.show', $msg->ProductID) }}">View product</a>
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $msg->CurrentQty < 5 ? 'bg-danger' : 'bg-secondary' }}">
                            {{ $msg->CurrentQty }}
                        </span>
                    </td>
                    <td>{{ $msg->FromUserName }}</td>
                    <td>{{ $msg->Message }}</td>
                    <td>
                        @if($msg->Status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($msg->Status === 'read')
                            <span class="badge bg-info text-dark">Read</span>
                        @else
                            <span class="badge bg-success">Done</span>
                        @endif
                    </td>
                    <td>{{ $msg->created_at?->format('Y-m-d H:i') }}</td>
                    <td>
                        @if($msg->Status === 'pending')
                        <form action="{{ route('stock-messages.read', $msg) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-secondary" type="submit">Mark read</button>
                        </form>
                        @endif
                        @if($msg->Status !== 'done')
                        <form action="{{ route('stock-messages.done', $msg) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-success" type="submit">Done</button>
                        </form>
                        @endif
                        @if($msg->ProductID)
                        <a href="{{ route('stock.create') }}" class="btn btn-sm btn-primary">Restock</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No messages yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>$(function(){ if (document.querySelectorAll('#myTable tbody tr').length) new DataTable('#myTable'); });</script>
@endpush
