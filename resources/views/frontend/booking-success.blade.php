@extends('frontend.layouts.app')

@section('content')

    @include('frontend.sections.breadcrumb', ['title' => 'Booking Confirmation'])

    <div class="tour-single py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm text-center">
                        <div class="mb-3" style="font-size: 3rem; color: #25d366;"><i class="far fa-circle-check"></i></div>
                        <h3 class="mb-2">Thank you, {{ $booking->customer_name }}!</h3>
                        <p class="text-muted">Your booking request has been received. Booking ID:
                            <strong class="text-dark">{{ $booking->booking_code }}</strong>
                        </p>

                        <div class="text-start mt-4">
                            <table class="table table-bordered align-middle">
                                <tr><th style="width:40%">Package</th><td>{{ $booking->bookable->name ?? '—' }}</td></tr>
                                <tr><th>Travel Date</th><td>{{ $booking->travel_date?->format('d M Y') }}</td></tr>
                                <tr><th>Travellers</th><td>{{ $booking->adults }} Adults, {{ $booking->children }} Children, {{ $booking->infants }} Infants</td></tr>
                                <tr><th>Rooms</th><td>{{ $booking->rooms }}</td></tr>
                                <tr><th>Base Amount</th><td>{{ money($booking->base_amount) }}</td></tr>
                                <tr><th>Tax (GST {{ rtrim(rtrim(number_format($booking->gst_percentage, 2), '0'), '.') }}%)</th><td>{{ money($booking->tax_amount) }}</td></tr>
                                <tr><th>Total Payable</th><td><strong>{{ money($booking->total_amount) }}</strong></td></tr>
                                <tr><th>Status</th><td><span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span></td></tr>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                            <a href="{{ route('booking.invoice', $booking->booking_code) }}" target="_blank" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="far fa-file-invoice me-1"></i>View Invoice
                            </a>
                            @if ($razorpayKey && $booking->payment_status !== 'paid')
                                <button type="button" id="payNow" class="theme-btn" style="border:none;">Pay Now<i class="fas fa-arrow-right"></i></button>
                            @endif
                            <a href="{{ route('home') }}" class="btn btn-link">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@if ($razorpayKey && $booking->payment_status !== 'paid')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('payNow').addEventListener('click', function () {
        fetch("{{ route('booking.pay', $booking->booking_code) }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
        .then(function (res) {
            if (!res.ok || res.data.error) {
                alert(res.data.error || 'Unable to start payment. Please try again.');
                return;
            }
            var data = res.data;
            var rzp = new Razorpay({
                key: data.key,
                amount: data.amount,
                currency: data.currency,
                name: data.name,
                order_id: data.order_id,
                prefill: data.prefill,
                handler: function (response) {
                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = "{{ route('booking.callback', $booking->booking_code) }}";
                    var fields = {
                        _token: '{{ csrf_token() }}',
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_signature: response.razorpay_signature
                    };
                    Object.keys(fields).forEach(function (k) {
                        var i = document.createElement('input');
                        i.type = 'hidden'; i.name = k; i.value = fields[k];
                        form.appendChild(i);
                    });
                    document.body.appendChild(form);
                    form.submit();
                }
            });
            rzp.on('payment.failed', function (response) {
                alert('Payment failed: ' + (response.error && response.error.description ? response.error.description : 'please try again.'));
            });
            rzp.open();
        })
        .catch(function () { alert('Unable to start payment. Please try again.'); });
    });
</script>
@endif
@endpush
