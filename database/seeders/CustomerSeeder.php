<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(BookingService $bookings): void
    {
        $customer = User::updateOrCreate(
            ['email' => 'customer@goonvacations.in'],
            [
                'name' => 'Demo Customer',
                'phone' => '+91-9876543210',
                'password' => 'Customer@123',
                'city' => 'Noida',
                'state' => 'Uttar Pradesh',
                'country' => 'India',
                'status' => true,
            ]
        );

        if ($customer->bookings()->exists()) {
            return;
        }

        $packages = Package::active()->ordered()->limit(3)->get();
        $statuses = ['pending', 'confirmed', 'completed'];

        foreach ($packages as $i => $package) {
            $booking = $bookings->create([
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'travel_date' => now()->addDays(20 + ($i * 15))->toDateString(),
                'adults' => 2,
                'children' => $i,
                'infants' => 0,
                'rooms' => 1,
                'special_request' => $i === 0 ? 'Please arrange an airport pickup.' : null,
            ], $package, $customer->id);

            $bookings->changeStatus($booking, $statuses[$i] ?? 'pending');
        }

        // Wishlist samples
        foreach (Package::active()->ordered()->limit(2)->get() as $package) {
            $customer->wishlists()->firstOrCreate([
                'wishable_type' => $package->getMorphClass(),
                'wishable_id' => $package->id,
            ]);
        }
    }
}
