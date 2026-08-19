@extends('admin.layouts.app')
@section('title', 'Newsletter Subscribers')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Subscribers <span class="badge bg-secondary">{{ $subscribers->total() }}</span></span>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search email">
                <button class="btn btn-sm btn-outline-secondary">Search</button>
            </form>
            <a href="{{ route('admin.newsletters.export') }}" class="btn btn-sm btn-brand"><i class="far fa-download me-1"></i>Export CSV</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>#</th><th>Email</th><th>Subscribed On</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse ($subscribers as $subscriber)
                    <tr>
                        <td>{{ $subscriber->id }}</td>
                        <td>{{ $subscriber->email }}</td>
                        <td>{{ $subscriber->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.newsletters.destroy', $subscriber->id) }}" method="POST" data-confirm="Remove subscriber?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No subscribers.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $subscribers->links() }}</div>
</div>
@endsection
