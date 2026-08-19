<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@goonvacations.in'],
            [
                'name' => 'Super Admin',
                'phone' => '+91-9354821965',
                'password' => 'Admin@12345',
                'status' => true,
            ]
        );

        $admin->syncRoles(['Super Admin']);
    }
}
