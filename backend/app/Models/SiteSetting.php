<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'short_name',
    'tagline',
    'description',
    'email',
    'phone',
    'mobile',
    'website',
    'address',
    'address_note',
    'opening_status',
    'rating_label',
    'hours',
    'social',
])]
class SiteSetting extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hours' => 'array',
            'social' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->orderBy('id')->first() ?? new static([
            'name' => 'EDUCITY',
            'short_name' => 'EduCity',
            'tagline' => 'International Education Pvt. Ltd.',
            'description' => 'Education and career consultancy providing abroad study and career guidance services to students.',
            'email' => 'info@educity.com.np',
            'phone' => '01-5315603',
            'mobile' => null,
            'website' => 'educity.com.np',
            'address' => 'Bagbazar, Kathmandu, Nepal',
            'address_note' => null,
            'opening_status' => 'Open now',
            'rating_label' => 'Not yet rated (0 reviews)',
            'hours' => [['days' => 'Sunday – Friday', 'time' => '9:30 AM – 5:30 PM'], ['days' => 'Saturday', 'time' => 'Closed']],
            'social' => [],
        ]);
    }
}
