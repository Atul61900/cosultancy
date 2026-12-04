<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateTestPrepRequest;
use App\Models\TestPrepExam;
use App\Models\TestPrepSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestPrepController extends Controller
{
    /**
     * Show the editor for the test preparation page.
     */
    public function edit(): View
    {
        return view('admin.test-preparation.edit', [
            'settings' => TestPrepSetting::current(),
            'exams' => TestPrepExam::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Save the page copy and every exam's text.
     */
    public function update(UpdateTestPrepRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $settings = TestPrepSetting::current();
        $settings->fill([
            'eyebrow' => $this->nullableString($data['eyebrow'] ?? null),
            'hero_title' => $this->nullableString($data['hero_title'] ?? null),
            'hero_accent' => $this->nullableString($data['hero_accent'] ?? null),
            'description' => $this->nullableString($data['description'] ?? null),
            'hero_image' => $this->imageValue($request, 'hero_image_file', $data['hero_image'] ?? null),
            'intro_eyebrow' => $this->nullableString($data['intro_eyebrow'] ?? null),
            'intro' => $this->nullableString($data['intro'] ?? null),
            'disclaimer_title' => $this->nullableString($data['disclaimer_title'] ?? null),
            'disclaimer' => $this->nullableString($data['disclaimer'] ?? null),
            'cta_title' => $this->nullableString($data['cta_title'] ?? null),
            'cta_text' => $this->nullableString($data['cta_text'] ?? null),
        ]);
        $settings->save();

        $exams = TestPrepExam::query()->get()->keyBy('id');

        foreach ($data['exams'] as $index => $payload) {
            $exam = $exams->get((int) $payload['id']);

            if (! $exam) {
                continue;
            }

            $exam->update([
                'name' => trim((string) $payload['name']),
                'article' => $payload['article'],
                'short' => $this->nullableString($payload['short'] ?? null),
                'headline' => $this->nullableString($payload['headline'] ?? null),
                'image' => $this->imageValue($request, "exams.$index.image_file", $payload['image'] ?? null),
                'sort_order' => (int) ($payload['sort_order'] ?? 0),
                'status' => $payload['status'],
                'intro' => $this->paragraphs($payload['intro'] ?? null),
                'stats' => $this->stats($payload['stats'] ?? null),
                'sections' => $this->sections($payload['sections'] ?? []),
            ]);
        }

        return redirect()->route('admin.test-preparation.edit')
            ->with('status', 'Test preparation content updated.');
    }

    /**
     * Prefer a newly uploaded image, otherwise keep the submitted URL.
     */
    private function imageValue(Request $request, string $fileField, ?string $current): ?string
    {
        $file = $request->file($fileField);

        if ($file instanceof UploadedFile) {
            return $this->storeUpload($file);
        }

        return $this->nullableString($current);
    }

    /**
     * Store an uploaded image on the public disk and return its full URL.
     */
    private function storeUpload(UploadedFile $file): string
    {
        $path = Storage::disk('public')->putFile('uploads/test-preparation', $file);

        return url(Storage::disk('public')->url((string) $path));
    }

    private function nullableString(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * Split a textarea into paragraphs on blank lines.
     *
     * @return list<string>
     */
    private function paragraphs(?string $value): array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return [];
        }

        $paragraphs = preg_split('/\R{2,}/u', $value) ?: [];

        return array_values(array_filter(array_map('trim', $paragraphs), fn (string $paragraph) => $paragraph !== ''));
    }

    /**
     * Split a textarea into one entry per line.
     *
     * @return list<string>
     */
    private function lines(?string $value): array
    {
        $value = trim((string) $value);

        if ($value === '') {
            return [];
        }

        $lines = preg_split('/\R/u', $value) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line) => $line !== ''));
    }

    /**
     * Parse "Label | Value" lines into the stats structure used by the page.
     *
     * @return list<array{label: string, value: string}>
     */
    private function stats(?string $value): array
    {
        $stats = [];

        foreach ($this->lines($value) as $line) {
            [$label, $statValue] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

            if ($label === '') {
                continue;
            }

            $stats[] = ['label' => $label, 'value' => $statValue];
        }

        return $stats;
    }

    /**
     * Rebuild the section list from the friendly textarea fields.
     *
     * @param  array<int|string, array<string, mixed>>  $sections
     * @return list<array<string, mixed>>
     */
    private function sections(array $sections): array
    {
        $result = [];

        foreach ($sections as $section) {
            $title = trim((string) ($section['title'] ?? ''));

            if ($title === '') {
                continue;
            }

            $item = ['title' => $title];

            $paragraphs = $this->paragraphs($section['paragraphs'] ?? null);
            if ($paragraphs !== []) {
                $item['paragraphs'] = $paragraphs;
            }

            $bullets = $this->lines($section['bullets'] ?? null);
            if ($bullets !== []) {
                $item['bullets'] = $bullets;
            }

            $table = $this->table(
                $section['table_columns'] ?? null,
                $section['table_rows'] ?? null,
                $section['table_caption'] ?? null,
            );

            if ($table !== null) {
                $item['table'] = $table;
            }

            $notes = $this->lines($section['notes'] ?? null);
            if ($notes !== []) {
                $item['notes'] = $notes;
            }

            $result[] = $item;
        }

        return $result;
    }

    /**
     * Build a table from "Column | Column" and one row per line.
     *
     * @return array{columns: list<string>, rows: list<list<string>>, caption?: string}|null
     */
    private function table(?string $columnsText, ?string $rowsText, ?string $caption): ?array
    {
        $columnsLine = $this->lines($columnsText)[0] ?? '';
        $columns = array_values(array_filter(array_map('trim', explode('|', $columnsLine)), fn (string $cell) => $cell !== ''));

        $rows = [];
        foreach ($this->lines($rowsText) as $line) {
            $cells = array_map('trim', explode('|', $line));

            if (array_filter($cells, fn (string $cell) => $cell !== '') === []) {
                continue;
            }

            $rows[] = array_values($cells);
        }

        if ($columns === [] && $rows === []) {
            return null;
        }

        $table = [
            'columns' => $columns,
            'rows' => $rows,
        ];

        $caption = trim((string) $caption);
        if ($caption !== '') {
            $table['caption'] = $caption;
        }

        return $table;
    }
}
