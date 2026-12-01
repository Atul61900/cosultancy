<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingNotesRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingsController extends Controller
{
    /**
     * Display a listing of the consultation bookings with optional status/search filters.
     */
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::query()
            ->with('user')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('preferred_field', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return response()->json($bookings);
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking): JsonResponse
    {
        return response()->json($booking->load('user'));
    }

    /**
     * Update the booking status.
     */
    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): JsonResponse
    {
        $booking->update($request->payload());

        return response()->json($booking->fresh()->load('user'));
    }

    /**
     * Update internal booking notes.
     */
    public function updateNotes(UpdateBookingNotesRequest $request, Booking $booking): JsonResponse
    {
        $booking->update($request->payload());

        return response()->json($booking->fresh()->load('user'));
    }

    /**
     * Delete the booking.
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json(['message' => 'Booking deleted.']);
    }
}
