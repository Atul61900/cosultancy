<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Admin\DashboardController as ApiDashboardController;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactEnquiry;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the administrator dashboard.
     */
    public function index(): View
    {
        $stats = app(ApiDashboardController::class)->index()->getData(true);

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentBookings' => Booking::query()->latest()->limit(5)->get(),
            'recentEnquiries' => ContactEnquiry::query()->latest()->limit(5)->get(),
        ]);
    }
}
