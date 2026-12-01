<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEnquiryStatusRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    /**
     * All statuses a contact enquiry may have.
     *
     * @return list<string>
     */
    private const STATUSES = ['new', 'read', 'replied', 'closed'];

    /**
     * List contact enquiries with optional status and text filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $enquiries = ContactEnquiry::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'statuses' => self::STATUSES,
            'filters' => ['search' => $search, 'status' => $status],
        ]);
    }

    /**
     * Show one contact enquiry.
     */
    public function show(ContactEnquiry $enquiry): View
    {
        return view('admin.enquiries.show', [
            'enquiry' => $enquiry,
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Update a contact enquiry status.
     */
    public function updateStatus(UpdateEnquiryStatusRequest $request, ContactEnquiry $enquiry): RedirectResponse
    {
        $enquiry->update($request->payload());

        return redirect()->route('admin.enquiries.show', $enquiry)
            ->with('status', 'Enquiry status updated.');
    }

    /**
     * Delete a contact enquiry.
     */
    public function destroy(ContactEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')
            ->with('status', 'Enquiry deleted.');
    }
}
