<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rules\Password;

class ResetPasswordRequest extends ApiFormRequest
{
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
            'token' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:filter', 'max:255'],
            'password' => ['required', 'string', 'confirmed', Password::default()],
        ];
    }

    /**
     * Get the validated data.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return [
            'token' => $this->string('token')->toString(),
            'email' => $this->string('email')->lower()->toString(),
            'password' => $this->string('password')->toString(),
        ];
    }
}
