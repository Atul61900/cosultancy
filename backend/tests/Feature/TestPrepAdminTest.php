<?php

namespace Tests\Feature;

use App\Models\TestPrepExam;
use App\Models\TestPrepSetting;
use App\Models\User;
use Database\Seeders\TestPrepSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestPrepAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_test_preparation_editor(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.test-preparation.edit'))
            ->assertOk()
            ->assertSee('Test preparation page')
            ->assertSee('IELTS');
    }

    public function test_admin_can_update_every_text_field(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $exam = TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $payload = [
            'eyebrow' => 'Tests and prep',
            'hero_title' => 'Get ready with ',
            'hero_accent' => 'EduCity.',
            'description' => 'Updated hero description.',
            'hero_image' => 'https://example.com/hero.jpg',
            'intro_eyebrow' => 'Updated intro label',
            'intro' => 'Updated intro copy.',
            'disclaimer_title' => 'Notice',
            'disclaimer' => 'Updated notice.',
            'cta_title' => 'Updated CTA heading',
            'cta_text' => 'Updated CTA text.',
            'exams' => [[
                'id' => $exam->id,
                'name' => 'IELTS Academic',
                'article' => 'an',
                'short' => 'Updated short summary',
                'headline' => 'Updated headline',
                'image' => 'https://example.com/ielts.jpg',
                'sort_order' => 3,
                'status' => 'active',
                'intro' => "First paragraph.\n\nSecond paragraph.",
                'stats' => "Sections | 4 skills\nBand scale | 1 – 9",
                'sections' => [
                    [
                        'title' => 'Course types',
                        'paragraphs' => '',
                        'bullets' => "Academic Training\nGeneral Training",
                        'notes' => '',
                        'table_columns' => '',
                        'table_rows' => '',
                        'table_caption' => '',
                    ],
                    [
                        'title' => 'Section breakdown',
                        'paragraphs' => 'One intro paragraph.',
                        'bullets' => '',
                        'notes' => "First note.\nSecond note.",
                        'table_columns' => 'Section | Time | Score',
                        'table_rows' => "Writing | 30 min | 0–6\nVerbal | 65 min | 6–51",
                        'table_caption' => 'Indicative timings.',
                    ],
                ],
            ]],
        ];

        $this->actingAs($admin, 'web')
            ->put(route('admin.test-preparation.update'), $payload)
            ->assertRedirect(route('admin.test-preparation.edit'))
            ->assertSessionHas('status', 'Test preparation content updated.');

        $settings = TestPrepSetting::query()->firstOrFail();
        $this->assertSame('Tests and prep', $settings->eyebrow);
        $this->assertSame('Updated intro copy.', $settings->intro);

        $exam->refresh();
        $this->assertSame('IELTS Academic', $exam->name);
        $this->assertSame(3, $exam->sort_order);
        $this->assertSame(['First paragraph.', 'Second paragraph.'], $exam->intro);
        $this->assertSame([
            ['label' => 'Sections', 'value' => '4 skills'],
            ['label' => 'Band scale', 'value' => '1 – 9'],
        ], $exam->stats);
        $this->assertSame([
            [
                'title' => 'Course types',
                'bullets' => ['Academic Training', 'General Training'],
            ],
            [
                'title' => 'Section breakdown',
                'paragraphs' => ['One intro paragraph.'],
                'table' => [
                    'columns' => ['Section', 'Time', 'Score'],
                    'rows' => [['Writing', '30 min', '0–6'], ['Verbal', '65 min', '6–51']],
                    'caption' => 'Indicative timings.',
                ],
                'notes' => ['First note.', 'Second note.'],
            ],
        ], $exam->sections);
    }

    public function test_a_test_name_is_required(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $exam = TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'web')
            ->put(route('admin.test-preparation.update'), [
                'exams' => [[
                    'id' => $exam->id,
                    'name' => '',
                    'article' => 'an',
                    'status' => 'active',
                ]],
            ])
            ->assertSessionHasErrors('exams.0.name');
    }

    public function test_editor_renders_seeded_sections_and_tables(): void
    {
        $this->seed(TestPrepSeeder::class);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.test-preparation.edit'))
            ->assertOk()
            ->assertSee('GMAT Section Breakdown')
            ->assertSee('Test section | Time limit / questions')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="hero_image_file"', false)
            ->assertSee('name="exams[0][image_file]"', false);
    }

    public function test_admin_can_upload_a_hero_image_and_a_test_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $exam = TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'web')
            ->put(route('admin.test-preparation.update'), [
                'hero_image' => '',
                'hero_image_file' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
                'exams' => [[
                    'id' => $exam->id,
                    'name' => 'IELTS',
                    'article' => 'an',
                    'status' => 'active',
                    'image' => '',
                    'image_file' => UploadedFile::fake()->image('ielts.jpg', 800, 600),
                ]],
            ])
            ->assertRedirect(route('admin.test-preparation.edit'));

        $settings = TestPrepSetting::query()->firstOrFail();
        $exam->refresh();

        $this->assertStringContainsString('/storage/uploads/test-preparation/', (string) $settings->hero_image);
        $this->assertStringContainsString('/storage/uploads/test-preparation/', (string) $exam->image);
        $this->assertCount(2, Storage::disk('public')->allFiles('uploads/test-preparation'));
    }

    public function test_editor_provides_bold_and_italic_formatting_for_prose_boxes(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
            'sections' => [[
                'title' => 'Scoring',
                'paragraphs' => ['Bands run from 1 to 9.'],
            ]],
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.test-preparation.edit'))
            ->assertOk()
            ->assertSee('or Ctrl+B / Ctrl+I', false)
            // Prose boxes opt into the B / I toolbar.
            ->assertSee('id="description" name="description" rows="3" data-rich="1"', false)
            ->assertSee('id="intro" name="intro" rows="5" data-rich="1"', false)
            ->assertSee('name="exams[0][intro]" rows="5" data-rich="1"', false)
            ->assertSee('name="exams[0][sections][0][paragraphs]" rows="4" data-rich="1"', false)
            ->assertSee('name="exams[0][sections][0][bullets]" rows="4" data-rich="1"', false)
            ->assertSee('name="exams[0][sections][0][notes]" rows="3" data-rich="1"', false)
            // Data boxes (label | value pairs) stay plain text.
            ->assertDontSee('name="exams[0][stats]" rows="4" data-rich', false)
            // The toolbar and live preview are built by the page script.
            ->assertSee('rich-toolbar', false)
            ->assertSee('initRichFields', false);
    }

    public function test_bold_and_italic_markers_are_saved_with_the_copy(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $exam = TestPrepExam::query()->create([
            'slug' => 'ielts',
            'name' => 'IELTS',
            'article' => 'an',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'web')
            ->put(route('admin.test-preparation.update'), [
                'intro' => 'Practise **every day** and keep *feedback* notes.',
                'exams' => [[
                    'id' => $exam->id,
                    'name' => 'IELTS',
                    'article' => 'an',
                    'status' => 'active',
                    'intro' => "**Listening** comes first.\n\n*Speaking* comes last.",
                    'sections' => [[
                        'title' => 'Scoring',
                        'paragraphs' => 'Bands run from **1 to 9**.',
                        'bullets' => 'Academic *or* General Training',
                        'notes' => 'Scores stay valid for **two years**.',
                    ]],
                ]],
            ])
            ->assertRedirect(route('admin.test-preparation.edit'));

        $this->assertSame(
            'Practise **every day** and keep *feedback* notes.',
            TestPrepSetting::query()->firstOrFail()->intro,
        );

        $exam->refresh();

        $this->assertSame(['**Listening** comes first.', '*Speaking* comes last.'], $exam->intro);
        $this->assertSame('Bands run from **1 to 9**.', $exam->sections[0]['paragraphs'][0]);
        $this->assertSame('Academic *or* General Training', $exam->sections[0]['bullets'][0]);
        $this->assertSame('Scores stay valid for **two years**.', $exam->sections[0]['notes'][0]);
    }

    public function test_guests_cannot_open_the_test_preparation_editor(): void
    {
        $this->get('/admin/test-preparation')->assertNotFound();
    }
}
