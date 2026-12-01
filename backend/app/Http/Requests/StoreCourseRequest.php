<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreCourseRequest extends ApiFormRequest
{
    /**
     * @return list<string>
     */
    protected function jsonInputFields(): array
    {
        return ['careers', 'modules'];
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
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug'],
            'subject' => ['required', 'string', 'max:255'],
            'study_level' => ['required', 'string', 'max:50'],
            'summary' => ['required', 'string', 'max:1000'],
            'duration' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:5000'],
            'careers' => ['nullable', 'array', 'max:50'],
            'modules' => ['nullable', 'array', 'max:100'],
            'destinations' => ['nullable', 'array', 'max:20'],
            'destinations.*' => ['integer', 'exists:destinations,id'],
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

        foreach (['careers', 'modules'] as $key) {
            $data[$key] = $this->input($key) ?? [];
        }

        return $data;
    }
}
