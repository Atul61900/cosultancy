<?php

namespace App\Http\Resources;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * The resource that this resource represents.
     *
     * @mixin Course
     */
    public function toArray(Request $request): array
    {
        /** @var Course $course */
        $course = $this->resource;

        return [
            'slug' => $course->slug,
            'title' => $course->title,
            'subject' => $course->subject,
            'level' => $course->study_level,
            'destinations' => $course->destinations->pluck('slug')->all(),
            'summary' => $course->summary,
            'duration' => $course->duration,
            'careers' => $course->careers ?? [],
            'modules' => $course->modules ?? [],
        ];
    }
}
