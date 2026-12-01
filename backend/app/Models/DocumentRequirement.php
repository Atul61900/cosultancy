<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['country', 'study_level', 'documents', 'status'])]
class DocumentRequirement extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_DRAFT = 'draft';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'documents' => 'array',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
