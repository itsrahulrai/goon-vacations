<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $booking->booking_code }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <style>
        body { background:#f5f6fa; font-family: Arial, Helvetica, sans-serif; }
        .invoice-box { max-width: 850px; margin: 30px auto; background:#fff; padding: 40px; border-radius: 10px; }
        .brand { color:#0A2F73; }
        @media print { body { background:#fff; } .no-print { display:none; } .invoice-box { margin:0; padding:0; } }
    </style>
</head>
<body>
<div class="invoice-box shadow-sm">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <img src="{{ media(setting('logo'), 'assets/img/logo/logo2.png') }}" alt="" style="max-height:60px;">
            <p class="mt-2 mb-0 small text-muted">{{ setting('address', 'H-120, LG 05 A, DR Business Park, Sector 63, Noida - 201301') }}</p>
            <p class="mb-0 small text-muted">{{ setting('phone') }} &middot; {{ setting('email') }}</p>
        </div>
        <div class="text-end">
            <h3 class="brand mb-1">INVOICE</h3>
            <p class="mb-0 small"><strong>{{ $booking->booking_code }}</strong></p>
            <p class="mb-0 small text-muted">{{ $booking->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-uppercase small text-muted">Billed To</h6>
            <p class="mb-0"><strong>{{ $booking->customer_name }}</strong></p>
            <p class="mb-0 small">{{ $booking->customer_email }}</p>
            <p class="mb-0 small">{{ $booking->customer_phone }}</p>
        </div>
        <div class="col-6 text-end">
            <h6 class="text-uppercase small text-muted">Status</h6>
            <span class="badge bg-{{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
            <span class="badge bg-secondary">{{ ucfirst($booking->payment_status) }}</span>
        </div>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr><th>Description</th><th class="text-end">Amount</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>{{ $booking->bookable->name ?? 'Travel Package' }}</strong><br>
                    <span class="small text-muted">
                        Travel Date: {{ $booking->travel_date?->format('d M Y') }} &middot;
                        {{ $booking->adults }} Adults, {{ $booking->children }} Children, {{ $booking->infants }} Infants &middot;
                        {{ $booking->rooms }} Room(s)
                    </span>
                </td>
                <td class="text-end">{{ money($booking->base_amount) }}</td>
            </tr>
            <tr><td class="text-end">Discount</td><td class="text-end">- {{ money($booking->discount_amount) }}</td></tr>
            <tr><td class="text-end">GST ({{ rtrim(rtrim(number_format($booking->gst_percentage, 2), '0'), '.') }}%)</td><td class="text-end">{{ money($booking->tax_amount) }}</td></tr>
            <tr class="table-light"><td class="text-end"><strong>Total</strong></td><td class="text-end"><strong>{{ money($booking->total_amount) }}</strong></td></tr>
            <tr><td class="text-end">Paid</td><td class="text-end">{{ money($booking->paid_amount) }}</td></tr>
            <tr><td class="text-end"><strong>Balance Due</strong></td><td class="text-end"><strong>{{ money($booking->total_amount - $booking->paid_amount) }}</strong></td></tr>
        </tbody>
    </table>

    @if ($booking->payments->isNotEmpty())
        <h6 class="mt-4">Payment Receipts</h6>
        <table class="table table-sm table-bordered">
            <thead class="table-light"><tr><th>Date</th><th>Reference</th><th>Method</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
            <tbody>
                @foreach ($booking->payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at->format('d M Y') }}</td>
                        <td class="small">{{ $payment->payment_id ?: $payment->order_id ?: '—' }}</td>
                        <td>{{ $payment->method ?: $payment->gateway }}</td>
                        <td class="text-end">{{ money($payment->amount) }}</td>
                        <td>{{ ucfirst($payment->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($booking->special_request)
        <p class="small text-muted mt-3"><strong>Special Request:</strong> {{ $booking->special_request }}</p>
    @endif

    <p class="small text-muted mt-4 mb-0">This is a computer generated invoice and does not require a signature.</p>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
    </div>
</div>
</body>
</html>
