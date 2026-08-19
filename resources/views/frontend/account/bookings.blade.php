@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'My Bookings'])

    <div class="py-120 account-page">
        <div class="container">
            <div class="row g-4">
                @include('frontend.account.nav')

                <div class="col-lg-9">
                    <div class="account-card p-4">
                        <div class="mb-4">
                            <h5 class="mb-0 section-heading">My Bookings</h5>
                            <p class="mb-0 section-subtext">All your past and upcoming reservations</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle premium-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Package</th>
                                        <th>Travel Date</th>
                                        <th>Travellers</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bookings as $booking)
                                        <tr>
                                            <td><span class="booking-code">{{ $booking->booking_code }}</span></td>
                                            <td>{{ $booking->bookable->name ?? '—' }}</td>
                                            <td>{{ $booking->travel_date?->format('d M Y') ?? '—' }}</td>
                                            <td>{{ $booking->total_travellers }}</td>
                                            <td class="amount-cell">{{ money($booking->total_amount) }}</td>
                                            <td><span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                                            <td class="text-end">
                                                <a href="{{ route('account.bookings.show', $booking->booking_code) }}" class="btn-invoice py-1 px-3">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 empty-state">
                                                <i class="far fa-suitcase-rolling"></i>
                                                <span class="d-block mt-2">No bookings found.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
