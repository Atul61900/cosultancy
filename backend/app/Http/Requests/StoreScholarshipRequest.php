<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreScholarshipRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'provider' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'study_level' => ['required', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:100'],
            'min_grade_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'eligibility' => ['required', 'string', 'max:5000'],
            'benefits' => ['nullable', 'string', 'max:5000'],
            'application_deadline' => ['nullable', 'string', 'max:100'],
            // The link is rendered as an anchor on the public site, so only web
            // URLs are accepted. A bare "url" rule would also allow schemes such
            // as javascript: or data:, which would turn the link into stored XSS.
            'official_link' => ['required', 'url:http,https', 'max:500'],
            'status' => ['required', 'string', 'in:active,draft'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }
}
