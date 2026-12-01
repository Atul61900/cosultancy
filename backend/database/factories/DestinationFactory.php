<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->country());

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'country_code' => strtolower($this->faker->countryCode()),
            'region' => $this->faker->randomElement(['Asia', 'Europe', 'North America', 'Oceania']),
            'tagline' => $this->faker->sentence(8),
            'summary' => $this->faker->sentence(14),
            'description' => $this->faker->paragraphs(3, true),
            'image' => 'https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=1200&h=1000',
            'hero_image' => 'https://images.pexels.com/photos/258154/pexels-photo-258154.jpeg?auto=compress&cs=tinysrgb&fit=crop&w=2000&h=1000',
            'image_alt' => $name,
            'fields' => ['Business & Management'],
            'intro' => [$this->faker->paragraph()],
            'why' => [['title' => $this->faker->words(3, true), 'text' => $this->faker->sentence()]],
            'admission' => [$this->faker->sentence()],
            'student_life' => ['text' => $this->faker->sentence(), 'points' => [$this->faker->sentence()]],
            'quick_facts' => [['label' => 'Region', 'value' => 'Sample']],
            'faqs' => [['q' => 'Sample question?', 'a' => 'Sample answer.']],
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the destination is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => ['status' => 'draft']);
    }
}
