<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreDestinationRequest extends ApiFormRequest
{
    /**
     * @return list<string>
     */
    protected function jsonInputFields(): array
    {
        return ['fields', 'intro', 'why', 'admission', 'student_life', 'quick_facts', 'cities', 'faqs'];
    }

    /**
     * @return list<string>
     */
    protected function imageInputFields(): array
    {
        return ['image', 'hero_image'];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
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
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:destinations,slug'],
            'country_code' => ['required', 'string', 'max:10'],
            'region' => ['required', 'string', 'max:40'],
            'tagline' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:10000'],
            // Images are rendered with an <img src>, so restrict them to web URLs.
            'image' => ['required', 'url:http,https', 'max:2048'],
            'hero_image' => ['required', 'url:http,https', 'max:2048'],
            'image_alt' => ['required', 'string', 'max:255'],
            'fields' => ['nullable', 'array', 'max:20'],
            'intro' => ['nullable', 'array', 'max:10'],
            'why' => ['nullable', 'array', 'max:20'],
            'admission' => ['nullable', 'array', 'max:20'],
            'student_life' => ['nullable', 'array', 'max:5'],
            'quick_facts' => ['nullable', 'array', 'max:20'],
            'tuition_fees' => ['nullable', 'string', 'max:255'],
            'living_expenses' => ['nullable', 'string', 'max:255'],
            'language_requirements' => ['nullable', 'string', 'max:5000'],
            'cities' => ['nullable', 'array', 'max:30'],
            'faqs' => ['nullable', 'array', 'max:50'],
            'status' => ['required', 'string', 'in:active,draft'],
        ];
    }

    /**
     * Get the validated data.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $data = parent::validated();

        foreach (['fields', 'intro', 'why', 'admission', 'student_life', 'quick_facts', 'cities', 'faqs'] as $key) {
            $data[$key] = $this->input($key) ?? [];
        }

        return $data;
    }
}
