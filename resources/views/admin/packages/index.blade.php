@extends('admin.layouts.app')
@section('title', 'Packages')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <span>Packages <span class="badge bg-secondary">{{ $packages->total() }}</span></span>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-outline-secondary">Filter</button>
            </form>
            <a href="{{ route('admin.packages.create') }}" class="btn btn-sm btn-brand"><i class="fas fa-plus me-1"></i>Add Package</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Destination</th><th>Price</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($packages as $package)
                        <tr>
                            <td>{{ $package->id }}</td>
                            <td>@if ($package->thumbnail)<img src="{{ media($package->thumbnail) }}" class="rounded border" style="height:42px;">@endif</td>
                            <td><strong>{{ $package->name }}</strong><div class="small text-muted">{{ $package->slug }}</div></td>
                            <td>{{ $package->category->name ?? '—' }}</td>
                            <td>{{ $package->destination->name ?? '—' }}</td>
                            <td>{{ money($package->final_price) }}</td>
                            <td>{{ $package->sort_order }}</td>
                            <td>
                                <form action="{{ route('admin.packages.toggle', $package->id) }}" method="POST">@csrf
                                    <button class="btn btn-sm btn-{{ $package->status ? 'success' : 'secondary' }} py-0 px-2">{{ $package->status ? 'Active' : 'Inactive' }}</button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('packages.show', $package->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="far fa-eye"></i></a>
                                <a href="{{ route('admin.packages.edit', $package->id) }}" class="btn btn-sm btn-outline-primary"><i class="far fa-pen"></i></a>
                                <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" class="d-inline" data-confirm="Delete this package?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No packages found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $packages->links() }}</div>
</div>
@endsection
