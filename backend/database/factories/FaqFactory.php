<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => $this->faker->sentence(8).'?',
            'answer' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['Consultation', 'Applications', 'Visa', 'Services']),
            'sort_order' => 0,
            'status' => 'active',
        ];
    }
}
