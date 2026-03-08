<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Saprona;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SapronaDistribution>
 */
class SapronaDistributionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->randomFloat(2, 10, 2000);
        $unitPrice = fake()->randomFloat(2, 1000, 15000);

        return [
            'distribution_date' => fake()->date(),
            'contract_id' => Contract::factory(),
            'saprona_id' => Saprona::factory(),
            'quantity' => $quantity,
            'unit' => fake()->randomElement(['kg', 'karung', 'liter', 'pcs']),
            'unit_price' => $unitPrice,
            'total_price' => $quantity * $unitPrice,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
