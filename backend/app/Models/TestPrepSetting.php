<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'eyebrow',
    'hero_title',
    'hero_accent',
    'description',
    'hero_image',
    'intro_eyebrow',
    'intro',
    'disclaimer_title',
    'disclaimer',
    'cta_title',
    'cta_text',
])]
class TestPrepSetting extends Model
{
    /**
     * The single settings row, or sensible defaults before the first save.
     */
    public static function current(): self
    {
        return static::query()->orderBy('id')->first() ?? new static([
            'eyebrow' => 'Test preparation',
            'hero_title' => 'Prepare with ',
            'hero_accent' => 'Confidence.',
            'description' => 'IELTS, TOEFL, GMAT, GRE and SAT classes at EduCity, taught by internationally certified teachers.',
            'hero_image' => 'https://images.pexels.com/photos/8199178/pexels-photo-8199178.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=900',
            'intro_eyebrow' => 'Classes that fit your goals',
            'intro' => 'Prepare for the English-language and admission tests your university asks for. IELTS, TOEFL, GMAT, GRE and SAT classes are taught by internationally certified teachers who know the content of each test and how to help test takers aim for higher scores.',
            'disclaimer_title' => 'Please note',
            'disclaimer' => 'Test formats, section timings, fees and dates are indicative and change from time to time. Always confirm current details with British Council, ETS, GMAC or the College Board before you register.',
            'cta_title' => "Let's plan your test preparation.",
            'cta_text' => 'Tell us which test you need and the score you are aiming for, and we will recommend a study plan and class schedule.',
        ]);
    }
}
