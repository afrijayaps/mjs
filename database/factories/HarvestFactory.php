<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Models\Bakul;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Harvest>
 */
class HarvestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory()->state([
                'status' => ContractStatus::Active->value,
            ]),
            'bakul_id' => Bakul::factory(),
            'harvest_date' => fake()->date(),
            'quantity_ekor' => fake()->numberBetween(1000, 20000),
            'total_weight_kg' => fake()->randomFloat(2, 1000, 40000),
            'avg_weight_kg' => 0,
            'price_per_kg' => fake()->randomFloat(2, 10000, 30000),
            'gross_amount' => 0,
            'deduction_amount' => fake()->randomFloat(2, 0, 3000000),
            'net_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
