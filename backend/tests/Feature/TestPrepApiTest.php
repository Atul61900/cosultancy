<?php

namespace Tests\Feature;

use App\Models\TestPrepExam;
use App\Models\TestPrepSetting;
use Database\Seeders\TestPrepSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestPrepApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_endpoint_returns_page_copy_and_only_active_exams(): void
    {
        TestPrepSetting::query()->create([
            'eyebrow' => 'Test preparation',
            'hero_title' => 'Prepare with ',
            'hero_accent' => 'Confidence.',
            'description' => 'Classes at EduCity.',
            'hero_image' => 'https://example.com/hero.jpg',
            'intro_eyebrow' => 'Classes that fit your goals',
            'intro' => 'Prepare for the tests your university asks for.',
            'disclaimer_title' => 'Please note',
            'disclaimer' => 'Confirm current formats with the test provider.',
            'cta_title' => 'Plan your preparation.',
            'cta_text' => 'Tell us your target score.',
        ]);

        TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'short' => 'English proficiency',
            'headline' => 'IELTS classes at EduCity',
            'image' => 'https://example.com/ielts.jpg',
            'intro' => ['IELTS assesses four skills.'],
            'stats' => [['label' => 'Sections', 'value' => '4 skills']],
            'sections' => [['title' => 'Types', 'bullets' => ['Academic', 'General Training']]],
            'sort_order' => 1,
            'status' => 'active',
        ]);

        TestPrepExam::query()->create([
            'slug' => 'toefl',
            'name' => 'TOEFL',
            'article' => 'a',
            'sort_order' => 2,
            'status' => 'draft',
        ]);

        $this->getJson('/api/test-prep')
            ->assertOk()
            ->assertJsonPath('eyebrow', 'Test preparation')
            ->assertJsonPath('exams.0.slug', 'ielts')
            ->assertJsonCount(1, 'exams')
            ->assertJsonStructure([
                'eyebrow',
                'heroTitle',
                'heroAccent',
                'description',
                'heroImage',
                'introEyebrow',
                'intro',
                'disclaimerTitle',
                'disclaimer',
                'ctaTitle',
                'ctaText',
                'exams' => [['slug', 'name', 'article', 'short', 'headline', 'intro', 'stats', 'image', 'sections']],
            ]);
    }

    public function test_endpoint_returns_default_copy_when_the_page_has_not_been_seeded(): void
    {
        $this->getJson('/api/test-prep')
            ->assertOk()
            ->assertJsonPath('eyebrow', 'Test preparation')
            ->assertJsonCount(0, 'exams');
    }

    public function test_seeder_populates_the_page_and_all_five_tests(): void
    {
        $this->seed(TestPrepSeeder::class);

        $this->assertDatabaseCount('test_prep_settings', 1);
        $this->assertDatabaseCount('test_prep_exams', 5);
        $this->assertDatabaseHas('test_prep_exams', ['slug' => 'ielts', 'article' => 'an']);
        $this->assertDatabaseHas('test_prep_exams', ['slug' => 'sat', 'article' => 'an']);

        $this->getJson('/api/test-prep')
            ->assertOk()
            ->assertJsonCount(5, 'exams')
            ->assertJsonPath('exams.0.slug', 'ielts')
            ->assertJsonPath('exams.4.slug', 'sat')
            ->assertJsonPath('exams.2.sections.1.table.columns.0', 'Test section');
    }
}
