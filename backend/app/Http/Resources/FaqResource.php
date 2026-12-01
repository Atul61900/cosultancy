<?php

namespace App\Http\Resources;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin Faq
     */
    public function toArray(Request $request): array
    {
        /** @var Faq $faq */
        $faq = $this->resource;

        return [
            'q' => $faq->question,
            'a' => $faq->answer,
            'category' => $faq->category,
        ];
    }
}
