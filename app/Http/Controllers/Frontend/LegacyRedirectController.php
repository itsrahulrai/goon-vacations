<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LegacyRedirectController extends Controller
{
    /** Preserve SEO from the old static .php site by 301-redirecting known legacy URLs. */
    public function redirect(string $file): RedirectResponse
    {
        $map = [
            'index' => '/',
            'about' => '/about',
            'contact-us' => '/contact-us',
            'packages' => '/services/packages',
            'ticketing' => '/services/ticketing',
            'visa' => '/services/visa',
            'hotel-booking' => '/services/hotel-booking',
        ];

        foreach (['thailand', 'bali', 'singapore', 'europe', 'vietnam', 'dubai', 'maldives',
                  'north-east', 'south', 'rajasthan', 'kashmir', 'goa'] as $slug) {
            $map[$slug] = '/packages/'.$slug;
        }

        foreach (['royal-caribbean-cruise', 'celebrity-cruise', 'genting-dream-cruise',
                  'cordelia-cruise', 'disney-cruise'] as $slug) {
            $map[$slug] = '/cruises/'.$slug;
        }

        abort_unless(isset($map[$file]), 404);

        return redirect($map[$file], 301);
    }
}
