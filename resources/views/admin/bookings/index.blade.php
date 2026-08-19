@extends('admin.layouts.app')
@section('title', 'Bookings')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Code / name / email / phone"></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach (\App\Models\Booking::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">All Payments</option>
                    @foreach (\App\Models\Booking::PAYMENT_STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('payment_status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"></div>
            <div class="col-md-1"><button class="btn btn-sm btn-brand w-100">Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>Code</th><th>Customer</th><th>Package</th><th>Travel</th><th>Pax</th><th>Total</th><th>Paid</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td><a href="{{ route('admin.bookings.show', $booking->id) }}"><strong>{{ $booking->booking_code }}</strong></a><div class="small text-muted">{{ $booking->created_at->format('d M Y') }}</div></td>
                            <td>{{ $booking->customer_name }}<div class="small text-muted">{{ $booking->customer_phone }}</div></td>
                            <td>{{ $booking->bookable->name ?? '—' }}</td>
                            <td>{{ $booking->travel_date?->format('d M Y') }}</td>
                            <td>{{ $booking->total_travellers }}</td>
                            <td>{{ money($booking->total_amount) }}</td>
                            <td>{{ money($booking->paid_amount) }}<div><span class="badge bg-light text-dark">{{ $booking->payment_status }}</span></div></td>
                            <td><span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-primary"><i class="far fa-eye"></i></a>
                                <a href="{{ route('admin.bookings.invoice', $booking->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="far fa-file-invoice"></i></a>
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline" data-confirm="Delete this booking?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="far fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted py-4">No bookings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $bookings->links() }}</div>
</div>
@endsection
