<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $applications = Application::query()
            ->with('user:id,name,email')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->get();

        return response()->json($applications);
    }

    public function show(Application $application): JsonResponse
    {
        return response()->json($application->load('user:id,name,email'));
    }

    public function updateStatus(UpdateApplicationStatusRequest $request, Application $application): JsonResponse
    {
        $application->update($request->payload());

        return response()->json($application);
    }

    public function destroy(Application $application): JsonResponse
    {
        $application->delete();

        return response()->json(['message' => 'Application deleted.']);
    }
}
