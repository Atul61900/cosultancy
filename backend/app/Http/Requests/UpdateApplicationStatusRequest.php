<?php

namespace App\Http\Requests;

use App\Models\Application;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateApplicationStatusRequest extends ApiFormRequest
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
            'status' => ['required', 'string', 'in:'.implode(',', Application::statuses())],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function payload(): array
    {
        return [
            'status' => $this->string('status')->toString(),
            'admin_notes' => $this->input('admin_notes'),
        ];
    }
}
