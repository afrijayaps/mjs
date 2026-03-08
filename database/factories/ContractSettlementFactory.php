<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContractSettlement>
 */
class ContractSettlementFactory extends Factory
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
            'settlement_date' => fake()->date(),
            'total_harvest_kg' => 0,
            'total_net_revenue' => 0,
            'bep_plasma_per_kg' => 0,
            'estimated_cost_plasma' => 0,
            'payable_to_plasma' => 0,
            'plasma_debt_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_amount' => 0,
            'paid_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
