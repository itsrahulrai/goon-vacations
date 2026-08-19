<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use LegacyContent;

    public function run(): void
    {
        $sort = 0;

        foreach ($this->legacy()['services'] as $row) {
            $service = Service::updateOrCreate(['slug' => $row['slug']], [
                'name' => $row['breadcrumb'] ?: $row['title'],
                'badge' => $row['badge'],
                'title' => $row['title'],
                'location' => $row['location'],
                'thumbnail' => $row['banner'],
                'banner' => $row['banner'],
                'intro' => $row['intro'],
                'cta_title' => $row['cta_title'],
                'cta_text' => $row['cta_text'],
                'rating' => 5,
                'sort_order' => ++$sort,
                'status' => true,
                'meta_title' => $row['meta_title'],
                'meta_description' => $row['meta_description'],
                'meta_keywords' => $row['meta_keywords'],
            ]);

            $service->blocks()->delete();

            foreach ($row['blocks'] as $i => $block) {
                $service->blocks()->create([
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
