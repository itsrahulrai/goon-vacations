@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'My Account'])

    <div class="py-120 account-page">
        <div class="container">

            <div class="welcome-banner p-4 p-lg-5 mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="welcome-icon"><i class="far fa-user"></i></div>
                        <div>
                            <span class="welcome-eyebrow">Welcome back</span>
                            <h4 class="mb-0 welcome-name">{{ auth('web')->user()->name }}</h4>
                        </div>
                    </div>
                    <a href="{{ route('account.bookings') }}" class="btn-outline-luxury">
                        <i class="far fa-suitcase-rolling me-2"></i>View My Bookings
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @include('frontend.account.nav')

                <div class="col-lg-9">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="stat-card h-100">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon"><i class="far fa-suitcase-rolling"></i></div>
                                    <div>
                                        <h3 class="mb-0 fw-bold">{{ $bookingsCount }}</h3>
                                        <p class="mb-0 small stat-label">Total Bookings</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card h-100">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon"><i class="far fa-clock"></i></div>
                                    <div>
                                        <h3 class="mb-0 fw-bold">{{ $pendingCount }}</h3>
                                        <p class="mb-0 small stat-label">Pending</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card h-100">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon"><i class="far fa-heart"></i></div>
                                    <div>
                                        <h3 class="mb-0 fw-bold">{{ $wishlistCount }}</h3>
                                        <p class="mb-0 small stat-label">Wishlist Items</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="account-card p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="mb-0 section-heading">Recent Bookings</h5>
                                <p class="mb-0 section-subtext">Your latest travel reservations</p>
                            </div>
                            <a href="{{ route('account.bookings') }}" class="view-all">View all <i class="far fa-arrow-right ms-1"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle premium-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Package</th>
                                        <th>Travel Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recent as $booking)
                                        <tr>
                                            <td><a href="{{ route('account.bookings.show', $booking->booking_code) }}" class="booking-code">{{ $booking->booking_code }}</a></td>
                                            <td>{{ $booking->bookable->name ?? '—' }}</td>
                                            <td>{{ $booking->travel_date?->format('d M Y') ?? '—' }}</td>
                                            <td class="amount-cell">{{ money($booking->total_amount) }}</td>
                                            <td><span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 empty-state">
                                                <i class="far fa-suitcase-rolling"></i>
                                                <span class="d-block mt-2">No bookings yet.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
