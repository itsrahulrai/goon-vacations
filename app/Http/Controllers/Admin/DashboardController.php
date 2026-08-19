<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Cruise;
use App\Models\Enquiry;
use App\Models\Newsletter;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $monthly = Booking::query()
            ->selectRaw('DATE_FORMAT(created_at, "%b %Y") as label, MONTH(created_at) as m, YEAR(created_at) as y, COUNT(*) as total, SUM(total_amount) as revenue')
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('label', 'm', 'y')
            ->orderBy('y')->orderBy('m')
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'packages' => Package::count(),
                'cruises' => Cruise::count(),
                'customers' => User::count(),
                'bookings' => Booking::count(),
                'pending' => Booking::status('pending')->count(),
                'confirmed' => Booking::status('confirmed')->count(),
                'enquiries' => Enquiry::where('status', 'new')->count(),
                'subscribers' => Newsletter::count(),
                'revenue' => Payment::where('status', 'captured')->sum('amount'),
            ],
            'recentBookings' => Booking::with('bookable')->latest()->limit(8)->get(),
            'recentEnquiries' => Enquiry::latest()->limit(8)->get(),
            'topPackages' => Package::withCount('bookings')->orderByDesc('bookings_count')->limit(5)->get(),
            'monthly' => $monthly,
        ]);
    }
}
