<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\FileUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(protected FileUploadService $uploader) {}

    /** Setting schema: group => [key => [label, type]] */
    public static function schema(): array
    {
        return [
            'general' => [
                'site_name' => ['Site Name', 'text'],
                'site_tagline' => ['Tagline', 'text'],
                'logo' => ['Logo', 'image'],
                'footer_logo' => ['Footer Logo', 'image'],
                'favicon' => ['Favicon', 'image'],
                'footer_about' => ['Footer About Text', 'textarea'],
                'copyright' => ['Copyright Text', 'text'],
                'developed_by' => ['Developed By', 'text'],
                'developed_by_url' => ['Developer URL', 'text'],
            ],
            'contact' => [
                'phone' => ['Primary Phone', 'text'],
                'phone_alt' => ['Secondary Phone', 'text'],
                'email' => ['Email', 'text'],
                'whatsapp' => ['WhatsApp Number', 'text'],
                'address' => ['Address', 'textarea'],
                'google_map' => ['Google Map Embed URL', 'textarea'],
            ],
            'social' => [
                'facebook' => ['Facebook', 'text'],
                'instagram' => ['Instagram', 'text'],
                'twitter' => ['X / Twitter', 'text'],
                'linkedin' => ['LinkedIn', 'text'],
                'youtube' => ['YouTube', 'text'],
            ],
            'seo' => [
                'home_meta_title' => ['Home Meta Title', 'text'],
                'home_meta_description' => ['Home Meta Description', 'textarea'],
                'home_meta_keywords' => ['Home Meta Keywords', 'textarea'],
                'default_og_image' => ['Default OG Image', 'image'],
                'google_analytics' => ['Google Analytics / GTM Code', 'textarea'],
            ],
            'smtp' => [
                'mail_host' => ['SMTP Host', 'text'],
                'mail_port' => ['SMTP Port', 'text'],
                'mail_username' => ['SMTP Username', 'text'],
                'mail_password' => ['SMTP Password', 'text'],
                'mail_encryption' => ['Encryption (tls/ssl)', 'text'],
                'mail_from_address' => ['From Address', 'text'],
                'mail_from_name' => ['From Name', 'text'],
            ],
            'payment' => [
                'razorpay_key' => ['Razorpay Key ID', 'text'],
                'razorpay_secret' => ['Razorpay Key Secret', 'text'],
                'currency' => ['Currency Code', 'text'],
                'gst_percent' => ['GST %', 'text'],
            ],
        ];
    }

    public function index(Request $request): View
    {
        $group = $request->get('group', 'general');
        abort_unless(array_key_exists($group, static::schema()), 404);

        return view('admin.settings.index', [
            'schema' => static::schema(),
            'group' => $group,
            'values' => Setting::all_cached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $group = $request->input('group', 'general');
        $fields = static::schema()[$group] ?? abort(404);

        foreach ($fields as $key => [$label, $type]) {
            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    $path = $this->uploader->upload($request->file($key), 'settings', Setting::get($key));
                    Setting::put($key, $path, $group);
                }

                continue;
            }

            Setting::put($key, $request->input($key), $group);
        }

        return back()->with('success', ucfirst($group).' settings saved.');
    }
}
