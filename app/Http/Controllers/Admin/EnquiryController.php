<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Newsletter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = Enquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($x) => $x->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate(['status' => 'required|in:new,contacted,converted,closed']);

        Enquiry::findOrFail($id)->update(['status' => $request->input('status')]);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Enquiry::findOrFail($id)->delete();

        return back()->with('success', 'Enquiry deleted.');
    }

    public function newsletters(Request $request): View
    {
        $subscribers = Newsletter::query()
            ->when($request->filled('q'), fn ($q) => $q->where('email', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.enquiries.newsletters', compact('subscribers'));
    }

    public function destroyNewsletter(int $id): RedirectResponse
    {
        Newsletter::findOrFail($id)->delete();

        return back()->with('success', 'Subscriber removed.');
    }

    /** Export subscriber emails as CSV. */
    public function exportNewsletters(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $rows = Newsletter::orderBy('id')->get(['email', 'created_at']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Subscribed On']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->email, $r->created_at?->format('d M Y')]);
            }
            fclose($out);
        }, 'newsletter-subscribers-'.date('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
