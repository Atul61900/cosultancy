<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTestimonialRequest;
use App\Http\Requests\UpdateTestimonialRequest;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class TestimonialsController extends Controller
{
    /**
     * Display a listing of all testimonials, including drafts.
     */
    public function index(): JsonResponse
    {
        return response()->json(Testimonial::query()->orderBy('sort_order')->get());
    }

    /**
     * Store a newly created testimonial.
     */
    public function store(StoreTestimonialRequest $request): JsonResponse
    {
        $testimonial = Testimonial::query()->create($request->payload());

        return response()->json($testimonial, 201);
    }

    /**
     * Display the specified testimonial.
     */
    public function show(Testimonial $testimonial): JsonResponse
    {
        return response()->json($testimonial);
    }

    /**
     * Update the specified testimonial.
     */
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $testimonial->update($request->payload());

        return response()->json($testimonial->fresh());
    }

    /**
     * Remove the specified testimonial.
     */
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted.']);
    }
}
