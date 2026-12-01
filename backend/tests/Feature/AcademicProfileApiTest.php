<?php

namespace Tests\Feature;

use App\Models\AcademicProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_academic_profiles(): void
    {
        $this->getJson('/api/me/academic-profile')->assertUnauthorized();
        $this->putJson('/api/me/academic-profile', ['education_level' => 'SEE'])->assertUnauthorized();
    }

    public function test_student_can_save_an_incomplete_profile_and_view_completion(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student, 'sanctum')->putJson('/api/me/academic-profile', [
            'education_level' => '+2 / Intermediate',
            'preferred_country' => 'Australia',
        ]);

        $response->assertOk()
            ->assertJsonPath('profile.education_level', '+2 / Intermediate')
            ->assertJsonPath('profile.status', AcademicProfile::STATUS_PENDING_REVIEW)
            ->assertJsonMissingPath('profile.internal_notes')
            ->assertJsonMissingPath('profile.reviewed_by');

        $this->assertDatabaseHas('academic_profiles', [
            'user_id' => $student->id,
            'education_level' => '+2 / Intermediate',
            'preferred_country' => 'Australia',
        ]);

        $percentage = $response->json('completion.percentage');
        $this->assertGreaterThan(0, $percentage);
        $this->assertLessThan(100, $percentage);

        $missingKeys = array_column($response->json('completion.missing'), 'key');
        $this->assertContains('institution_name', $missingKeys);
        $this->assertContains('plus_two_gpa', $missingKeys);
        $this->assertContains('desired_degree_level', $missingKeys);
        $this->assertContains('english_test_status', $missingKeys);
    }

    public function test_student_can_complete_their_profile_and_stale_scores_are_cleared(): void
    {
        $student = User::factory()->create();

        $response = $this->actingAs($student, 'sanctum')->putJson('/api/me/academic-profile', [
            'education_level' => "Bachelor's",
            'institution_name' => 'Kathmandu College',
            'course_major' => 'Computer Science',
            'see_gpa' => 3.5,
            'plus_two_gpa' => 3.4,
            'bachelor_gpa' => 3.8,
            'graduation_year' => 2025,
            'academic_backlogs' => 0,
            'study_gap_years' => 1,
            'english_test_status' => 'completed',
            'english_test' => 'ielts',
            'english_test_date' => '2026-02-01',
            'ielts_overall' => 7,
            'ielts_listening' => 7.5,
            'ielts_reading' => 7,
            'ielts_writing' => 6.5,
            'ielts_speaking' => 7,
            'pte_score' => 79,
            'preferred_country' => 'Australia',
            'preferred_university' => 'University of Sydney',
            'preferred_course' => 'Master of IT',
            'desired_degree_level' => "Master's",
            'preferred_intake' => 'February 2027',
            'preferred_city' => 'Sydney',
            'tuition_budget' => 'AUD 35,000',
        ]);

        $response->assertOk()
            ->assertJsonPath('profile.bachelor_gpa', 3.8)
            ->assertJsonPath('profile.ielts_overall', 7)
            ->assertJsonPath('profile.pte_score', null)
            ->assertJsonPath('profile.tuition_budget', 'AUD 35,000');

        $this->assertSame(100, $response->json('completion.percentage'));
        $this->assertSame([], $response->json('completion.missing'));
    }

    public function test_students_can_only_read_and_update_their_own_profile(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        AcademicProfile::query()->create([
            'user_id' => $alice->id,
            'education_level' => 'SEE',
            'preferred_country' => 'Canada',
        ]);

        $this->actingAs($bob, 'sanctum')->getJson('/api/me/academic-profile')
            ->assertOk()
            ->assertJsonPath('profile', null);

        $this->actingAs($bob, 'sanctum')->putJson('/api/me/academic-profile', ['education_level' => "Master's"])
            ->assertOk()
            ->assertJsonPath('profile.education_level', "Master's");

        $this->assertDatabaseHas('academic_profiles', ['user_id' => $alice->id, 'education_level' => 'SEE']);
        $this->assertDatabaseHas('academic_profiles', ['user_id' => $bob->id, 'education_level' => "Master's"]);
        $this->assertSame(1, AcademicProfile::query()->where('user_id', $alice->id)->count());
    }

    public function test_partial_updates_keep_previously_saved_values(): void
    {
        $student = User::factory()->create();

        AcademicProfile::query()->create([
            'user_id' => $student->id,
            'education_level' => "Bachelor's",
            'english_test_status' => 'completed',
            'english_test' => 'ielts',
            'ielts_overall' => 6.5,
            'preferred_country' => 'Australia',
        ]);

        $this->actingAs($student, 'sanctum')
            ->putJson('/api/me/academic-profile', ['preferred_city' => 'Melbourne'])
            ->assertOk()
            ->assertJsonPath('profile.preferred_country', 'Australia')
            ->assertJsonPath('profile.ielts_overall', 6.5)
            ->assertJsonPath('profile.preferred_city', 'Melbourne');
    }

    public function test_internal_admin_notes_are_never_returned_to_students(): void
    {
        $student = User::factory()->create();

        AcademicProfile::query()->create([
            'user_id' => $student->id,
            'education_level' => 'SEE',
            'internal_notes' => 'Staff-only note',
        ]);

        $response = $this->actingAs($student, 'sanctum')->getJson('/api/me/academic-profile');

        $response->assertOk()
            ->assertJsonMissingPath('profile.internal_notes')
            ->assertJsonMissingPath('profile.reviewed_by');

        $this->assertStringNotContainsString('Staff-only note', (string) $response->getContent());
    }

    public function test_completed_english_test_requires_the_selected_score(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student, 'sanctum')->putJson('/api/me/academic-profile', [
            'english_test_status' => 'completed',
            'english_test' => 'ielts',
        ])->assertStatus(422)->assertJsonValidationErrors(['ielts_overall']);

        $this->actingAs($student, 'sanctum')->putJson('/api/me/academic-profile', [
            'english_test_status' => 'completed',
        ])->assertStatus(422)->assertJsonValidationErrors(['english_test']);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student, 'sanctum')->putJson('/api/me/academic-profile', [
            'education_level' => 'PhD in everything',
            'graduation_year' => 1900,
            'ielts_overall' => 12,
            'desired_degree_level' => 'Certificate',
            'english_test_status' => 'maybe',
        ])->assertStatus(422)->assertJsonValidationErrors([
            'education_level',
            'graduation_year',
            'ielts_overall',
            'desired_degree_level',
            'english_test_status',
        ]);
    }
}
