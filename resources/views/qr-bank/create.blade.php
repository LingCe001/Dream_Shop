@extends('layout.backend')

@section('title', 'Add QR Bank')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">Add QR Bank</h1>
    <a href="{{ route('qr-bank.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow col-lg-6">
    <div class="card-body">
        <form method="POST" action="{{ route('qr-bank.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Bank name <span class="text-danger">*</span></label>
                <input type="text" name="BankName" class="form-control" value="{{ old('BankName') }}"
                       placeholder="e.g. ABA, ACLEDA, Wing" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Account name</label>
                <input type="text" name="AccountName" class="form-control" value="{{ old('AccountName') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Account number</label>
                <input type="text" name="AccountNumber" class="form-control" value="{{ old('AccountNumber') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">QR image <span class="text-danger">*</span></label>
                <input type="file" name="Image" class="form-control" accept="image/*" required>
                <div class="form-text">
                    Saved to: <code>C:\Users\Seng Sovann\Pictures\Dream_Shop\QR bank</code>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Note (shown on invoice)</label>
                <textarea name="Note" class="form-control" rows="2">{{ old('Note') }}</textarea>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="IsActive" checked>
                <label class="form-check-label" for="IsActive">Active (show on customer invoices)</label>
            </div>
            <button type="submit" class="btn btn-success">Save QR Bank</button>
            <a href="{{ route('qr-bank.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
