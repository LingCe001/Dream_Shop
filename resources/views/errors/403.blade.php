@extends('layout.backend')

@section('title', 'Forbidden')

@section('content')
<div class="text-center mt-5">
    <h1 class="display-4">403</h1>
    <p class="lead">You do not have permission to access this page.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Shop</a>
</div>
@endsection
