<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /** Package listing with category / destination filters. */
    public function index(Request $request): View
    {
        $packages = Package::query()
            ->active()
            ->with(['category:id,name,slug', 'destination:id,name,slug'])
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->string('category'))))
            ->when($request->filled('destination'), fn ($q) => $q->whereHas('destination', fn ($d) => $d->where('slug', $request->string('destination'))))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.packages.index', [
            'packages' => $packages,
            'categories' => Category::active()->type('package')->ordered()->get(),
            'destinations' => Destination::active()->ordered()->get(),
            'seo' => seo(null, [
                'title' => 'Holiday & Tour Packages | '.setting('site_name', 'Go On Vacations'),
                'description' => 'Explore exciting domestic and international holiday tour packages with Go On Vacations.',
            ]),
        ]);
    }

    /** Package / destination detail page (same design as the legacy destination pages). */
    public function show(string $slug): View
    {
        $package = Package::query()
            ->active()
            ->with([
                'category:id,name,slug', 'destination:id,name,slug',
                'galleries', 'itineraries', 'items', 'faqs', 'hotels', 'departures',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Package::active()
            ->where('category_id', $package->category_id)
            ->where('id', '!=', $package->id)
            ->ordered()->limit(3)->get();

        return view('frontend.packages.show', [
            'package' => $package,
            'related' => $related,
            'seo' => seo($package, ['og_image' => $package->og_image ?: $package->banner]),
        ]);
    }

    /** Destination landing: redirect to its primary package, else list. */
    public function destination(string $slug)
    {
        $destination = Destination::active()->where('slug', $slug)->firstOrFail();

        $package = Package::active()->where('destination_id', $destination->id)->ordered()->first();

        if ($package) {
            return $this->show($package->slug);
        }

        return redirect()->route('packages.index', ['destination' => $destination->slug]);
    }
}
