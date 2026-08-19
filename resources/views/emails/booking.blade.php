<div style="font-family:Arial,sans-serif;color:#333;">
    <h2 style="color:#0A2F73;">Thank you for your booking, {{ $booking->customer_name }}!</h2>
    <p>We have received your booking request. Our travel expert will contact you shortly to confirm availability.</p>

    <table cellpadding="8" cellspacing="0" border="1" style="border-collapse:collapse;font-size:14px;">
        <tr><td><strong>Booking ID</strong></td><td>{{ $booking->booking_code }}</td></tr>
        <tr><td><strong>Package</strong></td><td>{{ $booking->bookable->name ?? '—' }}</td></tr>
        <tr><td><strong>Travel Date</strong></td><td>{{ $booking->travel_date?->format('d M Y') }}</td></tr>
        <tr><td><strong>Travellers</strong></td><td>{{ $booking->adults }} Adults, {{ $booking->children }} Children, {{ $booking->infants }} Infants</td></tr>
        <tr><td><strong>Rooms</strong></td><td>{{ $booking->rooms }}</td></tr>
        <tr><td><strong>Total Amount</strong></td><td>{{ money($booking->total_amount) }}</td></tr>
        <tr><td><strong>Status</strong></td><td>{{ ucfirst($booking->status) }}</td></tr>
    </table>

    <p><a href="{{ route('booking.invoice', $booking->booking_code) }}">View / download your invoice</a></p>
    <p style="margin-top:24px;">Regards,<br>{{ setting('site_name', 'Go On Vacations') }}<br>{{ setting('phone') }}</p>
</div>
