<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ContactEnquiry;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_open_admin_pages(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/admin/bookings')->assertNotFound();
    }

    public function test_missing_admin_pages_render_the_frontend_not_found_screen(): void
    {
        Http::fake([
            '*' => Http::response('<div id="root"></div><script type="module">import { injectIntoGlobalHook } from "/@react-refresh";</script>', 200),
        ]);

        $this->get('/admin')
            ->assertNotFound()
            ->assertSee('id="root"', false)
            ->assertSee('@react-refresh', false);
    }

    public function test_legacy_admin_login_urls_are_not_available(): void
    {
        $this->get('/admin/login')->assertNotFound();
        $this->post('/admin/login')->assertNotFound();
    }

    public function test_successful_sign_in_redirects_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => Hash::make('a-verified-test-password'),
        ]);

        $this->post(route('site-management.login.store'), [
            'email' => $admin->email,
            'password' => 'a-verified-test-password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_students_cannot_open_admin_pages(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student, 'web')
            ->get('/admin')
            ->assertNotFound();
    }

    public function test_admin_login_and_dashboard_render_the_frontend_logo(): void
    {
        $this->get(route('site-management.login'))
            ->assertOk()
            ->assertSee('EDUCITY')
            ->assertSee('International Education Pvt. Ltd.')
            ->assertSee('educity-logo.png');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')->get('/admin')
            ->assertOk()
            ->assertSee('EDUCITY')
            ->assertSee('educity-logo.png');
    }

    public function test_admin_can_open_dashboard_inbox_and_content_pages(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')->get('/admin')
            ->assertOk()
            ->assertSee('Welcome back');

        $this->actingAs($admin, 'web')->get('/admin/bookings')->assertOk();
        $this->actingAs($admin, 'web')->get('/admin/enquiries')->assertOk();

        foreach (['destinations', 'universities', 'courses', 'services', 'testimonials', 'faqs', 'users'] as $resource) {
            $this->actingAs($admin, 'web')->get("/admin/{$resource}")->assertOk();
        }
    }

    public function test_admin_content_form_supports_image_uploads_and_cropping(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')->get('/admin/testimonials/create')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('id="crop-modal"', false)
            ->assertSee('image-crop-open', false)
            ->assertSee('Country flag')
            ->assertSee('United Kingdom');
    }

    public function test_admin_delete_actions_use_an_in_app_confirmation_modal(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Booking::factory()->guest()->create();

        $this->actingAs($admin, 'web')->get('/admin/bookings')
            ->assertOk()
            ->assertSee('id="confirm-modal"', false)
            ->assertSee('data-confirm="Delete this booking?"', false)
            ->assertDontSee('return confirm(', false);
    }

    public function test_admin_can_add_a_testimonial_with_an_uploaded_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')->post('/admin/testimonials', [
            'name' => 'A Happy Student',
            'destination' => 'Australia',
            'code' => 'au',
            'university' => 'Test University',
            'quote' => 'A wonderful experience from start to finish.',
            'image' => UploadedFile::fake()->image('student.jpg'),
            'is_featured' => 0,
            'sort_order' => 1,
            'status' => 'active',
        ])->assertRedirect(route('admin.content.index', 'testimonials'));

        $this->assertDatabaseHas('testimonials', [
            'name' => 'A Happy Student',
            'status' => 'active',
        ]);

        $this->assertCount(1, Storage::disk('public')->allFiles('uploads'));
    }

    public function test_admin_can_manage_bookings_and_enquiries(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $booking = Booking::factory()->guest()->create(['full_name' => 'Searchable Student']);
        $enquiry = ContactEnquiry::factory()->create(['subject' => 'Scholarship question']);

        $this->actingAs($admin, 'web')->get('/admin/bookings?search=Searchable')
            ->assertOk()
            ->assertSee('Searchable Student');

        $this->actingAs($admin, 'web')->patch("/admin/bookings/{$booking->id}/status", ['status' => 'confirmed'])
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'confirmed']);

        $this->actingAs($admin, 'web')->patch("/admin/bookings/{$booking->id}/notes", ['admin_notes' => 'Called the student.'])
            ->assertRedirect(route('admin.bookings.show', $booking));
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'admin_notes' => 'Called the student.']);

        $this->actingAs($admin, 'web')->get('/admin/enquiries?search=Scholarship')
            ->assertOk()
            ->assertSee('Scholarship question');

        $this->actingAs($admin, 'web')->patch("/admin/enquiries/{$enquiry->id}/status", ['status' => 'replied'])
            ->assertRedirect(route('admin.enquiries.show', $enquiry));
        $this->assertDatabaseHas('contact_enquiries', ['id' => $enquiry->id, 'status' => 'replied']);

        $this->actingAs($admin, 'web')->delete("/admin/enquiries/{$enquiry->id}")
            ->assertRedirect(route('admin.enquiries.index'));
        $this->assertDatabaseMissing('contact_enquiries', ['id' => $enquiry->id]);
    }

    public function test_admin_can_create_update_and_delete_content_with_json_and_upload(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $data = [
            'name' => 'Admin Upload Destination',
            'slug' => 'admin-upload-destination',
            'country_code' => 'jp',
            'region' => 'Asia',
            'tagline' => 'Created through the admin panel.',
            'summary' => 'A destination created in a feature test.',
            'image' => UploadedFile::fake()->image('card.jpg'),
            'hero_image' => 'https://images.pexels.com/photos/33378301/pexels-photo-33378301.jpeg',
            'image_alt' => 'Test upload',
            'fields' => '["Engineering", "Science"]',
            'intro' => '["A short introduction."]',
            'status' => 'active',
        ];

        $this->actingAs($admin, 'web')->post('/admin/destinations', $data)
            ->assertRedirect(route('admin.content.index', 'destinations'));

        $destination = Destination::query()->where('slug', 'admin-upload-destination')->firstOrFail();
        $this->assertStringContainsString('/storage/uploads/image/', $destination->image);
        $this->assertCount(1, Storage::disk('public')->allFiles('uploads'));
        $this->assertSame(['Engineering', 'Science'], $destination->fields);

        $this->actingAs($admin, 'web')->put("/admin/destinations/{$destination->id}", [
            'name' => 'Updated Upload Destination',
            'slug' => 'admin-upload-destination',
            'country_code' => 'jp',
            'region' => 'Asia',
            'tagline' => 'Updated through the admin panel.',
            'summary' => 'Updated in a feature test.',
            'image' => $destination->image,
            'hero_image' => $destination->hero_image,
            'image_alt' => 'Test upload',
            'fields' => '["Engineering"]',
            'status' => 'draft',
        ])->assertRedirect(route('admin.content.index', 'destinations'));

        $this->assertDatabaseHas('destinations', [
            'id' => $destination->id,
            'name' => 'Updated Upload Destination',
            'status' => 'draft',
        ]);

        $this->actingAs($admin, 'web')->delete("/admin/destinations/{$destination->id}")
            ->assertRedirect(route('admin.content.index', 'destinations'));
        $this->assertDatabaseMissing('destinations', ['id' => $destination->id]);
    }

    public function test_admin_pages_are_never_cached_and_lock_down_their_origin(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin, 'web')->get('/admin');

        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));

        $policy = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringContainsString("frame-ancestors 'self'", $policy);
        $this->assertStringContainsString("object-src 'none'", $policy);
    }

    public function test_admin_cannot_remove_the_last_administrator(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')->put("/admin/users/{$admin->id}", [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'student',
            'password' => '',
        ])->assertSessionHasErrors('role');

        $this->actingAs($admin, 'web')->delete("/admin/users/{$admin->id}")
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => User::ROLE_ADMIN]);
    }

    public function test_admin_api_accepts_uploaded_images(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'sanctum')->post('/api/admin/destinations', [
            'name' => 'API Upload Destination',
            'slug' => 'api-upload-destination',
            'country_code' => 'de',
            'region' => 'Europe',
            'tagline' => 'Uploaded through the admin API.',
            'summary' => 'A destination created with a multipart request.',
            'image' => UploadedFile::fake()->image('api-card.jpg'),
            'hero_image' => 'https://images.pexels.com/photos/33378301/pexels-photo-33378301.jpeg',
            'image_alt' => 'API upload',
            'status' => 'active',
        ])->assertCreated()->assertJsonPath('slug', 'api-upload-destination');

        $destination = Destination::query()->where('slug', 'api-upload-destination')->firstOrFail();
        $this->assertStringContainsString('/storage/uploads/image/', $destination->image);
        $this->assertCount(1, Storage::disk('public')->allFiles('uploads'));
    }
}
