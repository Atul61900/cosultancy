<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class StoreDocumentRequest extends ApiFormRequest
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
            'document_name' => ['required', 'string', 'max:255'],
            // Validate both the detected MIME type and the file extension so a
            // renamed executable cannot be smuggled in as a document.
            'file' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png,doc,docx',
                'extensions:pdf,jpg,jpeg,png,doc,docx',
                'max:5120',
            ],
        ];
    }

    public function payload(): array
    {
        /** @var UploadedFile $file */
        $file = $this->file('file');

        return [
            'country' => $this->string('country')->toString(),
            'study_level' => $this->string('study_level')->toString(),
            'document_name' => $this->string('document_name')->toString(),
            'file' => $file,
        ];
    }
}
