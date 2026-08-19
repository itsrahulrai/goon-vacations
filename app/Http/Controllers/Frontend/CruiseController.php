<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cruise;
use Illuminate\Contracts\View\View;

class CruiseController extends Controller
{
    public function index(): View
    {
        return view('frontend.cruises.index', [
            'cruises' => Cruise::active()->ordered()->paginate(9),
            'seo' => seo(null, ['title' => 'Cruise Packages | '.setting('site_name', 'Go On Vacations')]),
        ]);
    }

    public function show(string $slug): View
    {
        $cruise = Cruise::active()->with('blocks')->where('slug', $slug)->firstOrFail();

        return view('frontend.cruises.show', [
            'item' => $cruise,
            'seo' => seo($cruise, ['og_image' => $cruise->og_image ?: $cruise->banner]),
        ]);
    }
}
