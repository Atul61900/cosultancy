<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminInputProcessor;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CoursesController extends Controller
{
    /**
     * Display a listing of all courses, including drafts.
     */
    public function index(): JsonResponse
    {
        return response()->json(Course::query()->with('destinations')->orderBy('title')->get());
    }

    /**
     * Store a newly created course.
     */
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $data = $request->payload();
        $destinationIds = AdminInputProcessor::orderedDestinationIds($data['destinations'] ?? []);
        unset($data['destinations']);

        $course = Course::query()->create($data);
        $course->destinations()->sync($destinationIds);

        return response()->json($course->load('destinations'), 201);
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): JsonResponse
    {
        return response()->json($course->load('destinations'));
    }

    /**
     * Update the specified course.
     */
    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $data = $request->payload();
        $destinationIds = AdminInputProcessor::orderedDestinationIds($data['destinations'] ?? []);
        unset($data['destinations']);

        $course->update($data);
        $course->destinations()->sync($destinationIds);

        return response()->json($course->fresh()->load('destinations'));
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->destinations()->detach();
        $course->delete();

        return response()->json(['message' => 'Course deleted.']);
    }
}
