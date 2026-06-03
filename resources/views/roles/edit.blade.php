@extends('layouts.app')

@section('page-title', 'Edit Role: ' . ucfirst(str_replace('_', ' ', $role->name)))

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label text-muted fw-bold">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $role->name) }}" required @if($role->name === 'super_admin') readonly @endif>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <h5 class="mt-4 mb-3 text-muted fw-bold">Assign Permissions</h5>
            <div class="row">
                @foreach($permissions as $permission)
                <div class="col-md-3 mb-2">
                    <div class="form-check form-switch custom-switch">
                        <input class="form-check-input shadow-sm" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" 
                            {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}
                            @if($role->name === 'super_admin') disabled checked @endif>
                        <label class="form-check-label ms-2" for="perm_{{ $permission->id }}">
                            {{ ucfirst(str_replace('_', ' ', $permission->name)) }}
                        </label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Role</button>
                <a href="{{ route('roles.index') }}" class="btn btn-light border ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
<style>
    .custom-switch .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
</style>
@endsection
