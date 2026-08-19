@extends('admin.layouts.app')
@section('title', 'Roles & Permissions')

@section('content')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Existing Roles</div>
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Role</th><th>Permissions</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->name }}</td>
                            <td><span class="badge bg-primary">{{ $role->permissions_count }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-outline-primary"><i class="far fa-pen"></i></a>
                                @if ($role->name !== 'Super Admin')
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline" data-confirm="Delete this role?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Create New Role</div>
            <div class="card-body">
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Role Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Content Manager" required>
                    </div>
                    @include('admin.roles.permission-grid', ['permissions' => $permissions, 'assigned' => []])
                    <button class="btn btn-brand mt-3">Create Role</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
