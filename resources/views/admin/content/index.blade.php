@extends('admin.layouts.app')
@section('title', $title)

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <span>{{ $title }} <span class="badge bg-secondary">{{ $items->total() }}</span></span>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search...">
                <button class="btn btn-sm btn-outline-secondary">Search</button>
            </form>
            <a href="{{ route($routeName.'.create') }}" class="btn btn-sm btn-brand"><i class="fas fa-plus me-1"></i>Add {{ $singular }}</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Image</th><th>Name</th><th>Location</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>@if ($item->thumbnail || $item->banner)<img src="{{ media($item->thumbnail ?: $item->banner) }}" class="rounded border" style="height:42px;">@endif</td>
                            <td><strong>{{ $item->name }}</strong><div class="small text-muted">{{ $item->slug }}</div></td>
                            <td>{{ $item->location ?: '—' }}</td>
                            <td>{{ $item->sort_order }}</td>
                            <td>
                                <form action="{{ route($routeName.'.toggle', $item->id) }}" method="POST">@csrf
                                    <button class="btn btn-sm btn-{{ $item->status ? 'success' : 'secondary' }} py-0 px-2">{{ $item->status ? 'Active' : 'Inactive' }}</button>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route($routeName.'.edit', $item->id) }}" class="btn btn-sm btn-outline-primary"><i class="far fa-pen"></i></a>
                                <form action="{{ route($routeName.'.destroy', $item->id) }}" method="POST" class="d-inline" data-confirm="Delete this {{ strtolower($singular) }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $items->links() }}</div>
</div>
@endsection
