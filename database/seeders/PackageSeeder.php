<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    use LegacyContent;

    /** Indicative starting prices (INR, per person) for the demo catalogue. */
    protected array $prices = [
        'thailand' => [34999, 29999], 'bali' => [44999, 39999], 'singapore' => [54999, 47999],
        'europe' => [149999, 134999], 'vietnam' => [39999, 34999], 'dubai' => [49999, 42999],
        'maldives' => [79999, 69999], 'north-east' => [24999, 21999], 'south' => [27999, 23999],
        'rajasthan' => [19999, 16999], 'kashmir' => [29999, 24999], 'goa' => [17999, 14999],
    ];

    public function run(): void
    {
        $sort = 0;

        foreach ($this->legacy()['packages'] as $row) {
            $category = Category::where('slug', strtolower($row['category']))->first();
            $destination = Destination::where('slug', $row['slug'])->first();
            [$price, $offer] = $this->prices[$row['slug']] ?? [29999, 24999];

            $package = Package::updateOrCreate(['slug' => $row['slug']], [
                'category_id' => $category->id,
                'destination_id' => $destination?->id,
                'name' => $row['name'],
                'package_code' => 'GOV-'.strtoupper(substr(md5($row['slug']), 0, 6)),
                'thumbnail' => $destination?->thumbnail ?: $row['thumbnail'],
                'banner' => $row['banner'],
                'badge' => $destination?->badge,
                'badge_color' => $destination?->badge_color,
                'location' => $row['location'],
                'duration' => $row['duration'],
                'days' => (int) filter_var($row['duration'], FILTER_SANITIZE_NUMBER_INT) ?: 0,
                'nights' => max(0, ((int) filter_var($row['duration'], FILTER_SANITIZE_NUMBER_INT)) - 1),
                'group_size' => $row['group_size'],
                'package_type' => $row['tour_type'],
                'date_text' => $row['date_text'],
                'starting_price' => $price,
                'offer_price' => $offer,
                'discount' => round((($price - $offer) / max($price, 1)) * 100, 2),
                'rating' => 5,
                'short_description' => \Illuminate\Support\Str::limit(strip_tags($row['description']), 180),
                'description' => $row['description'],
                'terms_conditions' => '<p>Rates are subject to availability at the time of confirmation. Prices may change during peak season, festivals and long weekends.</p>',
                'important_notes' => '<p>Carry a valid photo ID for all travellers. Passport validity of at least six months is required for international travel.</p>',
                'cancellation_policy' => '<ul><li>30+ days before departure: 10% of the tour cost</li><li>15-29 days: 30% of the tour cost</li><li>7-14 days: 50% of the tour cost</li><li>Less than 7 days: 100% of the tour cost</li></ul>',
                'payment_policy' => '<ul><li>25% advance at the time of booking</li><li>50% 30 days before departure</li><li>Balance 15 days before departure</li></ul>',
                'featured' => $destination?->featured ?? false,
                'popular' => true,
                'sort_order' => ++$sort,
                'status' => true,
                'meta_title' => $row['meta_title'],
                'meta_description' => $row['meta_description'],
                'meta_keywords' => $row['meta_keywords'],
            ]);

            // Gallery
            $package->galleries()->delete();
            foreach ($row['gallery'] as $i => $image) {
                $package->galleries()->create(['image' => $image, 'alt' => $row['name'], 'sort_order' => $i]);
            }

            // Itinerary
            $package->itineraries()->delete();
            foreach ($row['itinerary'] as $i => $day) {
                $package->itineraries()->create([
                    'day_number' => (int) $day['no'] ?: ($i + 1),
                    'title' => $day['title'],
                    'time_slot' => $day['time'],
                    'description' => $day['body'],
                ]);
            }

            // Inclusions / exclusions / highlights
            $package->items()->delete();
            foreach ($row['included'] as $i => $content) {
                $package->items()->create(['type' => 'inclusion', 'content' => $content, 'sort_order' => $i]);
            }
            foreach ($row['excluded'] as $i => $content) {
                $package->items()->create(['type' => 'exclusion', 'content' => $content, 'sort_order' => $i]);
            }
            foreach ($row['highlights'] as $group) {
                foreach ($group['items'] as $i => $content) {
                    $package->items()->create([
                        'type' => 'highlight',
                        'group_title' => $group['title'],
                        'content' => $content,
                        'sort_order' => $i,
                    ]);
                }
            }

            // FAQs
            $package->faqs()->delete();
            foreach ($row['faqs'] as $i => $faq) {
                $package->faqs()->create(['question' => $faq['q'], 'answer' => $faq['a'], 'sort_order' => $i]);
            }

            // Sample hotels & departure dates so the module is demonstrable
            $package->hotels()->delete();
            $package->hotels()->createMany([
                ['hotel_name' => $row['name'].' City Hotel', 'hotel_category' => '4 Star', 'room_type' => 'Deluxe Room', 'nights' => 3, 'meal_plan' => 'Breakfast', 'sort_order' => 0],
                ['hotel_name' => $row['name'].' Beach Resort', 'hotel_category' => '4 Star', 'room_type' => 'Superior Room', 'nights' => 2, 'meal_plan' => 'Breakfast + Dinner', 'sort_order' => 1],
            ]);

            $package->departures()->delete();
            foreach ([15, 45, 75] as $offset) {
                $package->departures()->create([
                    'departure_date' => now()->addDays($offset)->toDateString(),
                    'price' => $offer,
                    'seats' => 20,
                    'status' => true,
                ]);
            }
        }
    }
}
