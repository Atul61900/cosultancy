<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Academic requirements and study profile captured from a student.
 *
 * Profiles are owned by exactly one user (student) and are reviewed by the
 * administration team. Internal notes and reviewer details are never exposed
 * through the student-facing payload.
 */
#[Fillable([
    'user_id',
    'education_level',
    'institution_name',
    'course_major',
    'see_gpa',
    'plus_two_gpa',
    'bachelor_gpa',
    'masters_gpa',
    'graduation_year',
    'academic_backlogs',
    'study_gap_years',
    'english_test_status',
    'english_test',
    'english_test_date',
    'ielts_overall',
    'ielts_listening',
    'ielts_reading',
    'ielts_writing',
    'ielts_speaking',
    'pte_score',
    'toefl_score',
    'duolingo_score',
    'preferred_country',
    'preferred_university',
    'preferred_course',
    'desired_degree_level',
    'preferred_intake',
    'preferred_city',
    'tuition_budget',
    'status',
    'internal_notes',
    'reviewed_by',
    'reviewed_at',
])]
class AcademicProfile extends Model
{
    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_UNDER_REVIEW = 'under_review';

    public const STATUS_REVIEWED = 'reviewed';

    public const ENGLISH_TEST_COMPLETED = 'completed';

    public const ENGLISH_TEST_PLANNING = 'planning';

    public const ENGLISH_TEST_NOT_TAKEN = 'not_taken';

    /**
     * Education levels ordered from the lowest to the highest qualification.
     *
     * @var list<string>
     */
    public const EDUCATION_LEVELS = ['SEE', '+2 / Intermediate', "Bachelor's", "Master's"];

    /**
     * @var list<string>
     */
    public const DEGREE_LEVELS = ['Foundation', 'Diploma', "Bachelor's", "Master's", 'PhD'];

