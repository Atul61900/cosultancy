<?php

namespace App\Http\Requests;

use App\Models\AcademicProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

/**
 * Student-facing academic profile update.
 *
 * Every field is optional so students can save an incomplete profile and
 * continue later. Scores for the selected English test become required only
 * once the student marks the test as completed.
 */
class UpdateAcademicProfileRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $status = $this->input('english_test_status');
        $test = $this->input('english_test');
        $completed = $status === AcademicProfile::ENGLISH_TEST_COMPLETED;
        $lastGraduationYear = (int) date('Y') + 6;

        return [
            'education_level' => ['nullable', 'string', Rule::in(AcademicProfile::EDUCATION_LEVELS)],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'course_major' => ['nullable', 'string', 'max:255'],
            'see_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'plus_two_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'bachelor_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'masters_gpa' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'graduation_year' => ['nullable', 'integer', 'min:1980', 'max:'.$lastGraduationYear],
            'academic_backlogs' => ['nullable', 'integer', 'min:0', 'max:50'],
            'study_gap_years' => ['nullable', 'integer', 'min:0', 'max:30'],
            'english_test_status' => ['nullable', 'string', Rule::in(array_keys(AcademicProfile::englishTestStatuses()))],
            'english_test' => [
                'nullable',
                'string',
                Rule::in(array_keys(AcademicProfile::englishTests())),
                Rule::requiredIf($completed),
            ],
            'english_test_date' => ['nullable', 'date'],
            'ielts_overall' => ['nullable', 'numeric', 'min:0', 'max:9', Rule::requiredIf($completed && $test === 'ielts')],
            'ielts_listening' => ['nullable', 'numeric', 'min:0', 'max:9'],
            'ielts_reading' => ['nullable', 'numeric', 'min:0', 'max:9'],
            'ielts_writing' => ['nullable', 'numeric', 'min:0', 'max:9'],
            'ielts_speaking' => ['nullable', 'numeric', 'min:0', 'max:9'],
            'pte_score' => ['nullable', 'integer', 'min:10', 'max:90', Rule::requiredIf($completed && $test === 'pte')],
            'toefl_score' => ['nullable', 'integer', 'min:0', 'max:120', Rule::requiredIf($completed && $test === 'toefl')],
            'duolingo_score' => ['nullable', 'integer', 'min:10', 'max:160', Rule::requiredIf($completed && $test === 'duolingo')],
            'preferred_country' => ['nullable', 'string', 'max:100'],
            'preferred_university' => ['nullable', 'string', 'max:150'],
            'preferred_course' => ['nullable', 'string', 'max:150'],
            'desired_degree_level' => ['nullable', 'string', Rule::in(AcademicProfile::DEGREE_LEVELS)],
            'preferred_intake' => ['nullable', 'string', 'max:50'],
            'preferred_city' => ['nullable', 'string', 'max:100'],
            'tuition_budget' => ['nullable', 'string', 'max:100'],
        ];
    }
}
