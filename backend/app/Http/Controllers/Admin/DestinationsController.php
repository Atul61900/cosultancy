<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinationRequest;
use App\Http\Requests\UpdateDestinationRequest;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;

class DestinationsController extends Controller
{
    /**
     * Display a listing of all destinations, including drafts.
     */
    public function index(): JsonResponse
    {
        return response()->json(Destination::query()->orderBy('name')->get());
    }

    /**
     * Store a newly created destination.
     */
    public function store(StoreDestinationRequest $request): JsonResponse
    {
        $destination = Destination::query()->create($request->payload());

        return response()->json($destination, 201);
    }

    /**
     * Display the specified destination.
     */
    public function show(Destination $destination): JsonResponse
    {
        return response()->json($destination);
    }

    /**
     * Update the specified destination.
     */
    public function update(UpdateDestinationRequest $request, Destination $destination): JsonResponse
    {
        $destination->update($request->payload());

        return response()->json($destination->fresh());
    }

    /**
     * Remove the specified destination.
     */
    public function destroy(Destination $destination): JsonResponse
    {
        $destination->courses()->detach();
        $destination->delete();

        return response()->json(['message' => 'Destination deleted.']);
    }
}
