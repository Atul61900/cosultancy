<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Admin\Concerns\FiltersAcademicProfiles;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAcademicProfileNotesRequest;
use App\Http\Requests\UpdateAcademicProfileStatusRequest;
use App\Models\AcademicProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Server-rendered administration screens for student academic profiles.
 * Protected by the admin.web middleware in routes/web.php.
 */
class AcademicProfileController extends Controller
{
    use FiltersAcademicProfiles;

    public function index(Request $request): View
    {
        $filters = $this->academicProfileFilters($request);

        return view('admin.academic-profiles.index', [
            'profiles' => $this->academicProfileQuery($filters)->latest('updated_at')->get(),
            'filters' => $filters,
            'countries' => $this->academicProfileCountries(),
            'educationLevels' => AcademicProfile::EDUCATION_LEVELS,
            'englishTestStatuses' => AcademicProfile::englishTestStatuses(),
            'statuses' => AcademicProfile::statusLabels(),
        ]);
    }

    public function show(AcademicProfile $academicProfile): View
    {
        $academicProfile->load(['user', 'reviewer:id,name']);

        return view('admin.academic-profiles.show', [
            'profile' => $academicProfile,
            'completion' => $academicProfile->completionReport(),
            'statuses' => AcademicProfile::statusLabels(),
            'englishTests' => AcademicProfile::englishTests(),
            'englishTestStatuses' => AcademicProfile::englishTestStatuses(),
            'gpaFields' => $academicProfile->relevantGpaFields(),
            'requiredGpaField' => $academicProfile->requiredGpaField(),
        ]);
    }

    public function updateStatus(UpdateAcademicProfileStatusRequest $request, AcademicProfile $academicProfile): RedirectResponse
    {
        $academicProfile->update([
            'status' => $request->payload()['status'],
            'reviewed_by' => $request->user('web')?->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.academic-profiles.show', $academicProfile)
            ->with('status', 'Profile review status updated.');
    }

    public function updateNotes(UpdateAcademicProfileNotesRequest $request, AcademicProfile $academicProfile): RedirectResponse
    {
        $academicProfile->update([
            'internal_notes' => $request->payload()['internal_notes'],
        ]);

        return redirect()
            ->route('admin.academic-profiles.show', $academicProfile)
            ->with('status', 'Internal notes saved.');
    }
}
