<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin Service
     */
    public function toArray(Request $request): array
    {
        /** @var Service $service */
        $service = $this->resource;

        return [
            'slug' => $service->slug,
            'title' => $service->title,
            'short' => $service->short_description,
            'image' => $service->image,
            'intro' => $service->intro,
            'benefits' => $service->benefits ?? [],
            'steps' => $service->steps ?? [],
        ];
    }
}
