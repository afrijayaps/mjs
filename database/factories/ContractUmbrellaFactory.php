<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContractUmbrella>
 */
class ContractUmbrellaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'umbrella_number' => 'UMB-'.strtoupper(Str::random(8)),
            'title' => 'Kontrak Payung '.fake()->words(2, true),
            'contract_date' => fake()->date(),
            'status' => ContractStatus::Draft->value,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
