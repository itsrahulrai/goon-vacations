<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Cruise;
use App\Models\Package;
use App\Services\BookingService;
use App\Services\RazorpayService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookings,
        protected RazorpayService $razorpay,
    ) {}

    /** Booking form for a package or cruise. */
    public function create(string $type, string $slug): View
    {
        $bookable = $this->resolveBookable($type, $slug);

        return view('frontend.booking-create', [
            'bookable' => $bookable,
            'type' => $type,
            'seo' => seo(null, ['title' => 'Book '.$bookable->name.' | '.setting('site_name')]),
        ]);
    }

    public function store(BookingRequest $request): \Illuminate\Http\RedirectResponse
    {
        $bookable = $this->resolveBookable($request->validated('type'), $request->validated('slug'));

        $booking = $this->bookings->create($request->validated(), $bookable, auth('web')->id());

        $this->sendConfirmation($booking);

        return redirect()->route('booking.success', $booking->booking_code);
    }

    public function success(string $code): View
    {
        $booking = Booking::with(['payments', 'bookable'])->where('booking_code', $code)->firstOrFail();

        return view('frontend.booking-success', [
            'booking' => $booking,
            'razorpayKey' => $this->razorpay->enabled() ? $this->razorpay->key() : null,
            'seo' => ['title' => 'Booking Confirmed - '.$booking->booking_code],
        ]);
    }

    /** Create a Razorpay order for an unpaid booking. */
    public function pay(string $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        abort_unless($this->razorpay->enabled(), 404, 'Online payment is not configured.');
        abort_if($booking->payment_status === 'paid', 400, 'Booking already paid.');

        if (! $this->razorpay->credentialsLookValid()) {
            return response()->json([
                'error' => 'Razorpay Key ID looks wrong — it should start with rzp_test_ or rzp_live_. '.
                    'Check Admin > Settings > Razorpay Key ID / Key Secret.',
            ], 422);
        }

        try {
            $payment = $this->razorpay->createOrder($booking);
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'key' => $this->razorpay->key(),
            'order_id' => $payment->order_id,
            'amount' => (int) round($booking->total_amount * 100),
            'currency' => $booking->currency,
            'name' => setting('site_name', 'Go On Vacations'),
            'prefill' => [
                'name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'contact' => $booking->customer_phone,
            ],
        ]);
    }

    public function callback(Request $request, string $code)
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();

        $ok = $this->razorpay->verify($request->only([
            'razorpay_order_id', 'razorpay_payment_id', 'razorpay_signature',
        ]));

        return redirect()->route('booking.success', $booking->booking_code)
            ->with($ok ? 'success' : 'error', $ok ? 'Payment successful.' : 'Payment verification failed.');
    }

    public function invoice(string $code): View
    {
        $booking = Booking::with(['payments', 'bookable'])->where('booking_code', $code)->firstOrFail();

        return view('frontend.invoice', ['booking' => $booking]);
    }

    protected function resolveBookable(string $type, string $slug)
    {
        return match ($type) {
            'package' => Package::active()->where('slug', $slug)->firstOrFail(),
            'cruise' => Cruise::active()->where('slug', $slug)->firstOrFail(),
            default => abort(404),
        };
    }

    protected function sendConfirmation(Booking $booking): void
    {
        rescue(fn () => Mail::send('emails.booking', ['booking' => $booking], function ($m) use ($booking) {
            $m->to($booking->customer_email)->subject('Booking Received - '.$booking->booking_code);
            if ($admin = setting('email')) {
                $m->cc($admin);
            }
        }), report: false);
    }
}
