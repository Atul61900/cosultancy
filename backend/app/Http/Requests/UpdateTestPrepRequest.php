<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTestPrepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_accent' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            // Image values are rendered with an <img src>, so they must be web
            // URLs; javascript:/data: values are rejected.
            'hero_image' => ['nullable', 'url:http,https', 'max:500'],
            'hero_image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'intro_eyebrow' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:5000'],
            'disclaimer_title' => ['nullable', 'string', 'max:255'],
            'disclaimer' => ['nullable', 'string', 'max:5000'],
            'cta_title' => ['nullable', 'string', 'max:255'],
            'cta_text' => ['nullable', 'string', 'max:2000'],

            'exams' => ['required', 'array', 'min:1', 'max:20'],
            'exams.*.id' => ['required', 'integer', 'exists:test_prep_exams,id'],
            'exams.*.name' => ['required', 'string', 'max:100'],
            'exams.*.article' => ['required', 'string', 'in:a,an'],
            'exams.*.short' => ['nullable', 'string', 'max:500'],
            'exams.*.headline' => ['nullable', 'string', 'max:500'],
            'exams.*.image' => ['nullable', 'url:http,https', 'max:500'],
            'exams.*.image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'exams.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'exams.*.status' => ['required', 'string', 'in:active,draft'],
            'exams.*.intro' => ['nullable', 'string', 'max:20000'],
            'exams.*.stats' => ['nullable', 'string', 'max:20000'],
            'exams.*.sections' => ['nullable', 'array', 'max:30'],
            'exams.*.sections.*.title' => ['nullable', 'string', 'max:255'],
            'exams.*.sections.*.paragraphs' => ['nullable', 'string', 'max:20000'],
            'exams.*.sections.*.bullets' => ['nullable', 'string', 'max:20000'],
            'exams.*.sections.*.notes' => ['nullable', 'string', 'max:20000'],
            'exams.*.sections.*.table_columns' => ['nullable', 'string', 'max:2000'],
            'exams.*.sections.*.table_rows' => ['nullable', 'string', 'max:20000'],
            'exams.*.sections.*.table_caption' => ['nullable', 'string', 'max:500'],
        ];
    }
}
