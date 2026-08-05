@extends('layout.backend')

@section('title', 'Invoice '.$order->InvoiceNo)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">Invoice</h1>
        <p class="text-muted mb-0">Scan bank QR → click <strong>Pay</strong> when ready → wait for staff confirm</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('buy.index') }}" class="btn btn-outline-secondary">Back to Buy</a>
        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i> Print
        </button>
    </div>
</div>

@php
    $statusClass = $order->statusBadgeClass();
    $statusLabel = $order->payLabel();
@endphp

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow invoice-card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-file-invoice me-1"></i> {{ $order->InvoiceNo }}</span>
                <span class="badge bg-{{ $statusClass }} fs-6">{{ $statusLabel }}</span>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Customer:</strong> {{ $order->CustomerName }}</p>
                <p class="mb-1"><strong>Date:</strong> {{ $order->created_at?->format('Y-m-d H:i') }}</p>
                <p class="mb-1">
                    <strong>Pay status:</strong>
                    @if($order->isPending())
                        <span class="badge bg-warning text-dark">Not ready pay</span>
                    @elseif($order->isPayReady())
                        <span class="badge bg-info text-dark">Pay ready</span>
                    @elseif($order->isConfirmed())
                        <span class="badge bg-success">Confirmed</span>
                    @else
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </p>
                <hr>
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $order->ProductName }}</td>
                            <td class="text-center">{{ $order->Qty }}</td>
                            <td class="text-end">${{ number_format($order->Price, 2) }}</td>
                            <td class="text-end fw-bold">${{ number_format($order->TotalPrice, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3 p-3 bg-light rounded">
                    <span class="fs-5">Amount to pay</span>
                    <strong class="fs-3 text-success">${{ number_format($order->TotalPrice, 2) }}</strong>
                </div>

                @if($order->isPending())
                <div class="alert alert-warning mt-3">
                    <strong>Not ready pay</strong> — Scan the bank QR below, then press
                    <strong>Pay</strong> so sales / admin / manager know you are ready.
                    <div class="text-muted small mt-1">(Testing project: Pay button simulates “I paid”.)</div>
                </div>
                <form method="POST" action="{{ route('buy.pay', $order) }}" class="d-grid no-print">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg"
                            onclick="return confirm('Mark this order as Pay ready? Staff will be notified.')">
                        <i class="fas fa-money-bill-wave me-1"></i> Pay — I am ready
                    </button>
                </form>
                @elseif($order->isPayReady())
                <div class="alert alert-info mt-3 mb-0">
                    <strong>Pay ready</strong> — Message sent to sales / admin / manager.
                    Please wait for them to confirm your payment.
                </div>
                @elseif($order->isConfirmed())
                <div class="alert alert-success mt-3 mb-0">
                    Confirmed by {{ $order->ConfirmedByName }}
                    @if($order->ConfirmedAt) on {{ $order->ConfirmedAt->format('Y-m-d H:i') }} @endif
                </div>
                @else
                <div class="alert alert-danger mt-3 mb-0">
                    Rejected by {{ $order->ConfirmedByName ?? 'staff' }}.
                    @if($order->StaffNote) Reason: {{ $order->StaffNote }} @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-qrcode me-1"></i> Pay with Bank QR
            </div>
            <div class="card-body">
                @if($qrBanks->isEmpty())
                    <div class="alert alert-secondary mb-0">
                        No bank QR is set up yet. Please contact the shop admin.
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($qrBanks as $qr)
                        <div class="col-md-{{ $qrBanks->count() === 1 ? '12' : '6' }}">
                            <div class="border rounded p-3 h-100 text-center qr-bank-card">
                                <h6 class="mb-1">{{ $qr->BankName }}</h6>
                                @if($qr->AccountName)
                                    <div class="small text-muted">{{ $qr->AccountName }}</div>
                                @endif
                                @if($qr->AccountNumber)
                                    <div class="small mb-2"><code>{{ $qr->AccountNumber }}</code></div>
                                @endif
                                @if($qr->imageUrl())
                                    <img src="{{ $qr->imageUrl() }}"
                                         alt="{{ $qr->BankName }} QR"
                                         class="img-fluid qr-bank-img border rounded bg-white p-2">
                                @endif
                                @if($qr->Note)
                                    <p class="small text-muted mt-2 mb-0">{{ $qr->Note }}</p>
                                @endif
                                <p class="small fw-semibold mt-2 mb-0 text-primary">
                                    Pay ${{ number_format($order->TotalPrice, 2) }} · Ref: {{ $order->InvoiceNo }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                @if($order->isPending())
                <div class="mt-3 d-grid no-print">
                    <form method="POST" action="{{ route('buy.pay', $order) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg w-100"
                                onclick="return confirm('Mark this order as Pay ready? Staff will be notified.')">
                            <i class="fas fa-money-bill-wave me-1"></i> Pay — I am ready
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
