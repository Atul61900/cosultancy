<?php

namespace App\Http\Resources;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UniversityResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin University
     */
    public function toArray(Request $request): array
    {
        /** @var University $university */
        $university = $this->resource;

        return [
            'slug' => $university->slug,
            'name' => $university->name,
            'destination' => $university->destination?->slug,
            'country' => $university->country,
            'code' => $university->code,
            'city' => $university->city,
            'type' => $university->university_type,
            'levels' => $university->levels ?? [],
            'fields' => $university->fields ?? [],
            'image' => $university->image,
            'imageCaption' => $university->image_caption,
            'overview' => $university->overview,
            'programs' => $university->programs ?? [],
            'tuitionFee' => $university->tuition_fee,
            'admission' => $university->admission ?? [],
            'location' => $university->location,
            'gallery' => $university->gallery ?? [],
        ];
    }
}
