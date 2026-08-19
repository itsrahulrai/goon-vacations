<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    use LegacyContent;

    public function run(): void
    {
        $home = $this->legacy()['home_meta'] ?? [];

        $settings = [
            'general' => [
                'site_name' => 'Go On Vacations',
                'site_tagline' => 'A Unit of Govindama Enterprises',
                'logo' => 'assets/img/logo/logo2.png',
                'footer_logo' => 'assets/img/logo/logo2.png',
                'favicon' => 'assets/img/logo/logo-01.png',
                'footer_about' => 'Welcome to Go On Vacations, your trusted travel partner for unforgettable journeys, handcrafted itineraries, personalized tours, premium accommodations, and seamless travel experiences designed around your dreams.',
                'copyright' => 'GO ON Vacations',
                'developed_by' => 'Hover Business Services LLP',
                'developed_by_url' => 'https://hoverbusinessservices.com/',
                'home_about_title' => 'YOUR JOURNEY AWAITS',
                'home_about_image' => 'assets/img/about/002.png',
                'home_about_text' => 'Welcome to Go On Vacations, where your ultimate travel journey begins. For decades, we have been dedicated to turning wanderlust into reality by designing seamless, personalized, and inspiring travel experiences tailored precisely to your dreams.',
                'testimonial_badge_text' => 'Making Every Trip Simple, Safe, and Unforgettable',
            ],
            'contact' => [
                'phone' => '+91-9354821965',
                'phone_alt' => '+91-9289985380',
                'email' => 'sales@goonvacations.in',
                'whatsapp' => '919354821965',
                'address' => 'H-120, LG 05 A, DR Business Park, Sector 63, Noida - 201301',
                'google_map' => '',
            ],
            'social' => [
                'facebook' => '',
                'instagram' => '',
                'twitter' => '',
                'linkedin' => '',
                'youtube' => '',
            ],
            'seo' => [
                'home_meta_title' => $home['meta_title'] ?? 'Go On Vacations | Best Travel Agency for Holiday Packages in India',
                'home_meta_description' => $home['meta_description'] ?? '',
                'home_meta_keywords' => $home['meta_keywords'] ?? '',
                'default_og_image' => 'assets/img/logo/logo2.png',
                'google_analytics' => '',
            ],
            'smtp' => [
                'mail_host' => 'smtp.hostinger.com',
                'mail_port' => '587',
                'mail_username' => 'sales@goonvacations.in',
                'mail_password' => '',
                'mail_encryption' => 'tls',
                'mail_from_address' => 'sales@goonvacations.in',
                'mail_from_name' => 'Go On Vacations',
            ],
            'payment' => [
                'razorpay_key' => '',
                'razorpay_secret' => '',
                'currency' => 'INR',
                'gst_percent' => '5',
            ],
        ];

        foreach ($settings as $group => $pairs) {
            foreach ($pairs as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
            }
        }
    }
}
