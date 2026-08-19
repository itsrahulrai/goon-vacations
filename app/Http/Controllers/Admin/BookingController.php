<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function __construct(protected BookingService $bookings) {}

    public function index(Request $request): View
    {
        $list = Booking::query()
            ->with(['bookable', 'user:id,name'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->string('payment_status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($x) => $x->where('booking_code', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_email', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term));
            })
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings.index', ['bookings' => $list]);
    }

    public function show(int $id): View
    {
        $booking = Booking::with(['bookable', 'payments', 'user'])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', Booking::STATUSES),
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $booking = $this->bookings->changeStatus(
            Booking::findOrFail($id),
            $data['status'],
            $data['admin_note'] ?? null
        );

        rescue(fn () => Mail::send('emails.booking-status', ['booking' => $booking], function ($m) use ($booking) {
            $m->to($booking->customer_email)->subject('Booking '.ucfirst($booking->status).' - '.$booking->booking_code);
        }), report: false);

        return back()->with('success', 'Booking marked as '.$data['status'].'.');
    }

    /** Record an offline / manual payment against a booking. */
    public function recordPayment(Request $request, int $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'nullable|string|max:50',
            'payment_id' => 'nullable|string|max:100',
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'gateway' => 'manual',
            'payment_id' => $data['payment_id'] ?? null,
            'amount' => $data['amount'],
            'currency' => $booking->currency,
            'method' => $data['method'] ?? 'offline',
            'status' => 'captured',
        ]);

        $booking->paid_amount += $data['amount'];
        $booking->payment_status = $booking->paid_amount >= $booking->total_amount ? 'paid' : 'partial';
        $booking->save();

        return back()->with('success', 'Payment recorded.');
    }

    public function invoice(int $id): View
    {
        $booking = Booking::with(['bookable', 'payments'])->findOrFail($id);

        return view('frontend.invoice', compact('booking'));
    }

    public function destroy(int $id): RedirectResponse
    {
        Booking::findOrFail($id)->delete();

        return back()->with('success', 'Booking deleted.');
    }

    public function payments(Request $request): View
    {
        $payments = Payment::with('booking')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($x) => $x->where('payment_id', 'like', $term)->orWhere('order_id', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings.payments', compact('payments'));
    }
}
