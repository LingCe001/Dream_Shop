@extends('layout.backend')

@section('title', 'Customer Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Customer Orders</h1>
        <p class="text-muted mb-0">
            <span class="badge bg-warning text-dark">Not ready pay</span> = waiting for customer Pay button ·
            <span class="badge bg-info text-dark">Pay ready</span> = customer paid (confirm here)
        </p>
    </div>
    <div class="d-flex gap-2">
        @if($payReadyCount > 0)
            <span class="badge bg-info text-dark fs-6">{{ $payReadyCount }} pay ready</span>
        @endif
        @if($pendingCount > 0)
            <span class="badge bg-warning text-dark fs-6">{{ $pendingCount }} not ready</span>
        @endif
    </div>
</div>

<div class="btn-group mb-3 flex-wrap">
    <a href="{{ route('orders.index', ['status' => 'pay_ready']) }}"
       class="btn btn-{{ $status === 'pay_ready' ? 'info' : 'outline-info' }}">
        Pay ready @if($payReadyCount)({{ $payReadyCount }})@endif
    </a>
    <a href="{{ route('orders.index', ['status' => 'pending']) }}"
       class="btn btn-{{ $status === 'pending' ? 'warning' : 'outline-warning' }}">
        Not ready pay @if($pendingCount)({{ $pendingCount }})@endif
    </a>
    <a href="{{ route('orders.index', ['status' => 'confirmed']) }}"
       class="btn btn-{{ $status === 'confirmed' ? 'success' : 'outline-success' }}">Confirmed</a>
    <a href="{{ route('orders.index', ['status' => 'rejected']) }}"
       class="btn btn-{{ $status === 'rejected' ? 'danger' : 'outline-danger' }}">Rejected</a>
    <a href="{{ route('orders.index', ['status' => '']) }}"
       class="btn btn-{{ $status === '' ? 'secondary' : 'outline-secondary' }}">All</a>
</div>

<div class="card shadow">
    <div class="card-body table-responsive">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Pay status</th>
                    <th>Date</th>
                    <th width="240">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr class="{{ $order->isPayReady() ? 'table-info' : ($order->isPending() ? 'table-warning' : '') }}">
                    <td><code>{{ $order->InvoiceNo }}</code></td>
                    <td>{{ $order->CustomerName }}</td>
                    <td>{{ $order->ProductName }}</td>
                    <td>{{ $order->Qty }}</td>
                    <td class="fw-semibold">${{ number_format($order->TotalPrice, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->statusBadgeClass() }}">{{ $order->payLabel() }}</span>
                        @if($order->ConfirmedByName)
                            <div class="small text-muted">by {{ $order->ConfirmedByName }}</div>
                        @endif
                    </td>
                    <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                    <td>
                        @if($order->isPayReady())
                        <form action="{{ route('orders.confirm', $order) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Confirm payment for {{ $order->InvoiceNo }}?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="fas fa-check me-1"></i> Confirm paid
                            </button>
                        </form>
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $order->ID }}">
                            Reject
                        </button>
                        @include('orders._reject_modal', ['order' => $order])
                        @elseif($order->isPending())
                        <span class="badge bg-warning text-dark">Not ready pay</span>
                        <div class="small text-muted mt-1">Waiting for customer Pay button</div>
                        <button type="button" class="btn btn-sm btn-outline-danger mt-1"
                                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $order->ID }}">
                            Reject
                        </button>
                        @include('orders._reject_modal', ['order' => $order])
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No orders in this filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    if (document.querySelectorAll('#myTable tbody tr td[colspan]').length === 0) {
        new DataTable('#myTable');
    }
});
</script>
@endpush
