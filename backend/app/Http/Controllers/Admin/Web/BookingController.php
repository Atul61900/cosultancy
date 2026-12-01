<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingNotesRequest;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * List consultation bookings with status and text filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $bookings = Booking::query()
            ->with('user')
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('preferred_field', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => Booking::statuses(),
            'filters' => ['search' => $search, 'status' => $status],
        ]);
    }

    /**
     * Show one booking with its internal notes.
     */
    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', [
            'booking' => $booking->load('user'),
            'statuses' => Booking::statuses(),
        ]);
    }

    /**
     * Update a booking status.
     */
    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->payload());

        return redirect()->route('admin.bookings.show', $booking)
            ->with('status', 'Booking status updated.');
    }

    /**
     * Update internal notes for a booking.
     */
    public function updateNotes(UpdateBookingNotesRequest $request, Booking $booking): RedirectResponse
    {
        $booking->update($request->payload());

        return redirect()->route('admin.bookings.show', $booking)
            ->with('status', 'Booking notes saved.');
    }

    /**
     * Delete a booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('status', 'Booking deleted.');
    }
}
