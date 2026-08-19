<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function show(string $slug): View
    {
        $service = Service::active()->with('blocks')->where('slug', $slug)->firstOrFail();

        return view('frontend.services.show', [
            'item' => $service,
            'seo' => seo($service, ['og_image' => $service->og_image ?: $service->banner]),
        ]);
    }
}
