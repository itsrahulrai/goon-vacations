<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /** Read a site setting with fallback. */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('media')) {
    /**
     * Resolve an image path to a public URL.
     * Legacy theme images live under public/assets/... , uploaded images under storage.
     */

    function media(?string $path, ?string $fallback = null): string
{
    $path = $path ?: $fallback;

    if (blank($path)) {
        return asset('assets/img/logo/logo2.png');
    }

    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }

    if (str_starts_with($path, 'assets/')) {
        return asset($path);
    }

    return asset('storage/' . ltrim($path, '/'));
}


}

if (! function_exists('money')) {
    /** Format an amount in Indian rupees. */
    function money($amount, bool $symbol = true): string
    {
        $n = number_format((float) $amount, 0, '.', ',');

        return $symbol ? '₹'.$n : $n;
    }
}

if (! function_exists('whatsapp_link')) {
    /** Build a wa.me link using the configured WhatsApp number. */
    function whatsapp_link(string $text = ''): string
    {
        $number = preg_replace('/\D+/', '', (string) setting('whatsapp', '919354821965'));

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('seo')) {
    /** Build the SEO array consumed by the frontend layout. */
    function seo(?object $model = null, array $overrides = []): array
    {
        return array_filter(array_merge([
            'title' => $model->meta_title ?? null,
            'description' => $model->meta_description ?? null,
            'keywords' => $model->meta_keywords ?? null,
            'canonical' => $model->canonical_url ?? null,
            'og_image' => $model->og_image ?? ($model->banner ?? null),
        ], $overrides), fn ($v) => ! is_null($v));
    }
}
