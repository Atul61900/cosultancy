<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactEnquiryRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\JsonResponse;

class ContactEnquiriesController extends Controller
{
    /**
     * Store a new contact enquiry.
     */
    public function store(ContactEnquiryRequest $request): JsonResponse
    {
        $enquiry = ContactEnquiry::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->lower()->toString(),
            'phone' => $request->string('phone')->toString(),
            'subject' => $request->string('subject')->toString(),
            'message' => $request->string('message')->toString(),
            'status' => ContactEnquiry::STATUS_NEW,
        ]);

        return response()->json($enquiry, 201);
    }
}
