<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FieldOfficer>
 */
class FieldOfficerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'region' => fake()->city(),
            'position' => fake()->randomElement(['Supervisor', 'Koordinator', 'Petugas']),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
