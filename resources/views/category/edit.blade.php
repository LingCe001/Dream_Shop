@extends('layout.backend')

@section('title', 'Edit Category')

@section('content')
<h1 class="mt-2 mb-3">Edit Category</h1>

<div class="card shadow col-lg-8">
    <div class="card-body">
        <form method="POST" action="{{ route('category.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="Name" class="form-control @error('Name') is-invalid @enderror"
                       value="{{ old('Name', $category->Name) }}" required>
                <div class="form-text">Category name must be unique. You cannot use a name that already exists.</div>
                @error('Name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="Description" class="form-control" rows="4">{{ old('Description', $category->Description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
