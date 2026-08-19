<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PackageFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->city().' Holiday';
        $price = $this->faker->numberBetween(15000, 150000);

        return [
            'category_id' => Category::factory(),
            'destination_id' => Destination::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(1, 9999),
            'package_code' => 'GOV-'.strtoupper(Str::random(6)),
            'location' => $this->faker->country(),
            'duration' => $this->faker->numberBetween(3, 12).' Days',
            'days' => $this->faker->numberBetween(3, 12),
            'nights' => $this->faker->numberBetween(2, 11),
            'group_size' => 'Customizable',
            'package_type' => 'Holiday / Adventure',
            'date_text' => 'Flexible Dates',
            'starting_price' => $price,
            'offer_price' => (int) ($price * 0.9),
            'rating' => $this->faker->randomFloat(1, 4, 5),
            'short_description' => $this->faker->sentence(14),
            'description' => '<p>'.$this->faker->paragraph(6).'</p>',
            'featured' => $this->faker->boolean(30),
            'popular' => $this->faker->boolean(50),
            'status' => true,
        ];
    }
}
