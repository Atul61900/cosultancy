<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAcademicProfileRequest;
use App\Models\AcademicProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Academic requirements profile of the authenticated student.
 *
 * Every lookup is scoped to the signed-in user, so a student can never read or
 * change another student's profile. Internal admin notes are excluded from the
 * returned payload.
 */
class AcademicProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $profile = AcademicProfile::query()->forUser($user->id)->first();

        return $this->respond($profile);
    }

    /**
     * Create or update the authenticated student's profile. A profile may be
     * saved while incomplete; the completion report tells the student what is
     * still missing.
     */
    public function update(UpdateAcademicProfileRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user('sanctum');

        $profile = AcademicProfile::query()->forUser($user->id)->first();

        $data = AcademicProfile::normalizeEnglishScores($request->payload(), $profile);

        if (! $profile instanceof AcademicProfile) {
            $profile = new AcademicProfile(['user_id' => $user->id]);
            $profile->status = AcademicProfile::STATUS_PENDING_REVIEW;
        }

        $profile->fill($data);
        $profile->save();

        return $this->respond($profile->fresh());
    }

    private function respond(?AcademicProfile $profile): JsonResponse
    {
        return response()->json([
            'profile' => $profile?->toStudentPayload(),
            'completion' => ($profile ?? new AcademicProfile)->completionReport(),
            'options' => AcademicProfile::options(),
        ]);
    }
}
