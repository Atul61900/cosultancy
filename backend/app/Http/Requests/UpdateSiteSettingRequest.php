<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Decode JSON textarea values before validation runs.
     */
    protected function prepareForValidation(): void
    {
        foreach (['hours', 'social'] as $key) {
            $value = $this->input($key);
            if (is_string($value)) {
                $decoded = json_decode($value, true);
                $this->merge([$key => is_array($decoded) ? $decoded : null]);
            }
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'mobile' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_note' => ['nullable', 'string', 'max:255'],
            'opening_status' => ['nullable', 'string', 'max:100'],
            'rating_label' => ['nullable', 'string', 'max:100'],
            'hours' => ['nullable', 'array', 'max:10'],
            'hours.*.days' => ['required_with:hours', 'string', 'max:100'],
            'hours.*.time' => ['required_with:hours', 'string', 'max:100'],
            'social' => ['nullable', 'array', 'max:10'],
            'social.*.label' => ['required_with:social', 'string', 'max:100'],
            'social.*.href' => ['required_with:social', 'string', 'max:500'],
        ];
    }
}
