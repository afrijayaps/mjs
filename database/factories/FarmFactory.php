<?php

namespace Database\Factories;

use App\Models\Plasma;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Farm>
 */
class FarmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plasma_id' => Plasma::factory(),
            'name' => 'Farm '.fake()->city(),
            'address' => fake()->address(),
            'location' => fake()->city(),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
