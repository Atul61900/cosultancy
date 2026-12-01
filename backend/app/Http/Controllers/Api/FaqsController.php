<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FaqsController extends Controller
{
    /**
     * Display a listing of the frequently asked questions, optionally filtered by category.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $faqs = Faq::query()
            ->where('status', 'active')
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return FaqResource::collection($faqs);
    }
}
