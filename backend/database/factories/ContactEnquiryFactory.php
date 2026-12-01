<?php

namespace Database\Factories;

use App\Models\ContactEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactEnquiry>
 */
class ContactEnquiryFactory extends Factory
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
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => '98'.$this->faker->numerify('#######'),
            'subject' => $this->faker->sentence(4),
            'message' => $this->faker->paragraph(),
            'status' => ContactEnquiry::STATUS_NEW,
        ];
    }
}
