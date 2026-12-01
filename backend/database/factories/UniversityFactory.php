<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\University;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<University>
 */
class UniversityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'University of '.$this->faker->unique()->city();

        return [
            'destination_id' => Destination::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'country' => $this->faker->country(),
            'code' => strtolower($this->faker->countryCode()),
            'city' => $this->faker->city(),
            'university_type' => $this->faker->randomElement(['Public', 'Private']),
            'image' => 'https://images.pexels.com/photos/207692/pexels-photo-207692.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=900',
            'image_caption' => null,
            'overview' => $this->faker->paragraphs(2, true),
            'levels' => ["Bachelor's", "Master's"],
            'fields' => ['Business & Management'],
            'programs' => [$this->faker->words(4, true)],
            'admission' => [$this->faker->sentence()],
            'location' => $this->faker->city(),
            'gallery' => [],
            'status' => 'active',
        ];
    }
}
