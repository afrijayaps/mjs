<?php

namespace Database\Factories;

use App\Models\Farm;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cage>
 */
class CageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'farm_id' => Farm::factory(),
            'code' => 'KDG-'.strtoupper(Str::random(6)),
            'name' => 'Kandang '.fake()->randomNumber(2),
            'capacity' => fake()->numberBetween(1000, 20000),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
