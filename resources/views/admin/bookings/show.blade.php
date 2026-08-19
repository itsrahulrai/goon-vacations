@extends('admin.layouts.app')
@section('title', 'Booking ' . $booking->booking_code)

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                Booking Details
                <a href="{{ route('admin.bookings.invoice', $booking->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="far fa-file-invoice me-1"></i>Invoice</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered align-middle mb-0">
                    <tr><th style="width:32%">Booking ID</th><td>{{ $booking->booking_code }}</td></tr>
                    <tr><th>Booked On</th><td>{{ $booking->created_at->format('d M Y, h:i A') }}</td></tr>
                    <tr><th>Package / Cruise</th><td>{{ $booking->bookable->name ?? '—' }}</td></tr>
                    <tr><th>Customer</th><td>{{ $booking->customer_name }} &middot; {{ $booking->customer_email }} &middot; {{ $booking->customer_phone }}</td></tr>
                    <tr><th>Registered Account</th><td>{{ $booking->user->name ?? 'Guest' }}</td></tr>
                    <tr><th>Travel Date</th><td>{{ $booking->travel_date?->format('d M Y') }}</td></tr>
                    <tr><th>Travellers</th><td>{{ $booking->adults }} Adults, {{ $booking->children }} Children, {{ $booking->infants }} Infants</td></tr>
                    <tr><th>Rooms</th><td>{{ $booking->rooms }}</td></tr>
                    <tr><th>Special Request</th><td>{{ $booking->special_request ?: '—' }}</td></tr>
                    <tr><th>Base / GST ({{ rtrim(rtrim(number_format($booking->gst_percentage, 2), '0'), '.') }}%) / Total</th><td>{{ money($booking->base_amount) }} / {{ money($booking->tax_amount) }} / <strong>{{ money($booking->total_amount) }}</strong></td></tr>
                    <tr><th>Paid</th><td>{{ money($booking->paid_amount) }} <span class="badge bg-secondary">{{ ucfirst($booking->payment_status) }}</span></td></tr>
                    <tr><th>Admin Note</th><td>{{ $booking->admin_note ?: '—' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Payment History</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Gateway</th><th>Reference</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($booking->payments as $payment)
                            <tr>
                                <td>{{ $payment->created_at->format('d M Y') }}</td>
                                <td>{{ ucfirst($payment->gateway) }}</td>
                                <td class="small">{{ $payment->payment_id ?: $payment->order_id ?: '—' }}</td>
                                <td>{{ money($payment->amount) }}</td>
                                <td><span class="badge bg-{{ $payment->status === 'captured' ? 'success' : 'secondary' }}">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Change Status</div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Booking Status</label>
                        <select name="status" class="form-select">
                            @foreach (\App\Models\Booking::STATUSES as $status)
                                <option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note to Customer</label>
                        <textarea name="admin_note" rows="3" class="form-control">{{ $booking->admin_note }}</textarea>
                    </div>
                    <button class="btn btn-brand w-100">Update &amp; Notify</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Record Offline Payment</div>
            <div class="card-body">
                <form action="{{ route('admin.bookings.payment', $booking->id) }}" method="POST">
                    @csrf
                    <div class="mb-2"><label class="form-label">Amount</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Method</label><input type="text" name="method" class="form-control" placeholder="Cash / NEFT / UPI"></div>
                    <div class="mb-3"><label class="form-label">Reference</label><input type="text" name="payment_id" class="form-control"></div>
                    <button class="btn btn-outline-primary w-100">Add Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
