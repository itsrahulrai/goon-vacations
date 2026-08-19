@extends('frontend.layouts.app')

@section('content')
    @include('frontend.sections.breadcrumb', ['title' => 'Booking ' . $booking->booking_code])

    <div class="py-120 account-page">
        <div class="container">
            <div class="row g-4">
                @include('frontend.account.nav')

                <div class="col-lg-9">
                    <div class="account-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="mb-0 section-heading">{{ $booking->bookable->name ?? 'Booking' }}</h5>
                                <p class="mb-0 section-subtext">Booking ID: {{ $booking->booking_code }}</p>
                            </div>
                            <span class="status-badge status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle detail-table mb-0">
                                <tr><th>Booking ID</th><td>{{ $booking->booking_code }}</td></tr>
                                <tr><th>Travel Date</th><td>{{ $booking->travel_date?->format('d M Y') ?? '—' }}</td></tr>
                                <tr><th>Travellers</th><td>{{ $booking->adults }} Adults, {{ $booking->children }} Children, {{ $booking->infants }} Infants</td></tr>
                                <tr><th>Rooms</th><td>{{ $booking->rooms }}</td></tr>
                                <tr><th>Special Request</th><td>{{ $booking->special_request ?: '—' }}</td></tr>
                                <tr><th>Total Amount</th><td class="amount-cell fw-bold">{{ money($booking->total_amount) }}</td></tr>
                                <tr>
                                    <th>Paid</th>
                                    <td>
                                        {{ money($booking->paid_amount) }}
                                        <span class="status-badge status-{{ $booking->payment_status === 'paid' ? 'confirmed' : 'pending' }} ms-2">{{ ucfirst($booking->payment_status) }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <a href="{{ route('booking.invoice', $booking->booking_code) }}" target="_blank" class="btn-invoice">
                            <i class="far fa-file-invoice me-2"></i>Download Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
