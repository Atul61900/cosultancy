<?php

namespace Tests\Feature;

use App\Models\AcademicProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicProfileAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_academic_profile_screens_require_administrator_access(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $profile = $this->profileFor($student);

        // Guests see the hidden admin area as a 404, exactly like other admin pages.
        $this->get('/admin/academic-profiles')->assertNotFound();

        $this->actingAs($student, 'web')->get('/admin/academic-profiles')->assertNotFound();
        $this->actingAs($student, 'web')->get("/admin/academic-profiles/{$profile->id}")->assertNotFound();

        $this->getJson('/api/admin/academic-profiles')->assertUnauthorized();
        $this->actingAs($student, 'sanctum')->getJson('/api/admin/academic-profiles')->assertForbidden();
        $this->actingAs($student, 'sanctum')->getJson("/api/admin/academic-profiles/{$profile->id}")->assertForbidden();
        $this->actingAs($student, 'sanctum')
            ->patchJson("/api/admin/academic-profiles/{$profile->id}/status", ['status' => 'reviewed'])
            ->assertForbidden();
    }

    public function test_admin_can_view_and_filter_academic_profiles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $australia = User::factory()->create(['name' => 'Aarati Sharma', 'email' => 'aarati@example.test']);
        $canada = User::factory()->create(['name' => 'Bikash Thapa', 'email' => 'bikash@example.test']);

        $this->profileFor($australia, [
            'preferred_country' => 'Australia',
            'bachelor_gpa' => 3.9,
        ]);

        $this->profileFor($canada, [
            'education_level' => "Master's",
            'preferred_country' => 'Canada',
            'bachelor_gpa' => 2.4,
            'english_test_status' => 'planning',
            'english_test' => null,
            'ielts_overall' => null,
        ]);

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles')
            ->assertOk()
            ->assertSee('Aarati Sharma')
            ->assertSee('Bikash Thapa');

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles?preferred_country=Australia')
            ->assertOk()
            ->assertSee('Aarati Sharma')
            ->assertDontSee('Bikash Thapa');

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles?education_level='.urlencode("Master's"))
            ->assertOk()
            ->assertSee('Bikash Thapa')
            ->assertDontSee('Aarati Sharma');

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles?english_test_status=planning')
            ->assertOk()
            ->assertSee('Bikash Thapa')
            ->assertDontSee('Aarati Sharma');

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles?gpa_min=3.5')
            ->assertOk()
            ->assertSee('Aarati Sharma')
            ->assertDontSee('Bikash Thapa');

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles?search=Aarati')
            ->assertOk()
            ->assertSee('Aarati Sharma')
            ->assertDontSee('Bikash Thapa');
    }

    public function test_admin_can_review_a_profile_and_add_internal_notes(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['name' => 'Sita Karki']);
        $profile = $this->profileFor($student);

        $this->actingAs($admin, 'web')->get('/admin/academic-profiles')
            ->assertOk()
            ->assertSee('Academic profiles');

        $this->actingAs($admin, 'web')->get("/admin/academic-profiles/{$profile->id}")
            ->assertOk()
            ->assertSee('Sita Karki')
            ->assertSee('Academic background')
            ->assertSee('English language proficiency')
            ->assertSee('Internal note for staff')
            ->assertSee('Missing information');

        $this->actingAs($admin, 'web')
            ->patch("/admin/academic-profiles/{$profile->id}/status", ['status' => AcademicProfile::STATUS_UNDER_REVIEW])
            ->assertRedirect(route('admin.academic-profiles.show', $profile));

        $this->assertDatabaseHas('academic_profiles', [
            'id' => $profile->id,
            'status' => AcademicProfile::STATUS_UNDER_REVIEW,
            'reviewed_by' => $admin->id,
        ]);

        $this->actingAs($admin, 'web')
            ->patch("/admin/academic-profiles/{$profile->id}/notes", ['internal_notes' => 'Called the student about IELTS.'])
            ->assertRedirect(route('admin.academic-profiles.show', $profile));

        $this->assertDatabaseHas('academic_profiles', [
            'id' => $profile->id,
            'internal_notes' => 'Called the student about IELTS.',
        ]);
    }

    public function test_admin_api_can_filter_show_and_review_profiles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['name' => 'API Student']);
        $profile = $this->profileFor($student);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/admin/academic-profiles?preferred_country=Australia')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.profile.user.name', 'API Student')
            ->assertJsonPath('0.profile.internal_notes', 'Internal note for staff');

        $this->actingAs($admin, 'sanctum')
            ->getJson("/api/admin/academic-profiles/{$profile->id}")
            ->assertOk()
            ->assertJsonPath('profile.internal_notes', 'Internal note for staff');

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/academic-profiles/{$profile->id}/status", ['status' => AcademicProfile::STATUS_REVIEWED])
            ->assertOk()
            ->assertJsonPath('status', AcademicProfile::STATUS_REVIEWED);

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/academic-profiles/{$profile->id}/notes", ['internal_notes' => 'API note'])
            ->assertOk()
            ->assertJsonPath('internal_notes', 'API note');

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/admin/academic-profiles/{$profile->id}/status", ['status' => 'not-a-status'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    private function profileFor(User $student, array $attributes = []): AcademicProfile
    {
        return AcademicProfile::query()->create(array_merge([
            'user_id' => $student->id,
            'education_level' => "Bachelor's",
            'institution_name' => 'Test College',
            'bachelor_gpa' => 3.5,
            'preferred_country' => 'Australia',
            'english_test_status' => 'completed',
            'english_test' => 'ielts',
            'ielts_overall' => 7,
            'internal_notes' => 'Internal note for staff',
        ], $attributes));
    }
}
