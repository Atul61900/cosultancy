<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFaqRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;

class FaqsController extends Controller
{
    /**
     * Display a listing of all FAQs, including drafts.
     */
    public function index(): JsonResponse
    {
        return response()->json(Faq::query()->orderBy('sort_order')->get());
    }

    /**
     * Store a newly created FAQ.
     */
    public function store(StoreFaqRequest $request): JsonResponse
    {
        $faq = Faq::query()->create($request->payload());

        return response()->json($faq, 201);
    }

    /**
     * Display the specified FAQ.
     */
    public function show(Faq $faq): JsonResponse
    {
        return response()->json($faq);
    }

    /**
     * Update the specified FAQ.
     */
    public function update(UpdateFaqRequest $request, Faq $faq): JsonResponse
    {
        $faq->update($request->payload());

        return response()->json($faq->fresh());
    }

    /**
     * Remove the specified FAQ.
     */
    public function destroy(Faq $faq): JsonResponse
    {
        $faq->delete();

        return response()->json(['message' => 'FAQ deleted.']);
    }
}
