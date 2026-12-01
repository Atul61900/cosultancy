<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'destination' => $this->faker->randomElement(['Australia', 'United Kingdom', 'Canada', 'USA']),
            'code' => strtolower($this->faker->countryCode()),
            'university' => 'University of '.$this->faker->city(),
            'quote' => $this->faker->paragraph(),
            'image' => 'https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=400&h=400',
            'is_featured' => false,
            'status' => 'active',
            'sort_order' => 0,
        ];
    }
}
