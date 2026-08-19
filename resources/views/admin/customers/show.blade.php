@extends('admin.layouts.app')
@section('title', $customer->name)

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Edit Customer</div>
            <div class="card-body">
                <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-2"><label class="form-label">Name</label><input type="text" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control"></div>
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="status" value="0">
                        <input class="form-check-input" type="checkbox" name="status" value="1" id="cst" @checked($customer->status)>
                        <label class="form-check-label" for="cst">Active</label>
                    </div>
                    <button class="btn btn-brand w-100">Save</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">Bookings ({{ $customer->bookings->count() }})</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Code</th><th>Package</th><th>Travel</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($customer->bookings as $booking)
                            <tr>
                                <td><a href="{{ route('admin.bookings.show', $booking->id) }}">{{ $booking->booking_code }}</a></td>
                                <td>{{ $booking->bookable->name ?? '—' }}</td>
                                <td>{{ $booking->travel_date?->format('d M Y') }}</td>
                                <td>{{ money($booking->total_amount) }}</td>
                                <td><span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No bookings.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Wishlist ({{ $customer->wishlists->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse ($customer->wishlists as $entry)
                    <li class="list-group-item">{{ $entry->wishable->name ?? '—' }}</li>
                @empty
                    <li class="list-group-item text-muted text-center">Empty wishlist.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
