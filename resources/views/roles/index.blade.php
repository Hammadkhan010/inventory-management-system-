@extends('layouts.app')

@section('page-actions')
    <a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Role</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Role Name</th>
                        <th>Permissions assigned</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>
                            <strong class="text-primary">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</strong>
                        </td>
                        <td>
                            @foreach($role->permissions->take(5) as $perm)
                                <span class="badge bg-light text-dark border">{{ $perm->name }}</span>
                            @endforeach
                            @if($role->permissions->count() > 5)
                                <span class="badge bg-light text-dark border">+{{ $role->permissions->count() - 5 }} more</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-outline-primary shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if($role->name !== 'super_admin')
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="delete-form m-0 p-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
