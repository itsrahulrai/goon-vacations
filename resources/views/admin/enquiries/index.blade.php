@extends('admin.layouts.app')
@section('title', 'Contact Enquiries')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Enquiries <span class="badge bg-secondary">{{ $enquiries->total() }}</span></span>
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search">
            <select name="status" class="form-select form-select-sm">
                <option value="">All</option>
                @foreach (['new', 'contacted', 'converted', 'closed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Name</th><th>Contact</th><th>Subject</th><th>Message</th><th>Source</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($enquiries as $enquiry)
                        <tr>
                            <td>{{ $enquiry->id }}<div class="small text-muted">{{ $enquiry->created_at->format('d M') }}</div></td>
                            <td>{{ $enquiry->name }}</td>
                            <td class="small">{{ $enquiry->phone }}<br>{{ $enquiry->email }}</td>
                            <td>{{ $enquiry->subject ?: '—' }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($enquiry->message, 70) }}</td>
                            <td><span class="badge bg-light text-dark">{{ $enquiry->source }}</span></td>
                            <td>
                                <form action="{{ route('admin.enquiries.status', $enquiry->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach (['new', 'contacted', 'converted', 'closed'] as $status)
                                            <option value="{{ $status }}" @selected($enquiry->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $enquiry->phone) }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp"></i></a>
                                <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" class="d-inline" data-confirm="Delete this enquiry?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $enquiries->links() }}</div>
</div>
@endsection
