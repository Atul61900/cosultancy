<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEnquiryStatusRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnquiriesController extends Controller
{
    /**
     * Display a listing of the contact enquiries with optional status filter.
     */
    public function index(Request $request): JsonResponse
    {
        $enquiries = ContactEnquiry::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->get();

        return response()->json($enquiries);
    }

    /**
     * Display the specified contact enquiry.
     */
    public function show(ContactEnquiry $enquiry): JsonResponse
    {
        return response()->json($enquiry);
    }

    /**
     * Update the contact enquiry status.
     */
    public function updateStatus(UpdateEnquiryStatusRequest $request, ContactEnquiry $enquiry): JsonResponse
    {
        $enquiry->update($request->payload());

        return response()->json($enquiry);
    }

    /**
     * Delete the contact enquiry.
     */
    public function destroy(ContactEnquiry $enquiry): JsonResponse
    {
        $enquiry->delete();

        return response()->json(['message' => 'Enquiry deleted.']);
    }
}
