<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\University;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_content_endpoints_return_frontend_shaped_data(): void
    {
        $destination = Destination::factory()->create(['slug' => 'australia']);
        $university = University::factory()->create(['destination_id' => $destination->id]);
        $course = Course::factory()->create();
        $course->destinations()->attach($destination);
        Service::factory()->create();
        Testimonial::factory()->create();
        Faq::factory()->create();

        $this->getJson('/api/destinations')
            ->assertOk()
            ->assertJsonStructure([0 => ['slug', 'name', 'code', 'region', 'fields', 'faqs']])
            ->assertJsonFragment(['slug' => 'australia']);

        $this->getJson('/api/universities')
            ->assertOk()
            ->assertJsonStructure([0 => ['slug', 'name', 'destination', 'programs', 'gallery']])
            ->assertJsonFragment(['slug' => $university->slug]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonStructure([0 => ['slug', 'title', 'subject', 'level', 'destinations', 'modules']])
            ->assertJsonFragment(['slug' => $course->slug]);

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonStructure([0 => ['slug', 'title', 'short', 'benefits', 'steps']]);

        $this->getJson('/api/testimonials')
            ->assertOk()
            ->assertJsonStructure([0 => ['id', 'name', 'quote', 'image']]);

        $this->getJson('/api/faqs')
            ->assertOk()
            ->assertJsonStructure([0 => ['q', 'a', 'category']]);
    }

    public function test_single_content_routes_and_meta_return_expected_data(): void
    {
        $destination = Destination::factory()->create(['slug' => 'canada']);
        University::factory()->create(['destination_id' => $destination->id]);
        Course::factory()->create(['subject' => 'Engineering', 'study_level' => 'Bachelor\'s']);

        $this->getJson('/api/destinations/canada')->assertOk()->assertJsonPath('slug', 'canada');
        $this->getJson('/api/universities')->assertOk();
        $this->getJson('/api/meta')
            ->assertOk()
            ->assertJsonStructure(['subjects', 'levels', 'regions', 'countries'])
            ->assertJsonFragment(['Engineering']);
    }

    public function test_draft_content_is_hidden_from_public_endpoints(): void
    {
        Destination::factory()->create(['status' => 'draft']);

        $this->getJson('/api/destinations')->assertOk()->assertJsonCount(0);
    }
}
