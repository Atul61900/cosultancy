<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServicesController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index(): AnonymousResourceCollection
    {
        $services = Service::query()
            ->where('status', 'active')
            ->orderBy('id')
            ->get();

        return ServiceResource::collection($services);
    }
}
