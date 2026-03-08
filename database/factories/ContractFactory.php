<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Models\Cage;
use App\Models\ContractUmbrella;
use App\Models\Farm;
use App\Models\Plasma;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contract_umbrella_id' => ContractUmbrella::factory()->state([
                'status' => ContractStatus::Active->value,
            ]),
            'plasma_id' => Plasma::factory(),
            'farm_id' => fn (array $attributes) => Farm::factory()->create([
                'plasma_id' => $attributes['plasma_id'],
            ])->id,
            'cage_id' => fn (array $attributes) => Cage::factory()->create([
                'farm_id' => $attributes['farm_id'],
            ])->id,
            'contract_number' => 'CTR-'.strtoupper(Str::random(8)),
            'contract_date' => fake()->date(),
            'plasma_name_snapshot' => fn (array $attributes) => Plasma::query()->findOrFail($attributes['plasma_id'])->name,
            'farm_name_snapshot' => fn (array $attributes) => Farm::query()->findOrFail($attributes['farm_id'])->name,
            'cage_name_snapshot' => fn (array $attributes) => Cage::query()->findOrFail($attributes['cage_id'])->name,
            'status' => ContractStatus::Draft->value,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
