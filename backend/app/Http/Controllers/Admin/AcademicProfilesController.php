<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FiltersAcademicProfiles;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAcademicProfileNotesRequest;
use App\Http\Requests\UpdateAcademicProfileStatusRequest;
use App\Models\AcademicProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Administrator access to every student's academic requirements profile.
 * Protected by auth:sanctum + admin middleware in routes/api.php.
 */
class AcademicProfilesController extends Controller
{
    use FiltersAcademicProfiles;

    public function index(Request $request): JsonResponse
    {
        $filters = $this->academicProfileFilters($request);

        $profiles = $this->academicProfileQuery($filters)
            ->latest('updated_at')
            ->get()
            ->map(fn (AcademicProfile $profile): array => [
                'profile' => $profile,
                'completion' => $profile->completionReport(),
            ])
            ->values();

        return response()->json($profiles);
    }

    public function show(AcademicProfile $academicProfile): JsonResponse
    {
        $academicProfile->load(['user:id,name,email,phone,role,created_at', 'reviewer:id,name']);

        return response()->json([
            'profile' => $academicProfile,
            'completion' => $academicProfile->completionReport(),
        ]);
    }

    public function updateStatus(UpdateAcademicProfileStatusRequest $request, AcademicProfile $academicProfile): JsonResponse
    {
        $academicProfile->update([
            'status' => $request->payload()['status'],
            'reviewed_by' => $request->user('sanctum')?->id,
            'reviewed_at' => now(),
        ]);

        return response()->json($academicProfile->fresh());
    }

    public function updateNotes(UpdateAcademicProfileNotesRequest $request, AcademicProfile $academicProfile): JsonResponse
    {
        $academicProfile->update([
            'internal_notes' => $request->payload()['internal_notes'],
        ]);

        return response()->json($academicProfile->fresh());
    }
}
