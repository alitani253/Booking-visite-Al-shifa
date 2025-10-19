<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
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
            'visitor_name' => fake()->name(),
            'visitor_email' => fake()->unique()->safeEmail(),
            'visitor_phone' => fake()->phoneNumber(),
            'job_function' => 'Dev',
            'time_slot_id' => 1,
            'visit_date'          => '2025-10-20',
            'status'              => 'pending',
            'confirmation_code' => fake()->unique()->regexify('ALSHIFA-[A-Z0-9]{8}'),
            'language'            => 'fr',
        ];
    }
}
