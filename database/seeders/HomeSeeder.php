<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\HomeCard;
use App\Models\OfferBanner;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HomeSeeder extends Seeder
{
    use LegacyContent;

    public function run(): void
    {
        $home = $this->legacy()['home'];

        Slider::truncate();
        foreach ($home['sliders'] as $i => $slide) {
            Slider::create([
                'title' => $slide['alt'] ?: 'Banner '.($i + 1),
                'image' => $slide['image'],
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        OfferBanner::truncate();
        foreach ($home['offers'] as $i => $offer) {
            OfferBanner::create([
                'title' => $offer['alt'] ?: 'Special Travel Offer',
                'image' => $offer['image'],
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        HomeCard::truncate();
        foreach ($home['about_cards'] as $i => $card) {
            HomeCard::create([
                'title' => $card['title'],
                'subtitle' => $card['subtitle'],
                'image' => $card['image'],
                'featured' => $card['featured'],
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        // Homepage "Travel By Activity" cards, re-pointed at the new dynamic routes.
        $links = [
            'Hotels Booking' => '/services/hotel-booking',
            'Ticketing' => '/services/ticketing',
            'Visa Assistance' => '/services/visa',
            'Cruises' => '/cruises',
            'Packages' => '/packages',
        ];

        Activity::truncate();
        foreach ($home['activities'] as $i => $activity) {
            Activity::create([
                'name' => $activity['name'],
                'slug' => Str::slug($activity['name']),
                'image' => $activity['image'],
                'link' => $links[$activity['name']] ?? '/packages',
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }

        Testimonial::truncate();
        foreach ($this->legacy()['testimonials'] as $i => $testimonial) {
            Testimonial::create([
                'name' => $testimonial['name'],
                'designation' => $testimonial['role'] ?: 'Customer',
                'image' => $testimonial['img'],
                'rating' => $testimonial['rating'] ?: 5,
                'quote' => $testimonial['quote'],
                'sort_order' => $i + 1,
                'status' => true,
            ]);
        }
    }
}
