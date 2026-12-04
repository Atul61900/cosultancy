<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreTestimonialRequest extends ApiFormRequest
{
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
            'name' => ['required', 'string', 'max:255'],
            'destination' => ['nullable', 'string', 'max:100'],
            'code' => ['nullable', 'string', 'max:10'],
            'university' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:2000'],
            // Images are rendered with an <img src>, so restrict them to web URLs.
            'image' => ['required', 'url:http,https', 'max:2048'],
            'is_featured' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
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

        $data['is_featured'] = (bool) $this->input('is_featured');
        $data['sort_order'] = (int) $this->input('sort_order');

        return $data;
    }
}
