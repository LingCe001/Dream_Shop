@extends('layout.backend')

@section('title', 'Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mt-2">User Logins</h1>
        <p class="text-muted mb-0">Admin only — manage accounts and create logins for staff or customers</p>
    </div>
    <a class="btn btn-primary" href="{{ route('user.create') }}">
        <i class="fas fa-user-plus me-1"></i> Create User Login
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <table id="myTable" class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Picture</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Level</th>
                    <th width="160">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="text-center">
                        <div class="avatar-frame">
                            @if($user->picture)
                                <img src="{{ asset('img/Users/'.$user->picture) }}" alt="{{ $user->name }}">
                            @else
                                <i class="fas fa-user text-muted"></i>
                            @endif
                        </div>
                    </td>
                    <td>{{ $user->name }}</td>
                    <td><code>{{ $user->username }}</code></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?: '—' }}</td>
                    <td>
                        @php
                            $badge = match($user->level) {
                                'admin' => 'bg-danger',
                                'manager' => 'bg-warning text-dark',
                                'sales' => 'bg-info text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ $user->level }}</span>
                    </td>
                    <td>
                        <a class="btn btn-warning btn-sm" href="{{ route('user.edit', $user) }}">Edit</a>
                        @if($user->ID !== auth()->id())
                        <form action="{{ route('user.destroy', $user) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete login for {{ $user->username }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        @endif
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
