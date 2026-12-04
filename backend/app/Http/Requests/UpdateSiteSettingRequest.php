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
            'email' => ['nullable', 'string', 'email:filter', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'mobile' => ['nullable', 'string', 'max:100'],
            // The frontend prefixes a scheme to this value before using it as a
            // link, so it only has to be a plain host/path without whitespace,
            // markup or control characters.
            'website' => ['nullable', 'string', 'max:255', 'regex:/^[^\s<>"\x00-\x1F]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'address_note' => ['nullable', 'string', 'max:255'],
            'opening_status' => ['nullable', 'string', 'max:100'],
            'rating_label' => ['nullable', 'string', 'max:100'],
            'hours' => ['nullable', 'array', 'max:10'],
            'hours.*.days' => ['required_with:hours', 'string', 'max:100'],
            'hours.*.time' => ['required_with:hours', 'string', 'max:100'],
            'social' => ['nullable', 'array', 'max:10'],
            'social.*.label' => ['required_with:social', 'string', 'max:100'],
            // Social links are rendered as anchors on the public site, so only
            // web URLs are accepted. A bare "url" rule would also allow schemes
            // such as javascript:, which would turn the link into stored XSS.
            'social.*.href' => ['required_with:social', 'url:http,https', 'max:500'],
        ];
    }
}
