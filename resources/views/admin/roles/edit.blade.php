@extends('admin.layouts.app')
@section('title', 'Edit Role')

@section('content')
<div class="card">
    <div class="card-header">Edit Role — {{ $role->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3" style="max-width:400px;">
                <label class="form-label">Role Name</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" required>
            </div>
            @include('admin.roles.permission-grid', ['permissions' => $permissions, 'assigned' => $role->permissions->pluck('name')->toArray()])
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-brand px-4">Update Role</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
