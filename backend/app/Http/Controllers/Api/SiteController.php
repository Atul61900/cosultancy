<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

class SiteController extends Controller
{
    public function index(): JsonResponse
    {
        $site = SiteSetting::current();

        return response()->json([
            'name' => $site->name,
            'shortName' => $site->short_name,
            'tagline' => $site->tagline,
            'description' => $site->description,
            'email' => $site->email,
            'phone' => $site->phone,
            'mobile' => $site->mobile,
            'website' => $site->website,
            'address' => $site->address,
            'addressNote' => $site->address_note,
            'openingStatus' => $site->opening_status,
            'ratingLabel' => $site->rating_label,
            'hours' => $site->hours ?? [],
            'social' => $site->social ?? [],
        ]);
    }
}
