<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use Razorpay\Api\Api;

class RazorpayService
{
    protected ?Api $api = null;

    public function key(): ?string
    {
        return trim((string) (Setting::get('razorpay_key') ?: config('services.razorpay.key'))) ?: null;
    }

    public function secret(): ?string
    {
        return trim((string) (Setting::get('razorpay_secret') ?: config('services.razorpay.secret'))) ?: null;
    }

    public function enabled(): bool
    {
        return filled($this->key()) && filled($this->secret());
    }

    /** Razorpay Key IDs always start with rzp_test_ or rzp_live_. Catches a pasted
     *  Key Secret into the Key ID field (or vice-versa) before ever hitting the API. */
    public function credentialsLookValid(): bool
    {
        return $this->enabled() && (bool) preg_match('/^rzp_(test|live)_/', (string) $this->key());
    }

    protected function api(): Api
    {
        return $this->api ??= new Api($this->key(), $this->secret());
    }

    /** Create a Razorpay order for a booking and persist a Payment row.
     *  Reuses an existing not-yet-captured order instead of minting a new one each time
     *  the checkout is opened, so retries/refreshes never create duplicate payment attempts. */
    public function createOrder(Booking $booking): Payment
    {
        $existing = $booking->payments()
            ->where('gateway', 'razorpay')
            ->whereIn('status', ['created'])
            ->first();

        if ($existing) {
            return $existing;
        }

        try {
            $order = $this->api()->order->create([
                'receipt' => $booking->booking_code,
                'amount' => (int) round($booking->total_amount * 100),
                'currency' => $booking->currency,
                'notes' => ['booking_code' => $booking->booking_code],
            ]);
        } catch (\Razorpay\Api\Errors\BadRequestError $e) {
            \Illuminate\Support\Facades\Log::error('Razorpay order create failed: '.$e->getMessage());

            throw new \RuntimeException(
                'Razorpay rejected the request: '.$e->getMessage().
                '. Check the Razorpay Key ID / Key Secret in Admin > Settings — they must be an '.
                'exact, un-truncated matching pair from the same (test or live) Razorpay mode.'
            );
        }

        return Payment::create([
            'booking_id' => $booking->id,
            'gateway' => 'razorpay',
            'order_id' => $order['id'],
            'amount' => $booking->total_amount,
            'currency' => $booking->currency,
            'status' => 'created',
            'meta' => $order->toArray(),
        ]);
    }

    /** Verify a Razorpay callback signature and mark the payment captured. */
    public function verify(array $payload): bool
    {
        $payment = Payment::where('order_id', $payload['razorpay_order_id'] ?? '')->firstOrFail();

        try {
            $this->api()->utility->verifyPaymentSignature([
                'razorpay_order_id' => $payload['razorpay_order_id'],
                'razorpay_payment_id' => $payload['razorpay_payment_id'],
                'razorpay_signature' => $payload['razorpay_signature'],
            ]);
        } catch (\Throwable $e) {
            $payment->update(['status' => 'failed', 'meta' => ['error' => $e->getMessage()]]);

            return false;
        }

        $payment->update([
            'payment_id' => $payload['razorpay_payment_id'],
            'signature' => $payload['razorpay_signature'],
            'status' => 'captured',
        ]);

        $booking = $payment->booking;
        $booking->paid_amount = $booking->paid_amount + $payment->amount;
        $booking->payment_status = $booking->paid_amount >= $booking->total_amount ? 'paid' : 'partial';
        $booking->status = $booking->status === 'pending' ? 'confirmed' : $booking->status;
        $booking->confirmed_at ??= now();
        $booking->save();

        return true;
    }
}
