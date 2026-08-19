<div style="font-family:Arial,sans-serif;color:#333;">
    <h2 style="color:#0A2F73;">Booking {{ ucfirst($booking->status) }}</h2>
    <p>Hi {{ $booking->customer_name }},</p>
    <p>Your booking <strong>{{ $booking->booking_code }}</strong> for
        <strong>{{ $booking->bookable->name ?? 'your trip' }}</strong> is now
        <strong>{{ strtoupper($booking->status) }}</strong>.</p>

    @if ($booking->admin_note)
        <p><strong>Note from our team:</strong> {{ $booking->admin_note }}</p>
    @endif

    <p><a href="{{ route('booking.invoice', $booking->booking_code) }}">View your invoice</a></p>
    <p style="margin-top:24px;">Regards,<br>{{ setting('site_name', 'Go On Vacations') }}<br>{{ setting('phone') }}</p>
</div>
