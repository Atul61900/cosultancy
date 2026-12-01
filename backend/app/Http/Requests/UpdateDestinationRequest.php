<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateDestinationRequest extends StoreDestinationRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['slug'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('destinations', 'slug')->ignore($this->route('destination')),
        ];

        return $rules;
    }
}
