<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TestimonialResource;
use App\Models\Testimonial;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TestimonialsController extends Controller
{
    /**
     * Display the featured testimonials.
     */
    public function index(): AnonymousResourceCollection
    {
        $testimonials = Testimonial::query()
            ->where('status', 'active')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return TestimonialResource::collection($testimonials);
    }
}
