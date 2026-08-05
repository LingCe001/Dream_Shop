@extends('layout.backend')

@section('title', 'My Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">My Messages</h1>
        <p class="text-muted mb-0">Invoices, payment QR notices, and order confirmations</p>
    </div>
    <a href="{{ route('buy.index') }}" class="btn btn-outline-secondary">Back to Buy</a>
</div>

<div class="list-group shadow-sm">
    @forelse($messages as $msg)
    <div class="list-group-item list-group-item-action {{ $msg->IsRead ? '' : 'list-group-item-primary' }}">
        <div class="d-flex w-100 justify-content-between">
            <h5 class="mb-1">{{ $msg->Title }}</h5>
            <small class="text-muted">{{ $msg->created_at?->format('Y-m-d H:i') }}</small>
        </div>
        <p class="mb-1" style="white-space: pre-line;">{{ $msg->Body }}</p>
        @if($msg->OrderID)
            <a href="{{ route('buy.invoice', $msg->OrderID) }}" class="btn btn-sm btn-outline-primary mt-1">
                <i class="fas fa-file-invoice me-1"></i> Open invoice / QR
            </a>
        @endif
    </div>
    @empty
    <div class="list-group-item text-muted text-center py-4">No messages yet.</div>
    @endforelse
</div>
@endsection
