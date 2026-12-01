<?php

namespace App\Http\Resources;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin Testimonial
     */
    public function toArray(Request $request): array
    {
        /** @var Testimonial $testimonial */
        $testimonial = $this->resource;

        return [
            'id' => (string) $testimonial->getKey(),
            'name' => $testimonial->name,
            'destination' => $testimonial->destination,
            'code' => $testimonial->code,
            'university' => $testimonial->university,
            'quote' => $testimonial->quote,
            'image' => $testimonial->image,
        ];
    }
}
