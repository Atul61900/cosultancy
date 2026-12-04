<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreServiceRequest extends ApiFormRequest
{
    /**
     * @return list<string>
     */
    protected function jsonInputFields(): array
    {
        return ['benefits', 'steps'];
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
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:services,slug'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'intro' => ['nullable', 'string', 'max:5000'],
            'benefits' => ['nullable', 'array', 'max:50'],
            'steps' => ['nullable', 'array', 'max:50'],
            // Images are rendered with an <img src>, so restrict them to web URLs.
            'image' => ['required', 'url:http,https', 'max:2048'],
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

        foreach (['benefits', 'steps'] as $key) {
            $data[$key] = $this->input($key) ?? [];
        }

        return $data;
    }
}
