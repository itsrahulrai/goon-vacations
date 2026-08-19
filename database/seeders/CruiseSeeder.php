<?php

namespace Database\Seeders;

use App\Models\Cruise;
use Illuminate\Database\Seeder;

class CruiseSeeder extends Seeder
{
    use LegacyContent;

    protected array $prices = [
        'royal-caribbean-cruise' => [89999, 79999],
        'celebrity-cruise' => [109999, 94999],
        'genting-dream-cruise' => [64999, 54999],
        'cordelia-cruise' => [34999, 29999],
        'disney-cruise' => [129999, 114999],
    ];

    public function run(): void
    {
        $sort = 0;

        foreach ($this->legacy()['cruises'] as $row) {
            [$price, $offer] = $this->prices[$row['slug']] ?? [59999, 49999];

            $cruise = Cruise::updateOrCreate(['slug' => $row['slug']], [
                'name' => $row['breadcrumb'] ?: $row['title'],
                'badge' => $row['badge'],
                'title' => $row['title'],
                'location' => $row['location'],
                'thumbnail' => $row['banner'],
                'banner' => $row['banner'],
                'intro' => $row['intro'],
                'cta_title' => $row['cta_title'],
                'cta_text' => $row['cta_text'],
                'starting_price' => $price,
                'offer_price' => $offer,
                'rating' => 5,
                'featured' => $sort < 2,
                'sort_order' => ++$sort,
                'status' => true,
                'meta_title' => $row['meta_title'],
                'meta_description' => $row['meta_description'],
                'meta_keywords' => $row['meta_keywords'],
            ]);

            $cruise->blocks()->delete();

            foreach ($row['blocks'] as $i => $block) {
                $cruise->blocks()->create([
                    'title' => $block['title'],
                    'body' => $block['paras'][0] ?? null,
                    'items' => $block['items'],
                    'sort_order' => $i,
                    'status' => true,
                ]);
            }
        }
    }
}
