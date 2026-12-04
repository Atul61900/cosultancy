<?php

namespace Database\Seeders;

use App\Models\TestPrepExam;
use App\Models\TestPrepSetting;
use Illuminate\Database\Seeder;

class TestPrepSeeder extends Seeder
{
    /**
     * Seed the test preparation page copy from the editable sample data file.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/test-preparation.json');

        if (! is_file($path)) {
            return;
        }

        $data = json_decode((string) file_get_contents($path), true);

        if (! is_array($data)) {
            return;
        }

        $settings = $data['settings'] ?? [];

        if (is_array($settings)) {
            TestPrepSetting::query()->updateOrCreate(['id' => 1], [
                'eyebrow' => $settings['eyebrow'] ?? null,
                'hero_title' => $settings['hero_title'] ?? null,
                'hero_accent' => $settings['hero_accent'] ?? null,
                'description' => $settings['description'] ?? null,
                'hero_image' => $settings['hero_image'] ?? null,
                'intro_eyebrow' => $settings['intro_eyebrow'] ?? null,
                'intro' => $settings['intro'] ?? null,
                'disclaimer_title' => $settings['disclaimer_title'] ?? null,
                'disclaimer' => $settings['disclaimer'] ?? null,
                'cta_title' => $settings['cta_title'] ?? null,
                'cta_text' => $settings['cta_text'] ?? null,
            ]);
        }

        foreach (($data['exams'] ?? []) as $index => $exam) {
            if (! is_array($exam) || empty($exam['slug']) || empty($exam['name'])) {
                continue;
            }

            TestPrepExam::query()->updateOrCreate(['slug' => $exam['slug']], [
                'name' => $exam['name'],
                'article' => in_array($exam['article'] ?? 'a', ['a', 'an'], true) ? $exam['article'] : 'a',
                'short' => $exam['short'] ?? null,
                'headline' => $exam['headline'] ?? null,
                'image' => $exam['image'] ?? null,
                'intro' => $exam['intro'] ?? [],
                'stats' => $exam['stats'] ?? [],
                'sections' => $exam['sections'] ?? [],
                'sort_order' => $index + 1,
                'status' => 'active',
            ]);
        }
    }
}
