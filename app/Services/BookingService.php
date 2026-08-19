<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    /** Create a booking from validated data for a bookable model. */
    public function create(array $data, $bookable = null, ?int $userId = null): Booking
    {
        // Guard against accidental double form submission (double-click, back-button resubmit,
        // slow network retry): same customer + same package/cruise + same travel date within
        // the last 2 minutes is treated as a resubmit, not a genuine second booking.
        if ($bookable) {
            $recent = Booking::where('bookable_type', $bookable->getMorphClass())
                ->where('bookable_id', $bookable->id)
                ->where('customer_email', $data['customer_email'])
                ->where('travel_date', $data['travel_date'] ?? null)
                ->where('created_at', '>=', now()->subMinutes(2))
                ->latest()
                ->first();

            if ($recent) {
                return $recent;
            }
        }

        return DB::transaction(function () use ($data, $bookable, $userId) {
            $unitPrice = $bookable?->final_price ?? 0;
            $adults = (int) ($data['adults'] ?? 1);
            $children = (int) ($data['children'] ?? 0);

            $base = round(($unitPrice * $adults) + ($unitPrice * 0.6 * $children), 2);
            $discount = 0;
            $gstPercentage = (float) ($bookable->gst_percentage ?? 5);
            $tax = round(($base - $discount) * $gstPercentage / 100, 2);
            $total = round($base - $discount + $tax, 2);

            return Booking::create([
                'booking_code' => $this->generateCode(),
                'user_id' => $userId,
                'bookable_type' => $bookable ? $bookable->getMorphClass() : null,
                'bookable_id' => $bookable?->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'travel_date' => $data['travel_date'] ?? null,
                'adults' => $adults,
                'children' => $children,
                'infants' => (int) ($data['infants'] ?? 0),
                'rooms' => (int) ($data['rooms'] ?? 1),
                'special_request' => $data['special_request'] ?? null,
                'base_amount' => $base,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'gst_percentage' => $gstPercentage,
                'total_amount' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);
        });
    }

    public function generateCode(): string
    {
        do {
            $code = 'GOV'.date('ymd').strtoupper(Str::random(5));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    public function changeStatus(Booking $booking, string $status, ?string $note = null): Booking
    {
        $booking->status = $status;
        $booking->admin_note = $note ?: $booking->admin_note;
        $booking->confirmed_at = $status === 'confirmed' ? now() : $booking->confirmed_at;
        $booking->cancelled_at = $status === 'cancelled' ? now() : $booking->cancelled_at;
        $booking->save();

        return $booking;
    }
}
