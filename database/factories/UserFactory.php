<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->numerify('+91-9#########'),
            'email_verified_at' => now(),
            'password' => 'password',
            'city' => $this->faker->city(),
            'country' => 'India',
            'status' => true,
            'remember_token' => Str::random(10),
        ];
    }
}
