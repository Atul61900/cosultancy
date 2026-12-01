<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\AcademicProfile;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingsController extends Controller
{
    /**
     * Report whether the signed-in student may book a consultation yet.
     *
     * Booking opens only after the student submits their academic requirement
     * form with all required details, so counsellors always have the
     * information they need before the first session.
     */
    public function eligibility(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $profile = AcademicProfile::query()->forUser($user->id)->first();

        if (! $profile instanceof AcademicProfile) {
            return response()->json([
                'can_book' => false,
                'reason' => 'profile_missing',
                'message' => 'Tell us about your academic background, English test and study preferences. Booking unlocks as soon as your requirement form is submitted.',
                'missing' => [],
            ]);
        }

        $missing = $profile->missingRequiredFields();

        if ($missing !== []) {
            return response()->json([
                'can_book' => false,
                'reason' => 'profile_incomplete',
                'message' => 'Your academic requirement form still needs a few required details before you can book a consultation.',
                'missing' => $missing,
            ]);
        }

        return response()->json([
            'can_book' => true,
            'reason' => null,
            'message' => null,
            'missing' => [],
        ]);
    }

    /**
     * List the authenticated student's consultation bookings.
     */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $bookings = Booking::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($bookings);
    }

    /**
     * Report which consultation slots are still available for a date so the
     * booking form can offer real, bookable times instead of a fixed list.
     */
    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $date = Carbon::parse($validated['date'])->toDateString();

        $booked = Booking::query()
            ->where('preferred_date', $date)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->pluck('preferred_time')
            ->all();

        $slots = collect(config('booking.slots'))
            ->map(fn (string $time): array => [
                'time' => $time,
                'available' => ! in_array($time, $booked, true),
            ])
            ->values()
            ->all();

        return response()->json([
            'date' => $date,
            'slots' => $slots,
        ]);
    }

    /**
     * Store a new consultation booking for the authenticated student.
     *
     * Login and a completed academic requirement form are both required; the
     * gate lives in StoreBookingRequest so the API can never be bypassed.
     */
    public function store(StoreBookingRequest $request): JsonResponse
    {
        $user = $request->user('sanctum');

        $data = $request->payload();
        $data['email'] = $request->string('email')->lower()->toString();

        $booking = Booking::query()->create(array_merge($data, [
            'user_id' => $user?->id,
            'status' => Booking::STATUS_PENDING,
        ]));

        return response()->json($booking, 201);
    }
}
