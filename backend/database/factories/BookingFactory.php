<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => '98'.$this->faker->numerify('#######'),
            'interested_country' => $this->faker->randomElement(['Australia', 'United Kingdom', 'USA', 'Canada']),
            'study_level' => $this->faker->randomElement(['Foundation', 'Diploma', "Bachelor's", "Master's"]),
            'preferred_field' => $this->faker->randomElement(['Business & Management', 'Information Technology', 'Engineering']),
            'preferred_date' => $this->faker->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'preferred_time' => $this->faker->randomElement(['10:00 AM', '11:00 AM', '1:00 PM', '3:00 PM']),
            'consultation_type' => $this->faker->randomElement(['In-person', 'Video call', 'Phone call']),
            'message' => $this->faker->sentence(),
            'status' => Booking::STATUS_PENDING,
            'admin_notes' => null,
        ];
    }

    /**
     * Indicate a guest booking without an account.
     */
    public function guest(): static
    {
        return $this->state(fn (array $attributes): array => ['user_id' => null]);
    }

    /**
     * Indicate a booking with the given status.
     */
    public function status(string $status): static
    {
        return $this->state(fn (array $attributes): array => ['status' => $status]);
    }
}
