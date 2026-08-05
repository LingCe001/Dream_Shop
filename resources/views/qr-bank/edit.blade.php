@extends('layout.backend')

@section('title', 'Edit QR Bank')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">Edit QR Bank</h1>
    <a href="{{ route('qr-bank.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow col-lg-6">
    <div class="card-body">
        <form method="POST" action="{{ route('qr-bank.update', $qrBank) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Bank name <span class="text-danger">*</span></label>
                <input type="text" name="BankName" class="form-control"
                       value="{{ old('BankName', $qrBank->BankName) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Account name</label>
                <input type="text" name="AccountName" class="form-control"
                       value="{{ old('AccountName', $qrBank->AccountName) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Account number</label>
                <input type="text" name="AccountNumber" class="form-control"
                       value="{{ old('AccountNumber', $qrBank->AccountNumber) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Current QR</label>
                @if($qrBank->imageUrl())
                    <div>
                        <img src="{{ $qrBank->imageUrl() }}" alt="QR"
                             class="img-fluid qr-bank-img border rounded p-2 bg-white">
                    </div>
                @endif
                <label class="form-label mt-2">Replace image (optional)</label>
                <input type="file" name="Image" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Note</label>
                <textarea name="Note" class="form-control" rows="2">{{ old('Note', $qrBank->Note) }}</textarea>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="IsActive" value="1" id="IsActive"
                       @checked(old('IsActive', $qrBank->IsActive))>
                <label class="form-check-label" for="IsActive">Active (show on customer invoices)</label>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('qr-bank.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
