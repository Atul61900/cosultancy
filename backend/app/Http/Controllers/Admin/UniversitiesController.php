<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUniversityRequest;
use App\Http\Requests\UpdateUniversityRequest;
use App\Models\University;
use Illuminate\Http\JsonResponse;

class UniversitiesController extends Controller
{
    /**
     * Display a listing of all universities, including drafts.
     */
    public function index(): JsonResponse
    {
        return response()->json(University::query()->with('destination')->orderBy('name')->get());
    }

    /**
     * Store a newly created university.
     */
    public function store(StoreUniversityRequest $request): JsonResponse
    {
        $university = University::query()->create($request->payload());

        return response()->json($university->load('destination'), 201);
    }

    /**
     * Display the specified university.
     */
    public function show(University $university): JsonResponse
    {
        return response()->json($university->load('destination'));
    }

    /**
     * Update the specified university.
     */
    public function update(UpdateUniversityRequest $request, University $university): JsonResponse
    {
        $university->update($request->payload());

        return response()->json($university->fresh()->load('destination'));
    }

    /**
     * Remove the specified university.
     */
    public function destroy(University $university): JsonResponse
    {
        $university->delete();

        return response()->json(['message' => 'University deleted.']);
    }
}
