<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_endpoint_returns_business_information(): void
    {
        SiteSetting::query()->create([
            'name' => 'EDUCITY',
            'short_name' => 'EduCity',
            'tagline' => 'International Education Pvt. Ltd.',
            'description' => 'Education and career consultancy in Kathmandu.',
            'email' => 'info@educity.com.np',
            'phone' => '01-5315603',
            'address' => 'Bagbazar, Kathmandu, Nepal',
            'website' => 'educity.com.np',
            'opening_status' => 'Open now',
            'rating_label' => 'Not yet rated (0 reviews)',
            'hours' => [],
            'social' => [],
        ]);

        $this->getJson('/api/site')
            ->assertOk()
            ->assertJsonPath('name', 'EDUCITY')
            ->assertJsonPath('email', 'info@educity.com.np')
            ->assertJsonPath('phone', '01-5315603')
            ->assertJsonPath('address', 'Bagbazar, Kathmandu, Nepal');
    }

    public function test_site_endpoint_falls_back_when_no_settings_exist(): void
    {
        $this->getJson('/api/site')
            ->assertOk()
            ->assertJsonPath('name', 'EDUCITY')
            ->assertJsonPath('phone', '01-5315603');
    }

    public function test_admin_can_update_site_information(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')
            ->put(route('admin.site-settings.update'), [
                'name' => 'EDUCITY International',
                'short_name' => 'EduCity',
                'tagline' => 'International Education Pvt. Ltd.',
                'description' => 'Updated description.',
                'email' => 'info@educity.com.np',
                'phone' => '01-5315603',
                'hours' => '[{"days":"Sunday – Friday","time":"9:30 AM – 5:30 PM"}]',
                'social' => [],
            ])
            ->assertRedirect(route('admin.site-settings.edit'));

        $this->getJson('/api/site')->assertJsonPath('name', 'EDUCITY International');
    }

    public function test_admin_cannot_save_links_with_an_unsafe_scheme(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // A stored "javascript:" link would be executed the moment a visitor
        // clicked a footer social icon, so the URL scheme must be validated.
        $this->actingAs($admin, 'web')
            ->from(route('admin.site-settings.edit'))
            ->put(route('admin.site-settings.update'), [
                'name' => 'EDUCITY',
                'short_name' => 'EduCity',
                'tagline' => 'International Education Pvt. Ltd.',
                'email' => 'not-an-email',
                'social' => [
                    ['label' => 'Facebook', 'href' => 'javascript:alert(document.cookie)'],
                ],
            ])
            ->assertSessionHasErrors(['email', 'social.0.href']);

        $this->assertDatabaseCount('site_settings', 0);
    }
}
