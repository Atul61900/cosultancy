<?php

namespace App\Http\Resources;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin Destination
     */
    public function toArray(Request $request): array
    {
        /** @var Destination $destination */
        $destination = $this->resource;

        return [
            'slug' => $destination->slug,
            'name' => $destination->name,
            'code' => $destination->country_code,
            'region' => $destination->region,
            'tagline' => $destination->tagline,
            'summary' => $destination->summary,
            'image' => $destination->image,
            'heroImage' => $destination->hero_image,
            'imageAlt' => $destination->image_alt,
            'fields' => $destination->fields ?? [],
            'intro' => $destination->intro ?? [],
            'why' => $destination->why ?? [],
            'admission' => $destination->admission ?? [],
            'studentLife' => $destination->student_life ?? ['text' => '', 'points' => []],
            'quickFacts' => $destination->quick_facts ?? [],
            'tuitionFees' => $destination->tuition_fees,
            'livingExpenses' => $destination->living_expenses,
            'languageRequirements' => $destination->language_requirements,
            'cities' => $destination->cities ?? [],
            'faqs' => $destination->faqs ?? [],
        ];
    }
}
