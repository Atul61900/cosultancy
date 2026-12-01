<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $applications = Application::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($applications);
    }

    public function store(StoreApplicationRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $application = Application::query()->create(array_merge($request->payload(), [
            'user_id' => $user->id,
            'status' => Application::STATUS_SUBMITTED,
        ]));

        return response()->json($application, 201);
    }

    public function destroy(Request $request, Application $application): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        if ($application->user_id !== $user->id) {
            abort(403);
        }

        $application->delete();

        return response()->json(null, 204);
    }
}
