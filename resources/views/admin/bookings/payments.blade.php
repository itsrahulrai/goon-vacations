@extends('admin.layouts.app')
@section('title', 'Payments')

@section('content')
<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Payment / Order ID"></div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach (['created', 'captured', 'failed', 'refunded'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-sm btn-brand w-100">Filter</button></div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>Booking</th><th>Gateway</th><th>Order ID</th><th>Payment ID</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td><a href="{{ route('admin.bookings.show', $payment->booking_id) }}">{{ $payment->booking->booking_code ?? '—' }}</a></td>
                            <td>{{ ucfirst($payment->gateway) }}</td>
                            <td class="small">{{ $payment->order_id ?: '—' }}</td>
                            <td class="small">{{ $payment->payment_id ?: '—' }}</td>
                            <td>{{ money($payment->amount) }}</td>
                            <td><span class="badge bg-{{ $payment->status === 'captured' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'secondary') }}">{{ ucfirst($payment->status) }}</span></td>
                            <td>{{ $payment->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
</div>
@endsection
