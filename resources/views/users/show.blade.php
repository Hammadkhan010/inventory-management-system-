@extends('layouts.app')

@section('page-title', 'User Details: ' . $user->name)

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100 text-center py-4">
            <div class="card-body">
                @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Avatar" class="rounded-circle mx-auto mb-3 shadow" style="width: 120px; height: 120px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 120px; height: 120px; font-size: 50px; font-weight: bold;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-3">{{ $user->email }}</p>
                
                <span class="badge bg-info text-dark fs-6 py-2 px-3">
                    Role: {{ $user->roles->first() ? ucfirst(str_replace('_', ' ', $user->roles->first()->name)) : 'None' }}
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title fw-bold text-muted mb-4 pb-2 border-bottom">Profile Information</h5>
                
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Full Name</div>
                    <div class="col-sm-9 fw-bold">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Email</div>
                    <div class="col-sm-9 fw-bold">{{ $user->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Phone</div>
                    <div class="col-sm-9 fw-bold">{{ $user->phone ?? 'N/A' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Address</div>
                    <div class="col-sm-9 fw-bold">{{ $user->address ?? 'N/A' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-3 text-muted">Joined Date</div>
                    <div class="col-sm-9 fw-bold">{{ $user->created_at->format('F d, Y h:i A') }}</div>
                </div>

                <div class="mt-5">
                    <h5 class="card-title fw-bold text-muted mb-4 pb-2 border-bottom">Assign Role</h5>
                    <form action="{{ route('users.assign_role', $user->id) }}" method="POST" class="d-flex gap-3 align-items-center">
                        @csrf
                        <select name="role" class="form-select shadow-sm" style="max-width: 300px;">
                            <option value="">-- Select Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Assign</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
