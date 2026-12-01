<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UniversityResource;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UniversitiesController extends Controller
{
    /**
     * Display a listing of the universities, optionally filtered by destination slug.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $universities = University::query()
            ->where('status', 'active')
            ->when($request->filled('destination'), function ($query) use ($request) {
                $query->whereHas('destination', fn ($q) => $q->where('slug', $request->string('destination')));
            })
            ->orderBy('id')
            ->get();

        return UniversityResource::collection($universities);
    }

    /**
     * Display the specified university.
     */
    public function show(University $university): UniversityResource
    {
        abort_unless($university->status === 'active', 404);

        return new UniversityResource($university);
    }
}
