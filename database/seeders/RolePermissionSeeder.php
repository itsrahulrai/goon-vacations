<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /** Modules that get the standard view/create/edit/delete permission set. */
    protected array $modules = [
        'dashboard', 'categories', 'destinations', 'packages', 'cruises', 'services',
        'activities', 'sliders', 'offer-banners', 'home-cards', 'testimonials', 'menus',
        'bookings', 'payments', 'customers', 'blogs', 'pages', 'enquiries', 'newsletters',
        'settings', 'roles', 'admins',
    ];

    public function run(): void
    {
        Artisan::call('cache:clear');

        $all = [];

        foreach ($this->modules as $module) {
            foreach (['view', 'create', 'edit', 'delete'] as $action) {
                $name = "{$module}.{$action}";
                Permission::firstOrCreate(['name' => $name, 'guard_name' => 'admin']);
                $all[] = $name;
            }
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
        $superAdmin->syncPermissions($all);

        $manager = Role::firstOrCreate(['name' => 'Content Manager', 'guard_name' => 'admin']);
        $manager->syncPermissions(array_filter($all, function ($p) {
            $module = explode('.', $p)[0];

            return ! in_array($module, ['settings', 'roles', 'admins', 'payments']);
        }));

        $support = Role::firstOrCreate(['name' => 'Booking Support', 'guard_name' => 'admin']);
        $support->syncPermissions([
            'dashboard.view', 'bookings.view', 'bookings.edit',
            'customers.view', 'enquiries.view', 'enquiries.edit', 'payments.view',
        ]);
    }
}
