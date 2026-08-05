@extends('layout.backend')

@section('title', 'Create User Login')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">Create User Login</h1>
        <p class="text-muted mb-0">
            Admin only — create a login account for someone (admin, manager, sales, or customer).
        </p>
    </div>
    <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">Back to Users</a>
</div>

<div class="alert alert-warning small">
    <i class="fas fa-shield-alt me-1"></i>
    Public <strong>Register</strong> page can only create <strong>customer</strong> accounts.
    Use this form to create staff logins (admin / manager / sales) or customer accounts for others.
</div>

<div class="card shadow col-lg-8">
    <div class="card-header bg-primary text-white">New login account</div>
    <div class="card-body">
        <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    <div class="form-text">They will use this to login.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="4">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="4">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Level / Role <span class="text-danger">*</span></label>
                    <select name="level" class="form-select" required>
                        <option value="customer" @selected(old('level', 'customer') === 'customer')>customer — shop user</option>
                        <option value="sales" @selected(old('level') === 'sales')>sales — can sell</option>
                        <option value="manager" @selected(old('level') === 'manager')>manager — manage products & stock</option>
                        <option value="admin" @selected(old('level') === 'admin')>admin — full access + create users</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Picture</label>
                    <input type="file" name="picture" class="form-control" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-user-plus me-1"></i> Create Login Account
            </button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