    /**
     * GPA columns in qualification order.
     *
     * @var array<string, string>
     */
    public const GPA_FIELDS = [
        'see_gpa' => 'SEE GPA',
        'plus_two_gpa' => '+2 GPA',
        'bachelor_gpa' => "Bachelor's GPA",
        'masters_gpa' => "Master's GPA",
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'see_gpa' => 'float',
            'plus_two_gpa' => 'float',
            'bachelor_gpa' => 'float',
            'masters_gpa' => 'float',
            'graduation_year' => 'integer',
            'academic_backlogs' => 'integer',
            'study_gap_years' => 'integer',
            'ielts_overall' => 'float',
            'ielts_listening' => 'float',
            'ielts_reading' => 'float',
            'ielts_writing' => 'float',
            'ielts_speaking' => 'float',
            'pte_score' => 'integer',
            'toefl_score' => 'integer',
            'duolingo_score' => 'integer',
            'english_test_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * @return list<string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING_REVIEW,
            self::STATUS_UNDER_REVIEW,
            self::STATUS_REVIEWED,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING_REVIEW => 'Pending review',
            self::STATUS_UNDER_REVIEW => 'Under review',
            self::STATUS_REVIEWED => 'Reviewed',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function englishTests(): array
    {
        return [
            'ielts' => 'IELTS',
            'pte' => 'PTE Academic',
            'toefl' => 'TOEFL iBT',
            'duolingo' => 'Duolingo English Test',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function englishTestStatuses(): array
    {
        return [
            self::ENGLISH_TEST_COMPLETED => 'Completed',
            self::ENGLISH_TEST_PLANNING => 'Planning to take',
            self::ENGLISH_TEST_NOT_TAKEN => 'Not taken',
        ];
    }

    /**
     * Select options shared with the student and administration interfaces.
     *
     * @return array<string, mixed>
     */
    public static function options(): array
    {
        return [
            'education_levels' => self::EDUCATION_LEVELS,
            'degree_levels' => self::DEGREE_LEVELS,
            'english_tests' => self::englishTests(),
            'english_test_statuses' => self::englishTestStatuses(),
            'review_statuses' => self::statusLabels(),
        ];
    }

    /**
     * GPA inputs that are relevant to the student's highest qualification.
     *
     * @return array<string, string>
     */
    public function relevantGpaFields(): array
    {
        $count = match ($this->education_level) {
            'SEE' => 1,
            '+2 / Intermediate' => 2,
            "Bachelor's" => 3,
            "Master's" => 4,
            default => 0,
        };

        return array_slice(self::GPA_FIELDS, 0, $count, true);
    }

    /**
     * The GPA for the highest completed qualification.
     */
    public function requiredGpaField(): ?string
    {
        $fields = $this->relevantGpaFields();

        return $fields === [] ? null : array_key_last($fields);
    }

    /**
     * @return list<string>
     */
    public static function allScoreFields(): array
    {
        return [
            'ielts_overall',
            'ielts_listening',
            'ielts_reading',
            'ielts_writing',
            'ielts_speaking',
            'pte_score',
            'toefl_score',
            'duolingo_score',
        ];
    }

    /**
     * @return list<string>
     */
    public static function scoreFieldsForTest(?string $test): array
    {
        return match ($test) {
            'ielts' => ['ielts_overall', 'ielts_listening', 'ielts_reading', 'ielts_writing', 'ielts_speaking'],
            'pte' => ['pte_score'],
            'toefl' => ['toefl_score'],
            'duolingo' => ['duolingo_score'],
            default => [],
        };
    }

    public static function primaryScoreField(?string $test): ?string
    {
        return match ($test) {
            'ielts' => 'ielts_overall',
            'pte' => 'pte_score',
            'toefl' => 'toefl_score',
            'duolingo' => 'duolingo_score',
            default => null,
        };
    }

    public static function primaryScoreLabel(?string $test): ?string
    {
        return match ($test) {
            'ielts' => 'IELTS overall band',
            'pte' => 'PTE score',
            'toefl' => 'TOEFL score',
            'duolingo' => 'Duolingo score',
            default => null,
        };
    }

    /**
     * Clear scores that no longer belong to the selected English test so admins
     * never review stale results. Only applied when the request touched the test
     * or its status, which keeps partial saves safe.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeEnglishScores(array $data, ?self $existing = null): array
    {
        $statusProvided = array_key_exists('english_test_status', $data);
        $testProvided = array_key_exists('english_test', $data);

        if (! $statusProvided && ! $testProvided) {
            return $data;
        }

        $status = $data['english_test_status'] ?? $existing?->english_test_status;
        $test = $data['english_test'] ?? $existing?->english_test;

        if ($status !== self::ENGLISH_TEST_COMPLETED) {
            foreach (self::allScoreFields() as $field) {
                $data[$field] = null;
            }

            if ($status !== self::ENGLISH_TEST_PLANNING) {
                $data['english_test'] = null;
                $data['english_test_date'] = null;
            }

            return $data;
        }

        $allowed = self::scoreFieldsForTest(is_string($test) ? $test : null);

        foreach (self::allScoreFields() as $field) {
            if (! in_array($field, $allowed, true)) {
                $data[$field] = null;
            }
        }

        return $data;
    }

    /**
     * Completion state and the exact information still missing from the profile.
     *
     * @return array{percentage: int, missing: list<array{key: string, label: string, required: bool}>}
     */
    public function completionReport(): array
    {
        $checks = [];

        $add = function (string $key, string $label, bool $required, bool $isFilled) use (&$checks): void {
            $checks[] = [
                'key' => $key,
                'label' => $label,
                'required' => $required,
                'filled' => $isFilled,
            ];
        };

        $add('education_level', 'Highest education level', true, $this->hasText($this->education_level));

        foreach ($this->relevantGpaFields() as $field => $label) {
            $add($field, $label, $this->requiredGpaField() === $field, $this->hasValue($field));
        }

        $add('institution_name', 'School / college / university name', true, $this->hasText($this->institution_name));
        $add('course_major', 'Course or major / stream', false, $this->hasText($this->course_major));
        $add('graduation_year', 'Graduation / completion year', true, $this->hasValue('graduation_year'));
        $add('academic_backlogs', 'Academic backlogs', false, $this->hasValue('academic_backlogs'));
        $add('study_gap_years', 'Study gap (years)', false, $this->hasValue('study_gap_years'));

        $add('english_test_status', 'English test status', true, $this->hasText($this->english_test_status));

        if ($this->english_test_status === self::ENGLISH_TEST_COMPLETED) {
            $add('english_test', 'English test', true, $this->hasText($this->english_test));
            $add('english_test_date', 'English test date', false, $this->hasValue('english_test_date'));

            $scoreField = self::primaryScoreField($this->english_test);
            $scoreLabel = self::primaryScoreLabel($this->english_test);

            if ($scoreField !== null && $scoreLabel !== null) {
                $add($scoreField, $scoreLabel, true, $this->hasValue($scoreField));
            }

            if ($this->english_test === 'ielts') {
                $bands = [
                    'ielts_listening' => 'IELTS listening band',
                    'ielts_reading' => 'IELTS reading band',
                    'ielts_writing' => 'IELTS writing band',
                    'ielts_speaking' => 'IELTS speaking band',
                ];

                foreach ($bands as $field => $label) {
                    $add($field, $label, false, $this->hasValue($field));
                }
            }
        } elseif ($this->english_test_status === self::ENGLISH_TEST_PLANNING) {
            $add('english_test', 'Planned English test', false, $this->hasText($this->english_test));
            $add('english_test_date', 'Planned test date', false, $this->hasValue('english_test_date'));
        }

        $add('preferred_country', 'Preferred destination country', true, $this->hasText($this->preferred_country));
        $add('preferred_university', 'Preferred university', false, $this->hasText($this->preferred_university));
        $add('preferred_course', 'Preferred course', false, $this->hasText($this->preferred_course));
        $add('desired_degree_level', 'Desired degree level', true, $this->hasText($this->desired_degree_level));
        $add('preferred_intake', 'Preferred intake', false, $this->hasText($this->preferred_intake));
        $add('preferred_city', 'Preferred city', false, $this->hasText($this->preferred_city));
        $add('tuition_budget', 'Estimated annual tuition budget', false, $this->hasText($this->tuition_budget));

        $total = count($checks);
        $completed = count(array_filter($checks, fn (array $check): bool => $check['filled']));

        $missing = array_values(array_map(
            fn (array $check): array => [
                'key' => $check['key'],
                'label' => $check['label'],
                'required' => $check['required'],
            ],
            array_filter($checks, fn (array $check): bool => ! $check['filled']),
        ));

        return [
            'percentage' => $total === 0 ? 0 : (int) round($completed / $total * 100),
            'missing' => $missing,
        ];
    }

    /**
     * Required information that is still missing from the profile.
     *
     * Booking a consultation is gated on this list being empty, so counsellors
     * always receive the details they need before the first session.
     *
     * @return list<array{key: string, label: string, required: bool}>
     */
    public function missingRequiredFields(): array
    {
        return array_values(array_filter(
            $this->completionReport()['missing'],
            fn (array $item): bool => $item['required'] === true,
        ));
    }

    public function gpaSummary(): ?string
    {
        foreach (array_reverse($this->relevantGpaFields(), true) as $field => $label) {
            if ($this->hasValue($field)) {
                return $label.': '.$this->formatNumber($this->getAttribute($field));
            }
        }

        return null;
    }

    public function englishSummary(): ?string
    {
        if (! $this->hasText($this->english_test_status)) {
            return null;
        }

        $statusLabel = self::englishTestStatuses()[$this->english_test_status] ?? $this->english_test_status;
        $testLabel = $this->hasText($this->english_test)
            ? (self::englishTests()[$this->english_test] ?? strtoupper((string) $this->english_test))
            : null;

        $scoreField = self::primaryScoreField($this->english_test);
        $score = $scoreField !== null && $this->hasValue($scoreField)
            ? $this->formatNumber($this->getAttribute($scoreField))
            : null;

        $parts = array_filter(
            [$testLabel, $score, $statusLabel],
            fn (?string $part): bool => $part !== null && $part !== '',
        );

        return implode(' · ', $parts);
    }

    /**
     * Fields that are safe to return to the student who owns the profile.
     * Internal notes, reviewer identity and review internals are never included.
     *
     * @return array<string, mixed>
     */
    public function toStudentPayload(): array
    {
        return [
            'id' => $this->getKey(),
            'education_level' => $this->education_level,
            'institution_name' => $this->institution_name,
            'course_major' => $this->course_major,
            'see_gpa' => $this->see_gpa,
            'plus_two_gpa' => $this->plus_two_gpa,
            'bachelor_gpa' => $this->bachelor_gpa,
            'masters_gpa' => $this->masters_gpa,
            'graduation_year' => $this->graduation_year,
            'academic_backlogs' => $this->academic_backlogs,
            'study_gap_years' => $this->study_gap_years,
            'english_test_status' => $this->english_test_status,
            'english_test' => $this->english_test,
            'english_test_date' => $this->english_test_date?->toDateString(),
            'ielts_overall' => $this->ielts_overall,
            'ielts_listening' => $this->ielts_listening,
            'ielts_reading' => $this->ielts_reading,
            'ielts_writing' => $this->ielts_writing,
            'ielts_speaking' => $this->ielts_speaking,
            'pte_score' => $this->pte_score,
            'toefl_score' => $this->toefl_score,
            'duolingo_score' => $this->duolingo_score,
            'preferred_country' => $this->preferred_country,
            'preferred_university' => $this->preferred_university,
            'preferred_course' => $this->preferred_course,
            'desired_degree_level' => $this->desired_degree_level,
            'preferred_intake' => $this->preferred_intake,
            'preferred_city' => $this->preferred_city,
            'tuition_budget' => $this->tuition_budget,
            'status' => $this->status ?? self::STATUS_PENDING_REVIEW,
            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function hasText(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }

    private function hasValue(string $field): bool
    {
        $value = $this->getAttribute($field);

        return $value !== null && $value !== '';
    }

    private function formatNumber(mixed $value): string
    {
        return (string) (float) $value;
    }
}
