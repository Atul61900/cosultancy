<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends StoreUserRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['email'] = [
            'required',
            'string',
            'email:filter',
            'max:255',
            Rule::unique('users', 'email')->ignore($this->route('user')),
        ];
        $rules['password'] = ['nullable', 'string', 'min:8', Password::default()];

        return $rules;
    }
}
