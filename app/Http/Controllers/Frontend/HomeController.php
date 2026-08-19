<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\HomeCard;
use App\Models\OfferBanner;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $international = Category::active()->type('package')->where('slug', 'international')->first();
        $domestic = Category::active()->type('package')->where('slug', 'domestic')->first();

        return view('frontend.home', [
            'sliders' => Slider::active()->ordered()->get(),
            'offers' => OfferBanner::active()->ordered()->get(),
            'homeDestinations' => Destination::active()->where('show_on_home', true)->ordered()->get(),
            'aboutCards' => HomeCard::active()->ordered()->get(),
            'intlDestinations' => $this->destinationsFor($international?->id),
            'domesticDestinations' => $this->destinationsFor($domestic?->id),
            'activities' => Activity::active()->ordered()->get(),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'seo' => seo(null, [
                'title' => setting('home_meta_title', setting('site_name', 'Go On Vacations')),
                'description' => setting('home_meta_description'),
                'keywords' => setting('home_meta_keywords'),
            ]),
        ]);
    }

    protected function destinationsFor(?int $categoryId)
    {
        if (! $categoryId) {
            return collect();
        }

        return Destination::active()->where('category_id', $categoryId)->ordered()->get();
    }
}
