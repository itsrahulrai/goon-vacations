<?php

namespace Database\Seeders;

use App\Models\Cruise;
use App\Models\Destination;
use App\Models\Menu;
use App\Models\Service;
use App\Services\MenuService;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::whereNotNull('parent_id')->delete();
        Menu::whereNull('parent_id')->delete();

        // ---------------------------------------------------------- header
        $sort = 0;

        Menu::create(['title' => 'Home', 'type' => 'route', 'route' => 'home', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);
        Menu::create(['title' => 'About', 'type' => 'page', 'url' => '/about', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);

        // International / Domestic dropdowns built from the Destination table
        foreach (['International' => 'international', 'Domestic' => 'domestic'] as $label => $categorySlug) {
            $parent = Menu::create([
                'title' => $label, 'type' => 'custom', 'url' => null,
                'position' => 'header', 'sort_order' => ++$sort, 'status' => true,
            ]);

            $children = Destination::active()
                ->whereHas('category', fn ($q) => $q->where('slug', $categorySlug))
                ->ordered()->get();

            foreach ($children as $i => $destination) {
                Menu::create([
                    'parent_id' => $parent->id,
                    'title' => $destination->name,
                    'type' => 'destination',
                    'ref_id' => $destination->id,
                    'url' => '/packages/'.$destination->slug,
                    'position' => 'header',
                    'sort_order' => $i + 1,
                    'status' => true,
                ]);
            }
        }

        // Cruises dropdown
        $cruiseParent = Menu::create(['title' => 'Cruises', 'type' => 'custom', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);
        foreach (Cruise::active()->ordered()->get() as $i => $cruise) {
            Menu::create([
                'parent_id' => $cruiseParent->id,
                'title' => $cruise->name,
                'type' => 'cruise',
                'ref_id' => $cruise->id,
                'url' => '/cruises/'.$cruise->slug,
                'position' => 'header',
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        // Services dropdown
        $serviceParent = Menu::create(['title' => 'Services', 'type' => 'custom', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);
        foreach (Service::active()->ordered()->get() as $i => $service) {
            Menu::create([
                'parent_id' => $serviceParent->id,
                'title' => $service->name,
                'type' => 'service',
                'ref_id' => $service->id,
                'url' => '/services/'.$service->slug,
                'position' => 'header',
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        Menu::create(['title' => 'Hotels', 'type' => 'service', 'url' => '/services/hotel-booking', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);
        Menu::create(['title' => 'Contact', 'type' => 'route', 'route' => 'contact', 'position' => 'header', 'sort_order' => ++$sort, 'status' => true]);

        // ------------------------------------------------- footer: company
        $company = [
            ['title' => 'Home', 'type' => 'route', 'route' => 'home'],
            ['title' => 'About Us', 'type' => 'page', 'url' => '/about'],
            ['title' => 'Ticketing', 'type' => 'service', 'url' => '/services/ticketing'],
            ['title' => 'Visa', 'type' => 'service', 'url' => '/services/visa'],
            ['title' => 'Packages', 'type' => 'route', 'route' => 'packages.index'],
            ['title' => 'Contact Us', 'type' => 'route', 'route' => 'contact'],
        ];

        foreach ($company as $i => $item) {
            Menu::create($item + ['position' => 'footer_company', 'sort_order' => $i + 1, 'status' => true]);
        }

        // -------------------------------------------- footer: destinations
        $footerDestinations = Destination::active()
            ->whereHas('category', fn ($q) => $q->where('slug', 'international'))
            ->ordered()->get();

        foreach ($footerDestinations as $i => $destination) {
            Menu::create([
                'title' => $destination->name,
                'type' => 'destination',
                'ref_id' => $destination->id,
                'url' => '/packages/'.$destination->slug,
                'position' => 'footer_destination',
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        MenuService::flush();
    }
}
