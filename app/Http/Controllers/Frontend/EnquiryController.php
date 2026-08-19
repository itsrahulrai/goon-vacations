<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnquiryRequest;
use App\Http\Requests\NewsletterRequest;
use App\Models\Enquiry;
use App\Models\Newsletter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function contact(): View
    {
        return view('frontend.contact', [
            'seo' => seo(null, [
                'title' => 'Contact Us | '.setting('site_name', 'Go On Vacations'),
                'description' => setting('site_description'),
            ]),
        ]);
    }

    public function store(EnquiryRequest $request): RedirectResponse
    {
        $enquiry = Enquiry::create($request->validated() + [
            'source' => $request->input('source', 'contact'),
            'page_url' => url()->previous(),
        ]);

        $this->notifyAdmin($enquiry);

        return back()->with('success', 'Thank you! Our travel expert will contact you shortly.');
    }

    public function newsletter(NewsletterRequest $request): RedirectResponse
    {
        Newsletter::firstOrCreate(['email' => $request->validated('email')], ['status' => true]);

        return back()->with('success', 'You are subscribed to our newsletter.');
    }

    protected function notifyAdmin(Enquiry $enquiry): void
    {
        $to = setting('email', config('mail.from.address'));

        if (blank($to)) {
            return;
        }

        rescue(fn () => Mail::send('emails.enquiry', ['enquiry' => $enquiry], function ($m) use ($to, $enquiry) {
            $m->to($to)->subject('New Enquiry - '.$enquiry->name);
        }), report: false);
    }
}
