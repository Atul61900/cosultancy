<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DestinationResource;
use App\Models\Course;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DestinationsController extends Controller
{
    /**
     * Display a listing of the destinations.
     */
    public function index(): AnonymousResourceCollection
    {
        $destinations = Destination::query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        return DestinationResource::collection($destinations);
    }

    /**
     * Display the specified destination.
     */
    public function show(Destination $destination): DestinationResource
    {
        abort_unless($destination->status === 'active', 404);

        return new DestinationResource($destination);
    }

    /**
     * Return the filter options used by the public catalogue filters.
     */
    public function meta(): JsonResponse
    {
        return response()->json([
            'subjects' => Course::query()->where('status', 'active')->distinct('subject')->pluck('subject')->values(),
            'levels' => Course::query()->where('status', 'active')->distinct('study_level')->pluck('study_level')->values(),
            'regions' => Destination::query()->where('status', 'active')->distinct('region')->pluck('region')->values(),
            'countries' => Destination::query()->where('status', 'active')->distinct('country_code')->pluck('country_code')->values(),
        ]);
    }
}
