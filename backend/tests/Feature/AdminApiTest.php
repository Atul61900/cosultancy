<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_endpoints_require_authentication(): void
    {
        $this->getJson('/api/admin/stats')->assertUnauthorized();
        $this->getJson('/api/admin/bookings')->assertUnauthorized();
        $this->getJson('/api/admin/users')->assertUnauthorized();

        // Plain requests (no JSON Accept header) must also get a 401 rather
        // than an HTML redirect to the sign-in page.
        $this->get('/api/admin/stats')->assertUnauthorized();
    }

    public function test_students_cannot_access_admin_endpoints(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/admin/stats')
            ->assertForbidden();
    }

    public function test_admin_can_read_stats_and_manage_content(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'sanctum')->getJson('/api/admin/stats')
            ->assertOk()
            ->assertJsonStructure(['users', 'bookings', 'enquiries', 'content']);

        $this->actingAs($admin, 'sanctum')->postJson('/api/admin/destinations', [
            'name' => 'Test Destination',
            'slug' => 'test-destination',
            'country_code' => 'au',
            'region' => 'Oceania',
            'tagline' => 'A test destination.',
            'summary' => 'Created in a feature test.',
            'image' => 'https://example.test/image.jpg',
            'hero_image' => 'https://example.test/hero.jpg',
            'image_alt' => 'Test image',
            'status' => 'active',
        ])->assertCreated()->assertJsonPath('slug', 'test-destination');

        $destination = Destination::query()->where('slug', 'test-destination')->firstOrFail();

        $this->actingAs($admin, 'sanctum')->putJson("/api/admin/destinations/{$destination->id}", [
            'name' => 'Updated Destination',
            'slug' => 'test-destination',
            'country_code' => 'au',
            'region' => 'Oceania',
            'tagline' => 'An updated test destination.',
            'summary' => 'Updated in a feature test.',
            'image' => 'https://example.test/image.jpg',
            'hero_image' => 'https://example.test/hero.jpg',
            'image_alt' => 'Test image',
            'status' => 'draft',
        ])->assertOk()->assertJsonPath('name', 'Updated Destination');

        $this->actingAs($admin, 'sanctum')->deleteJson("/api/admin/destinations/{$destination->id}")
            ->assertOk();

        $this->assertDatabaseMissing('destinations', ['slug' => 'test-destination']);
    }

    public function test_admin_content_rejects_non_web_image_urls(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Image fields render as <img src>, and legacy browsers execute
        // javascript:/data: payloads there, so only web URLs are allowed.
        $this->actingAs($admin, 'sanctum')->postJson('/api/admin/destinations', [
            'name' => 'Unsafe Destination',
            'slug' => 'unsafe-destination',
            'country_code' => 'au',
            'region' => 'Oceania',
            'tagline' => 'Rejected destination.',
            'summary' => 'Rejected in a feature test.',
            'image' => 'javascript:alert(1)//',
            'hero_image' => 'data:image/svg+xml;base64,PHN2Zz48L3N2Zz4=',
            'image_alt' => 'Unsafe image',
            'status' => 'active',
        ])->assertUnprocessable()->assertJsonValidationErrors(['image', 'hero_image']);

        $this->assertDatabaseMissing('destinations', ['slug' => 'unsafe-destination']);
    }
}
