<?php

namespace App\Http\Resources;

use App\Models\TestPrepExam;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestPrepExamResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin TestPrepExam
     */
    public function toArray(Request $request): array
    {
        /** @var TestPrepExam $exam */
        $exam = $this->resource;

        return [
            'slug' => $exam->slug,
            'name' => $exam->name,
            'article' => in_array($exam->article, ['a', 'an'], true) ? $exam->article : 'a',
            'short' => $exam->short ?? '',
            'headline' => $exam->headline ?? '',
            'intro' => $exam->intro ?? [],
            'stats' => $exam->stats ?? [],
            'image' => $exam->image ?? '',
            'sections' => $exam->sections ?? [],
        ];
    }
}
