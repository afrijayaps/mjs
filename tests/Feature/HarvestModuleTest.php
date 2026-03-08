<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Models\Bakul;
use App\Models\Contract;
use App\Models\Harvest;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class HarvestModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_update_soft_delete_and_restore_harvest_with_calculation_and_snapshot(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);
        $bakul = Bakul::factory()->create();

        $harvest = Harvest::query()->create([
            'contract_id' => $contract->id,
            'bakul_id' => $bakul->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 5000,
            'total_weight_kg' => 7500,
            'price_per_kg' => 20000,
            'deduction_amount' => 1000000,
            'payment_status' => PaymentStatus::Unpaid->value,
            'notes' => 'Panen awal',
        ]);

        $harvest->refresh();

        $this->assertSame($contract->plasma_id, $harvest->plasma_id);
        $this->assertSame($contract->farm_id, $harvest->farm_id);
        $this->assertSame($contract->cage_id, $harvest->cage_id);
        $this->assertEqualsWithDelta(1.5, (float) $harvest->avg_weight_kg, 0.0001);
        $this->assertEqualsWithDelta(150000000.0, (float) $harvest->gross_amount, 0.0001);
        $this->assertEqualsWithDelta(149000000.0, (float) $harvest->net_amount, 0.0001);

        $harvest->update([
            'quantity_ekor' => 5200,
            'total_weight_kg' => 7800,
            'price_per_kg' => 20500,
            'deduction_amount' => 1100000,
            'payment_status' => PaymentStatus::Paid->value,
            'paid_at' => now(),
        ]);

        $harvest->refresh();

        $this->assertEqualsWithDelta(1.5, (float) $harvest->avg_weight_kg, 0.0001);
        $this->assertEqualsWithDelta(159900000.0, (float) $harvest->gross_amount, 0.0001);
        $this->assertEqualsWithDelta(158800000.0, (float) $harvest->net_amount, 0.0001);
        $this->assertSame(PaymentStatus::Paid, $harvest->payment_status);
        $this->assertNotNull($harvest->paid_at);

        $harvest->delete();
        $this->assertSoftDeleted('harvests', ['id' => $harvest->id]);

        $harvest->restore();
        $this->assertDatabaseHas('harvests', ['id' => $harvest->id, 'deleted_at' => null]);
    }

    public function test_harvest_rejects_non_active_contract(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Draft->value,
        ]);

        $this->expectException(ValidationException::class);

        Harvest::query()->create([
            'contract_id' => $contract->id,
            'bakul_id' => Bakul::factory()->create()->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 1000,
            'total_weight_kg' => 1500,
            'price_per_kg' => 20000,
            'deduction_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);
    }

    public function test_harvest_requires_paid_at_when_status_is_paid(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        try {
            Harvest::query()->create([
                'contract_id' => $contract->id,
                'bakul_id' => Bakul::factory()->create()->id,
                'harvest_date' => now()->toDateString(),
                'quantity_ekor' => 1000,
                'total_weight_kg' => 1500,
                'price_per_kg' => 20000,
                'deduction_amount' => 0,
                'payment_status' => PaymentStatus::Paid->value,
            ]);

            $this->fail('Panen harus gagal jika payment_status paid tanpa paid_at.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('paid_at', $exception->errors());
        }
    }

    public function test_harvest_validates_numeric_limits(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);
        $bakul = Bakul::factory()->create();

        $cases = [
            ['field' => 'quantity_ekor', 'value' => 0],
            ['field' => 'total_weight_kg', 'value' => 0],
            ['field' => 'price_per_kg', 'value' => -1],
            ['field' => 'deduction_amount', 'value' => -1],
        ];

        foreach ($cases as $case) {
            $payload = [
                'contract_id' => $contract->id,
                'bakul_id' => $bakul->id,
                'harvest_date' => now()->toDateString(),
                'quantity_ekor' => 1000,
                'total_weight_kg' => 1500,
                'price_per_kg' => 20000,
                'deduction_amount' => 0,
                'payment_status' => PaymentStatus::Unpaid->value,
            ];

            $payload[$case['field']] = $case['value'];

            try {
                Harvest::query()->create($payload);
                $this->fail(sprintf('Panen harus gagal untuk field %s.', $case['field']));
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey($case['field'], $exception->errors());
            }
        }
    }

    public function test_harvest_must_reference_existing_contract_and_bakul(): void
    {
        $this->expectException(ValidationException::class);

        Harvest::query()->create([
            'contract_id' => 999999,
            'bakul_id' => Bakul::factory()->create()->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 1000,
            'total_weight_kg' => 1500,
            'price_per_kg' => 20000,
            'deduction_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);
    }

    public function test_harvest_requires_existing_bakul_id(): void
    {
        $this->expectException(QueryException::class);

        Harvest::query()->create([
            'contract_id' => Contract::factory()->create([
                'status' => ContractStatus::Active->value,
            ])->id,
            'bakul_id' => 999999,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 1000,
            'total_weight_kg' => 1500,
            'price_per_kg' => 20000,
            'deduction_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);
    }
}
