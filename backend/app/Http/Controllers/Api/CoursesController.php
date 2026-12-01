<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CoursesController extends Controller
{
    /**
     * Display a listing of the courses, optionally filtered by subject, level and destination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $courses = Course::query()
            ->where('status', 'active')
            ->when($request->filled('subject'), fn ($query) => $query->where('subject', $request->string('subject')))
            ->when($request->filled('level'), fn ($query) => $query->where('study_level', $request->string('level')))
            ->when($request->filled('destination'), function ($query) use ($request) {
                $query->whereHas('destinations', fn ($q) => $q->where('slug', $request->string('destination')));
            })
            ->orderBy('id')
            ->with('destinations')
            ->get();

        return CourseResource::collection($courses);
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): CourseResource
    {
        abort_unless($course->status === 'active', 404);

        return new CourseResource($course->load('destinations'));
    }
}
