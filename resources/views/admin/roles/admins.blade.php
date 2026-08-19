@extends('admin.layouts.app')
@section('title', 'Admin Users')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Admin Users</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @foreach ($admins as $admin)
                            <tr>
                                <td>{{ $admin->id }}</td>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>@foreach ($admin->roles as $role)<span class="badge bg-primary">{{ $role->name }}</span>@endforeach</td>
                                <td><span class="badge bg-{{ $admin->status ? 'success' : 'secondary' }}">{{ $admin->status ? 'Active' : 'Inactive' }}</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#edit{{ $admin->id }}"><i class="far fa-pen"></i></button>
                                    @if ($admin->id !== auth('admin')->id())
                                        <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline" data-confirm="Delete this admin user?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            <tr class="collapse" id="edit{{ $admin->id }}">
                                <td colspan="6" class="bg-light">
                                    <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST" class="row g-2">
                                        @csrf @method('PUT')
                                        <div class="col-md-3"><input type="text" name="name" value="{{ $admin->name }}" class="form-control form-control-sm" required></div>
                                        <div class="col-md-3"><input type="email" name="email" value="{{ $admin->email }}" class="form-control form-control-sm" required></div>
                                        <div class="col-md-2"><input type="text" name="phone" value="{{ $admin->phone }}" class="form-control form-control-sm" placeholder="Phone"></div>
                                        <div class="col-md-2">
                                            <select name="role" class="form-select form-select-sm">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role }}" @selected($admin->hasRole($role))>{{ $role }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2"><input type="password" name="password" class="form-control form-control-sm" placeholder="New password"></div>
                                        <div class="col-md-3 d-flex align-items-center">
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="status" value="0">
                                                <input class="form-check-input" type="checkbox" name="status" value="1" @checked($admin->status)>
                                                <label class="form-check-label small">Active</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2"><button class="btn btn-sm btn-brand w-100">Update</button></div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">{{ $admins->links() }}</div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Add Admin User</div>
            <div class="card-body">
                <form action="{{ route('admin.admins.store') }}" method="POST">
                    @csrf
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            @foreach ($roles as $role)<option value="{{ $role }}">{{ $role }}</option>@endforeach
                        </select>
                    </div>
                    <button class="btn btn-brand w-100">Create Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
