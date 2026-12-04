<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreUniversityRequest extends ApiFormRequest
{
    /**
     * @return list<string>
     */
    protected function jsonInputFields(): array
    {
        return ['levels', 'fields', 'programs', 'admission', 'gallery'];
    }

    /**
     * @return list<string>
     */
    protected function imageInputFields(): array
    {
        return ['image'];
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
            'destination_id' => ['required', 'integer', 'exists:destinations,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:universities,slug'],
            'country' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10'],
            'city' => ['required', 'string', 'max:100'],
            'university_type' => ['required', 'string', 'in:Public,Private'],
            // Images are rendered with an <img src>, so restrict them to web URLs.
            'image' => ['required', 'url:http,https', 'max:2048'],
            'image_caption' => ['nullable', 'string', 'max:255'],
            'overview' => ['nullable', 'string', 'max:5000'],
            'levels' => ['nullable', 'array', 'max:20'],
            'fields' => ['nullable', 'array', 'max:20'],
            'programs' => ['nullable', 'array', 'max:50'],
            'tuition_fee' => ['nullable', 'string', 'max:255'],
            'admission' => ['nullable', 'array', 'max:20'],
            'location' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array', 'max:50'],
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

        foreach (['levels', 'fields', 'programs', 'admission', 'gallery'] as $key) {
            $data[$key] = $this->input($key) ?? [];
        }

        return $data;
    }
}
