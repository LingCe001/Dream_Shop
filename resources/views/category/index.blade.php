@extends('layout.backend')

@section('title', 'Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mt-2">Categories</h1>
    <a class="btn btn-primary" href="{{ route('category.create') }}">
        <i class="fas fa-plus me-1"></i> New Category
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Products</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->ID }}</td>
                    <td>{{ $category->Name }}</td>
                    <td>{{ $category->Description }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <a class="btn btn-info btn-sm" href="{{ route('category.show', $category) }}">View</a>
                        <a class="btn btn-warning btn-sm" href="{{ route('category.edit', $category) }}">Edit</a>
                        <form action="{{ route('category.destroy', $category) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>$(function(){ new DataTable('#myTable'); });</script>
@endpush
