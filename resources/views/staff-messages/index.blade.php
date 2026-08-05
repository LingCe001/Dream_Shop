@extends('layout.backend')

@section('title', 'Order Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Order Messages</h1>
        <p class="text-muted mb-0">
            From customers: <span class="badge bg-warning text-dark">Not ready pay</span>
            / <span class="badge bg-info text-dark">Pay ready</span>
        </p>
    </div>
    <a href="{{ route('orders.index', ['status' => 'pay_ready']) }}" class="btn btn-info">
        Open Pay ready orders
    </a>
</div>

<div class="list-group shadow-sm">
    @forelse($messages as $msg)
    <div class="list-group-item {{ $msg->IsRead ? '' : 'list-group-item-warning' }}">
        <div class="d-flex w-100 justify-content-between align-items-start">
            <div>
                <h5 class="mb-1">{{ $msg->Title }}</h5>
                @if($msg->PayLabel)
                    @php
                        $payBadge = match($msg->PayLabel) {
                            'Pay ready' => 'info',
                            'Confirmed' => 'success',
                            'Rejected' => 'danger',
                            default => 'warning',
                        };
                    @endphp
                    <span class="badge bg-{{ $payBadge }} mb-2">{{ $msg->PayLabel }}</span>
                @endif
            </div>
            <small class="text-muted">{{ $msg->created_at?->format('Y-m-d H:i') }}</small>
        </div>
        <p class="mb-1" style="white-space: pre-line;">{{ $msg->Body }}</p>
        @if($msg->OrderID)
            <a href="{{ route('orders.index', ['status' => $msg->PayLabel === 'Pay ready' ? 'pay_ready' : '']) }}"
               class="btn btn-sm btn-outline-primary mt-1">
                <i class="fas fa-clipboard-check me-1"></i> Go to Customer Orders
            </a>
        @endif
    </div>
    @empty
    <div class="list-group-item text-muted text-center py-4">No order messages yet.</div>
    @endforelse
</div>
@endsection
