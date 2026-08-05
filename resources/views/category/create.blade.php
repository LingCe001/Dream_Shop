@extends('layout.backend')

@section('title', 'Create Category')

@section('content')
<h1 class="mt-2 mb-3">Create Category</h1>

<div class="card shadow col-lg-8">
    <div class="card-body">
        <form method="POST" action="{{ route('category.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="Name" class="form-control @error('Name') is-invalid @enderror"
                       value="{{ old('Name') }}"
                       placeholder="e.g. Shirt, Pants, Socks, Shoes, Belt" required>
                <div class="form-text">Category name must be unique. You cannot add the same name twice.</div>
                @error('Name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="Description" class="form-control" rows="4">{{ old('Description') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
