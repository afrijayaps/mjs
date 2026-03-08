<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Saprona>
 */
class SapronaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Pakan Starter', 'Pakan Finisher', 'Vitamin', 'Obat']),
            'category' => fake()->randomElement(['pakan', 'ovk', 'alat']),
            'unit' => fake()->randomElement(['kg', 'karung', 'liter', 'pcs']),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
