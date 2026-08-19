@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $cards = [
        ['label' => 'Packages', 'value' => $stats['packages'], 'icon' => 'far fa-suitcase-rolling', 'bg' => 'primary'],
        ['label' => 'Cruises', 'value' => $stats['cruises'], 'icon' => 'far fa-ship', 'bg' => 'info'],
        ['label' => 'Customers', 'value' => $stats['customers'], 'icon' => 'far fa-users', 'bg' => 'success'],
        ['label' => 'Total Bookings', 'value' => $stats['bookings'], 'icon' => 'far fa-calendar-check', 'bg' => 'warning'],
        ['label' => 'Pending Bookings', 'value' => $stats['pending'], 'icon' => 'far fa-hourglass-half', 'bg' => 'danger'],
        ['label' => 'Confirmed', 'value' => $stats['confirmed'], 'icon' => 'far fa-circle-check', 'bg' => 'success'],
        ['label' => 'New Enquiries', 'value' => $stats['enquiries'], 'icon' => 'far fa-envelope', 'bg' => 'secondary'],
        ['label' => 'Revenue', 'value' => money($stats['revenue']), 'icon' => 'far fa-indian-rupee-sign', 'bg' => 'dark'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($cards as $card)
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-center gap-3">
                <div class="icon bg-{{ $card['bg'] }} bg-opacity-10 text-{{ $card['bg'] }}"><i class="{{ $card['icon'] }}"></i></div>
                <div>
                    <div class="h4 mb-0">{{ $card['value'] }}</div>
                    <div class="text-muted small">{{ $card['label'] }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                Recent Bookings
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Code</th><th>Customer</th><th>Package</th><th>Travel Date</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($recentBookings as $booking)
                                <tr>
                                    <td><a href="{{ route('admin.bookings.show', $booking->id) }}">{{ $booking->booking_code }}</a></td>
                                    <td>{{ $booking->customer_name }}</td>
                                    <td>{{ $booking->bookable->name ?? '—' }}</td>
                                    <td>{{ $booking->travel_date?->format('d M Y') }}</td>
                                    <td>{{ money($booking->total_amount) }}</td>
                                    <td><span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Bookings — Last 12 Months</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Month</th><th class="text-end">Bookings</th><th class="text-end">Value</th></tr></thead>
                        <tbody>
                            @forelse ($monthly as $row)
                                <tr><td>{{ $row->label }}</td><td class="text-end">{{ $row->total }}</td><td class="text-end">{{ money($row->revenue) }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">No data yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                Latest Enquiries
                <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-outline-secondary">All</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($recentEnquiries as $enquiry)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $enquiry->name }}</strong>
                            <span class="badge bg-light text-dark">{{ $enquiry->status }}</span>
                        </div>
                        <div class="small text-muted">{{ $enquiry->phone }} &middot; {{ $enquiry->created_at->diffForHumans() }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">No enquiries.</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-header">Top Packages</div>
            <ul class="list-group list-group-flush">
                @forelse ($topPackages as $package)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $package->name }}</span>
                        <span class="badge bg-primary">{{ $package->bookings_count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">No data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
