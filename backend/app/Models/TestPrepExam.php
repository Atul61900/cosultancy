<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'name',
    'article',
    'short',
    'headline',
    'image',
    'intro',
    'stats',
    'sections',
    'sort_order',
    'status',
])]
class TestPrepExam extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'intro' => 'array',
            'stats' => 'array',
            'sections' => 'array',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active records.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
