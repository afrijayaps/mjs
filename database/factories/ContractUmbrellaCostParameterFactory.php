<?php

namespace Database\Factories;

use App\Enums\SideType;
use App\Models\ContractUmbrella;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContractUmbrellaCostParameter>
 */
class ContractUmbrellaCostParameterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contract_umbrella_id' => ContractUmbrella::factory(),
            'side_type' => fake()->randomElement([SideType::Inti->value, SideType::Plasma->value]),
            'harga_doc_per_ekor' => fake()->randomFloat(2, 1000, 4000),
            'harga_pakan_starter_per_kg' => fake()->randomFloat(2, 7000, 12000),
            'harga_pakan_finisher_per_kg' => fake()->randomFloat(2, 7000, 12000),
            'fcr_estimasi' => fake()->randomFloat(2, 1.6, 3.2),
            'ovk_per_kg' => fake()->randomFloat(2, 0, 1500),
            'operasional_per_kg' => fake()->randomFloat(2, 0, 3000),
            'faktor_doc_per_kg' => 0.9,
            'rata_rata_harga_pakan' => 0,
            'hpp' => 0,
            'doc_per_kg' => 0,
            'bep_dasar_per_kg' => 0,
            'bep_total_per_kg' => 0,
        ];
    }
}
