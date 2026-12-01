<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreDocumentRequirementRequest extends ApiFormRequest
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
            'country' => ['required', 'string', 'max:100'],
            'study_level' => ['required', 'string', 'max:50'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*.name' => ['required', 'string', 'max:255'],
            'documents.*.description' => ['nullable', 'string', 'max:1000'],
            'documents.*.required' => ['nullable', 'boolean'],
            'status' => ['required', 'string', 'in:active,draft'],
        ];
    }
}
