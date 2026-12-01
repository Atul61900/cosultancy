<?php

namespace App\Models;

use Database\Factories\UniversityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'destination_id',
    'name',
    'slug',
    'country',
    'code',
    'city',
    'university_type',
    'image',
    'image_caption',
    'overview',
    'levels',
    'fields',
    'programs',
    'tuition_fee',
    'admission',
    'location',
    'gallery',
    'status',
])]
class University extends Model
{
    /** @use HasFactory<UniversityFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'levels' => 'array',
            'fields' => 'array',
            'programs' => 'array',
            'admission' => 'array',
            'gallery' => 'array',
        ];
    }

    /**
     * Destination this university belongs to.
     *
     * @return BelongsTo<Destination, $this>
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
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
