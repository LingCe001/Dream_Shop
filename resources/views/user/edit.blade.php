@extends('layout.backend')

@section('title', 'Edit User Login')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">Edit User Login</h1>
        <p class="text-muted mb-0">Update account, password, or role for <strong>{{ $user->username }}</strong></p>
    </div>
    <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">Back to Users</a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow col-lg-8">
    <div class="card-body">
        <form method="POST" action="{{ route('user.update', $user) }}" enctype="multipart/form-data" autocomplete="off">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username', $user->username) }}" required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $user->phone) }}">
                </div>

                <div class="col-12">
                    <div class="alert alert-info small py-2">
                        <i class="fas fa-key me-1"></i>
                        <strong>Password:</strong> leave both fields empty to <strong>keep the same password</strong>.
                        Fill both only if you want to set a new password.
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           minlength="4" autocomplete="new-password"
                           placeholder="Leave blank to keep same password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           minlength="4" autocomplete="new-password"
                           placeholder="Same as new password">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Level / Role <span class="text-danger">*</span></label>
                    <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                        @foreach(['customer' => 'customer — shop user', 'sales' => 'sales — can sell', 'manager' => 'manager — manage products & stock', 'admin' => 'admin — full access + create users'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('level', $user->level) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Picture</label>
                    @if($user->picture)
                        <div class="avatar-frame avatar-frame-lg mb-2">
                            <img src="{{ asset('img/Users/'.$user->picture) }}" alt="{{ $user->name }}">
                        </div>
                    @endif
                    <input type="file" name="picture" class="form-control" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save me-1"></i> Update Account
            </button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
