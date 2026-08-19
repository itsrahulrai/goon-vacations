<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\Booking;
use App\Models\Cruise;
use App\Models\Package;
use App\Models\Wishlist;
use App\Services\FileUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function dashboard(): View
    {
        $user = auth('web')->user();

        return view('frontend.account.dashboard', [
            'user' => $user,
            'bookingsCount' => $user->bookings()->count(),
            'pendingCount' => $user->bookings()->status('pending')->count(),
            'wishlistCount' => $user->wishlists()->count(),
            'recent' => $user->bookings()->with('bookable')->limit(5)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('frontend.account.profile', ['user' => auth('web')->user()]);
    }

    public function updateProfile(ProfileRequest $request, FileUploadService $uploader): RedirectResponse
    {
        $user = auth('web')->user();
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $uploader->upload($request->file('avatar'), 'avatars', $user->avatar);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function bookings(): View
    {
        return view('frontend.account.bookings', [
            'bookings' => auth('web')->user()->bookings()->with('bookable')->paginate(10),
        ]);
    }

    public function bookingShow(string $code): View
    {
        $booking = Booking::with(['bookable', 'payments'])
            ->where('user_id', auth('web')->id())
            ->where('booking_code', $code)
            ->firstOrFail();

        return view('frontend.account.booking-show', ['booking' => $booking]);
    }

    public function wishlist(): View
    {
        return view('frontend.account.wishlist', [
            'items' => auth('web')->user()->wishlists()->with('wishable')->latest()->paginate(12),
        ]);
    }

    /** Toggle a package or cruise in the customer wishlist. */
    public function toggleWishlist(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => 'required|in:package,cruise',
            'id' => 'required|integer',
        ]);

        $model = $data['type'] === 'package'
            ? Package::findOrFail($data['id'])
            : Cruise::findOrFail($data['id']);

        $existing = Wishlist::where('user_id', auth('web')->id())
            ->where('wishable_type', $model->getMorphClass())
            ->where('wishable_id', $model->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $msg = 'Removed from wishlist.';
        } else {
            Wishlist::create([
                'user_id' => auth('web')->id(),
                'wishable_type' => $model->getMorphClass(),
                'wishable_id' => $model->id,
            ]);
            $msg = 'Added to wishlist.';
        }

        return back()->with('success', $msg);
    }
}
