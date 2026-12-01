<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateDocumentStatusRequest extends ApiFormRequest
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
            'status' => ['required', 'string', 'in:'.implode(',', Document::statuses())],
            'reviewer_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function payload(): array
    {
        return [
            'status' => $this->string('status')->toString(),
            'reviewer_notes' => $this->input('reviewer_notes'),
        ];
    }
}
