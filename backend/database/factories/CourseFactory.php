<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Bachelor of '.$this->faker->unique()->words(2, true);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'subject' => $this->faker->randomElement([
                'Business & Management',
                'Information Technology',
                'Engineering',
                'Health Sciences',
                'Hospitality & Tourism',
                'Social Sciences',
                'Arts & Design',
                'Science',
            ]),
            'study_level' => $this->faker->randomElement(['Foundation', 'Diploma', "Bachelor's", "Master's", 'PhD']),
            'summary' => $this->faker->sentence(12),
            'duration' => '3–4 years',
            'description' => $this->faker->paragraphs(2, true),
            'careers' => [$this->faker->jobTitle()],
            'modules' => [$this->faker->words(4, true)],
            'status' => 'active',
        ];
    }
}
