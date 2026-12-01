<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreApplicationRequest extends ApiFormRequest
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
            'destination_slug' => ['nullable', 'string', 'max:100'],
            'university_slug' => ['nullable', 'string', 'max:100'],
            'course_slug' => ['nullable', 'string', 'max:100'],
            'intake' => ['nullable', 'string', 'max:100'],
            'statement' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
