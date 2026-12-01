<?php

namespace App\Models;

use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'slug',
    'country_code',
    'region',
    'tagline',
    'summary',
    'description',
    'image',
    'hero_image',
    'image_alt',
    'fields',
    'intro',
    'why',
    'admission',
    'student_life',
    'quick_facts',
    'tuition_fees',
    'living_expenses',
    'language_requirements',
    'cities',
    'faqs',
    'status',
])]
class Destination extends Model
{
    /** @use HasFactory<DestinationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'intro' => 'array',
            'why' => 'array',
            'admission' => 'array',
            'student_life' => 'array',
            'quick_facts' => 'array',
            'cities' => 'array',
            'faqs' => 'array',
        ];
    }

    /**
     * Universities located in this destination.
     *
     * @return HasMany<University, $this>
     */
    public function universities(): HasMany
    {
        return $this->hasMany(University::class);
    }

    /**
     * Courses available in this destination.
     *
     * @return BelongsToMany<Course, $this>
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_destination');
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
