<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'provider', 'country', 'study_level', 'subject', 'min_grade_percentage', 'eligibility', 'benefits', 'application_deadline', 'official_link', 'status', 'sort_order'])]
class Scholarship extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_DRAFT = 'draft';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_grade_percentage' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
