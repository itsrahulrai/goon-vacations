<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminSeeder::class,
            SettingSeeder::class,
            CatalogSeeder::class,      // categories + destinations
            PackageSeeder::class,      // 12 real destination packages
            CruiseSeeder::class,       // 5 real cruises
            ServiceSeeder::class,      // ticketing / visa / packages / hotel-booking
            HomeSeeder::class,         // sliders, offers, activities, about cards, testimonials
            MenuSeeder::class,         // header + footer navigation
            PageSeeder::class,         // about page etc.
            CustomerSeeder::class,     // demo customer + bookings
        ]);
    }
}
