@extends('admin.layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="card" style="max-width:720px;">
    <div class="card-header">Profile Details</div>
    <div class="card-body">
        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $admin->email) }}" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="form-control"></div>
                <div class="col-md-6"></div>
                <div class="col-md-6"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" placeholder="Leave blank to keep current"></div>
                <div class="col-md-6"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div>
                <div class="col-12"><button class="btn btn-brand px-4">Save Changes</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
