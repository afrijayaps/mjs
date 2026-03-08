<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CheckIn>
 */
class CheckInFactory extends Factory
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
            'check_in_date' => fake()->date(),
            'initial_population' => fake()->numberBetween(1000, 20000),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
