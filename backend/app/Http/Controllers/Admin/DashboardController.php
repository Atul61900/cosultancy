<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactEnquiry;
use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Return the key dashboard statistics.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'users' => User::query()->count(),
            'bookings' => [
                'total' => Booking::query()->count(),
                'pending' => Booking::query()->where('status', Booking::STATUS_PENDING)->count(),
                'confirmed' => Booking::query()->where('status', Booking::STATUS_CONFIRMED)->count(),
                'completed' => Booking::query()->where('status', Booking::STATUS_COMPLETED)->count(),
                'cancelled' => Booking::query()->where('status', Booking::STATUS_CANCELLED)->count(),
            ],
            'enquiries' => [
                'total' => ContactEnquiry::query()->count(),
                'new' => ContactEnquiry::query()->where('status', ContactEnquiry::STATUS_NEW)->count(),
            ],
            'content' => [
                'destinations' => Destination::query()->count(),
                'universities' => University::query()->count(),
                'courses' => Course::query()->count(),
                'services' => Service::query()->count(),
                'testimonials' => Testimonial::query()->count(),
                'faqs' => Faq::query()->count(),
            ],
        ]);
    }
}
