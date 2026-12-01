<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared base for API form requests.
 *
 * Laravel 13's FormRequest::validated() accepts a key/default pair, so request
 * classes expose their normalised data through payload() instead of overriding
 * that inherited method.
 */
abstract class ApiFormRequest extends FormRequest
{
    use NormalizesAdminInput;

    /**
     * Return the validated data exactly as the controllers expect it.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        return $this->validated();
    }
}
