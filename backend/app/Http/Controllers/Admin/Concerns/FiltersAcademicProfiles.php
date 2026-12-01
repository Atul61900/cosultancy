<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\AcademicProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Shared filtering for the administrator academic-profile screens (Blade and
 * JSON API) so both areas always show the same results.
 */
trait FiltersAcademicProfiles
{
    /**
     * @return array<string, string>
     */
    protected function academicProfileFilters(Request $request): array
    {
        return [
            'search' => trim((string) $request->input('search', '')),
            'preferred_country' => trim((string) $request->input('preferred_country', '')),
            'education_level' => trim((string) $request->input('education_level', '')),
            'english_test_status' => trim((string) $request->input('english_test_status', '')),
            'status' => trim((string) $request->input('status', '')),
            'gpa_min' => trim((string) $request->input('gpa_min', '')),
        ];
    }

    /**
     * @param  array<string, string>  $filters
     * @return Builder<AcademicProfile>
     */
    protected function academicProfileQuery(array $filters): Builder
    {
        return AcademicProfile::query()
            ->with('user:id,name,email,phone,role,created_at')
            ->when($filters['search'] !== '', function (Builder $query) use ($filters): void {
                $search = $filters['search'];
                $query->whereHas('user', function (Builder $user) use ($search): void {
                    $user->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['preferred_country'] !== '', fn (Builder $query) => $query->where('preferred_country', $filters['preferred_country']))
            ->when($filters['education_level'] !== '', fn (Builder $query) => $query->where('education_level', $filters['education_level']))
            ->when($filters['english_test_status'] !== '', fn (Builder $query) => $query->where('english_test_status', $filters['english_test_status']))
            ->when($filters['status'] !== '', fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(is_numeric($filters['gpa_min']), function (Builder $query) use ($filters): void {
                $minimum = (float) $filters['gpa_min'];

                // Match the minimum against any qualification GPA so beginner
                // and postgraduate applicants can both be found.
                $query->where(function (Builder $nested) use ($minimum): void {
                    $nested->where('bachelor_gpa', '>=', $minimum)
                        ->orWhere('masters_gpa', '>=', $minimum)
                        ->orWhere('plus_two_gpa', '>=', $minimum)
                        ->orWhere('see_gpa', '>=', $minimum);
                });
            });
    }

    /**
     * Countries already used by students, so the filter only offers real values.
     *
     * @return list<string>
     */
    protected function academicProfileCountries(): array
    {
        return AcademicProfile::query()
            ->whereNotNull('preferred_country')
            ->where('preferred_country', '!=', '')
            ->distinct()
            ->orderBy('preferred_country')
            ->pluck('preferred_country')
            ->all();
    }
}
