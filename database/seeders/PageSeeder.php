<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    use LegacyContent;

    public function run(): void
    {
        $about = $this->legacy()['about'];

        Page::updateOrCreate(['slug' => 'about'], [
            'title' => 'About Us',
            'content' => $about['html'],
            'status' => true,
            'meta_title' => $about['meta_title'],
            'meta_description' => $about['meta_description'],
            'meta_keywords' => $about['meta_keywords'],
        ]);

        Page::updateOrCreate(['slug' => 'privacy-policy'], [
            'title' => 'Privacy Policy',
            'content' => '<p>We respect your privacy. Any personal information you share with Go On Vacations is used solely to process your travel enquiries and bookings, and is never sold to third parties.</p>',
            'status' => true,
            'meta_title' => 'Privacy Policy | Go On Vacations',
        ]);

        Page::updateOrCreate(['slug' => 'terms-conditions'], [
            'title' => 'Terms & Conditions',
            'content' => '<p>All bookings made with Go On Vacations are subject to availability and the terms of our supplier partners. Prices quoted are indicative and confirmed at the time of booking.</p>',
            'status' => true,
            'meta_title' => 'Terms & Conditions | Go On Vacations',
        ]);
    }
}
