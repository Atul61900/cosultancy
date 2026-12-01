<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'short_description' => $this->faker->sentence(10),
            'description' => $this->faker->paragraphs(2, true),
            'intro' => $this->faker->paragraph(),
            'benefits' => [$this->faker->sentence()],
            'steps' => [$this->faker->sentence()],
            'image' => 'https://images.pexels.com/photos/3184666/pexels-photo-3184666.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=800',
            'status' => 'active',
        ];
    }
}
