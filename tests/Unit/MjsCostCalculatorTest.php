<?php

namespace Tests\Unit;

use App\Services\MjsCostCalculator;
use PHPUnit\Framework\TestCase;

class MjsCostCalculatorTest extends TestCase
{
    public function test_it_calculates_inti_example_from_business_document(): void
    {
        $calculator = new MjsCostCalculator();

        $result = $calculator->calculate([
            'harga_doc_per_ekor' => 1700,
            'harga_pakan_starter_per_kg' => 8300,
            'harga_pakan_finisher_per_kg' => 8100,
            'fcr_estimasi' => 2.5,
            'ovk_per_kg' => 500,
            'operasional_per_kg' => 2000,
            'faktor_doc_per_kg' => 0.9,
        ]);

        $this->assertEqualsWithDelta(8200.0, $result['rata_rata_harga_pakan'], 0.0001);
        $this->assertEqualsWithDelta(20500.0, $result['hpp'], 0.0001);
        $this->assertEqualsWithDelta(1530.0, $result['doc_per_kg'], 0.0001);
        $this->assertEqualsWithDelta(22030.0, $result['bep_dasar_per_kg'], 0.0001);
        $this->assertEqualsWithDelta(24530.0, $result['bep_total_per_kg'], 0.0001);
    }

    public function test_it_compares_inti_and_plasma_cost_gap(): void
    {
        $calculator = new MjsCostCalculator();

        $gap = $calculator->compare(
            [
                'harga_doc_per_ekor' => 1700,
                'harga_pakan_starter_per_kg' => 8300,
                'harga_pakan_finisher_per_kg' => 8100,
                'fcr_estimasi' => 2.5,
                'ovk_per_kg' => 500,
                'operasional_per_kg' => 2000,
                'faktor_doc_per_kg' => 0.9,
            ],
            [
                'harga_doc_per_ekor' => 2700,
                'harga_pakan_starter_per_kg' => 9300,
                'harga_pakan_finisher_per_kg' => 9100,
                'fcr_estimasi' => 2.5,
                'ovk_per_kg' => 600,
                'operasional_per_kg' => 2000,
                'faktor_doc_per_kg' => 0.9,
            ]
        );

        $this->assertEqualsWithDelta(2500.0, $gap['selisih_hpp'], 0.0001);
        $this->assertEqualsWithDelta(3400.0, $gap['selisih_bep_dasar'], 0.0001);
        $this->assertEqualsWithDelta(3500.0, $gap['selisih_bep_total'], 0.0001);
    }
}
