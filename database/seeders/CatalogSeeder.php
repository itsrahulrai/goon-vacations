<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    use LegacyContent;

    public function run(): void
    {
        $categories = [
            ['name' => 'International', 'slug' => 'international', 'type' => 'package', 'sort_order' => 1],
            ['name' => 'Domestic', 'slug' => 'domestic', 'type' => 'package', 'sort_order' => 2],
            ['name' => 'Cruises', 'slug' => 'cruises', 'type' => 'cruise', 'sort_order' => 3],
            ['name' => 'Services', 'slug' => 'services', 'type' => 'service', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category + ['status' => true]);
        }

        $home = $this->legacy()['home'];

        // Home slider destinations + tour cards, merged into one Destination record per place.
        $tourCards = collect(array_merge($home['tours_intl'], $home['tours_dom']))->keyBy(fn ($t) => str_replace('.php', '', $t['link']));
        $sliderCards = collect($home['destinations'])->keyBy(fn ($d) => str_replace('.php', '', $d['link']));

        $sort = 0;

        foreach ($this->legacy()['packages'] as $package) {
            $slug = $package['slug'];
            $card = $tourCards->get($slug, []);
            $slide = $sliderCards->get($slug, []);
            $category = Category::where('slug', strtolower($package['category']))->first();

            Destination::updateOrCreate(['slug' => $slug], [
                'category_id' => $category?->id,
                'name' => $package['name'],
                'image' => $slide['image'] ?? $package['banner'],
                'icon' => $slide['icon'] ?? 'assets/img/icon/hiking.svg',
                'thumbnail' => $card['image'] ?? $package['thumbnail'],
                'banner' => $package['banner'],
                'tagline' => $card['location'] ?? null,
                'badge' => $card['badge'] ?? null,
                'badge_color' => $card['badge_color'] ?? null,
                'description' => strip_tags($package['description'] ?? ''),
                'show_on_home' => $sliderCards->has($slug),
                'featured' => ($card['badge'] ?? '') === 'Featured',
                'sort_order' => ++$sort,
                'status' => true,
                'meta_title' => $package['meta_title'],
                'meta_description' => $package['meta_description'],
                'meta_keywords' => $package['meta_keywords'],
            ]);
        }
    }
}
