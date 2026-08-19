<?php

namespace Database\Factories;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $base = $this->faker->numberBetween(20000, 200000);
        $tax = round($base * 0.05, 2);

        return [
            'booking_code' => 'GOV'.date('ymd').strtoupper(Str::random(5)),
            'user_id' => User::factory(),
            'bookable_type' => 'package',
            'bookable_id' => Package::factory(),
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->safeEmail(),
            'customer_phone' => $this->faker->numerify('+91-9#########'),
            'travel_date' => now()->addDays($this->faker->numberBetween(10, 120)),
            'adults' => $this->faker->numberBetween(1, 4),
            'children' => $this->faker->numberBetween(0, 2),
            'infants' => 0,
            'rooms' => $this->faker->numberBetween(1, 3),
            'base_amount' => $base,
            'tax_amount' => $tax,
            'total_amount' => $base + $tax,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'completed']),
            'payment_status' => 'unpaid',
        ];
    }
}
