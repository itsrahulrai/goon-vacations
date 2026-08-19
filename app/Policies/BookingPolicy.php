<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /** A customer may only read their own bookings. */
    public function view(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id;
    }

    /** Bookings can only be cancelled by their owner while still pending. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id && $booking->status === 'pending';
    }
}
