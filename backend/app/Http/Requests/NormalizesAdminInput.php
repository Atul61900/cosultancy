<?php

namespace App\Http\Requests;

/**
 * Normalises multipart admin form input before validation runs.
 */
trait NormalizesAdminInput
{
    /**
     * Prepare uploaded images and JSON text fields for validation.
     */
    protected function prepareForValidation(): void
    {
        AdminInputProcessor::normalizeRequest($this, $this->jsonInputFields(), $this->imageInputFields());
    }

    /**
     * Fields that may arrive as JSON text from an HTML form.
     *
     * @return list<string>
     */
    protected function jsonInputFields(): array
    {
        return [];
    }

    /**
     * Image fields that may arrive as uploaded files.
     *
     * @return list<string>
     */
    protected function imageInputFields(): array
    {
        return [];
    }
}
