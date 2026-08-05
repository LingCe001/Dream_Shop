@extends('layout.backend')

@section('title', 'QR Bank')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2 mb-1">QR Bank</h1>
        <p class="text-muted mb-0">
            Bank payment QR images for customer invoices.
            Saved in <code>Pictures\Dream_Shop\QR bank</code>
        </p>
    </div>
    <a href="{{ route('qr-bank.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add QR Bank
    </a>
</div>

<div class="row g-3">
    @forelse($items as $item)
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                @if($item->imageUrl())
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->BankName }}"
                         class="img-fluid qr-bank-img border rounded mb-2 p-2 bg-white">
                @endif
                <h5 class="mb-1">{{ $item->BankName }}</h5>
                @if($item->AccountName)
                    <div class="small">{{ $item->AccountName }}</div>
                @endif
                @if($item->AccountNumber)
                    <div class="small"><code>{{ $item->AccountNumber }}</code></div>
                @endif
                <div class="mt-2">
                    @if($item->IsActive)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </div>
                @if($item->Note)
                    <p class="small text-muted mt-2 mb-0">{{ $item->Note }}</p>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('qr-bank.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('qr-bank.destroy', $item) }}" method="POST"
                      onsubmit="return confirm('Delete this QR bank?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">
            No QR banks yet. Click <strong>Add QR Bank</strong> and upload your bank QR image.
        </div>
    </div>
    @endforelse
</div>
@endsection
