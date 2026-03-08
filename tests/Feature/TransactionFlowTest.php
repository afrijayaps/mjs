<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\SideType;
use App\Models\Cage;
use App\Models\CheckIn;
use App\Models\Contract;
use App\Models\ContractCostParameter;
use App\Models\ContractUmbrella;
use App\Models\Farm;
use App\Models\Plasma;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class TransactionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_can_have_many_check_ins(): void
    {
        $plasma = Plasma::factory()->create();
        $farm = Farm::factory()->create(['plasma_id' => $plasma->id]);
        $cage = Cage::factory()->create(['farm_id' => $farm->id]);
        $umbrella = ContractUmbrella::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        $contract = Contract::query()->create([
            'contract_umbrella_id' => $umbrella->id,
            'contract_number' => 'CTR-MULTI-0001',
            'contract_date' => now()->toDateString(),
            'plasma_id' => $plasma->id,
            'farm_id' => $farm->id,
            'cage_id' => $cage->id,
            'status' => ContractStatus::Active->value,
        ]);

        $checkInA = CheckIn::factory()->create([
            'contract_id' => $contract->id,
        ]);

        $checkInB = CheckIn::factory()->create([
            'contract_id' => $contract->id,
        ]);

        $contract->refresh();

        $this->assertSame($contract->id, $checkInA->contract_id);
        $this->assertSame($contract->id, $checkInB->contract_id);
        $this->assertSame(2, $contract->checkIns()->count());
    }

    public function test_check_in_fails_when_contract_status_is_not_active(): void
    {
        $statuses = [
            ContractStatus::Draft->value,
            ContractStatus::Closed->value,
            ContractStatus::Canceled->value,
        ];

        foreach ($statuses as $status) {
            $contract = Contract::factory()->create([
                'status' => $status,
            ]);

            try {
                CheckIn::query()->create([
                    'contract_id' => $contract->id,
                    'check_in_date' => now()->toDateString(),
                    'initial_population' => 5000,
                ]);

                $this->fail(sprintf('Check-In should fail for contract status "%s".', $status));
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('contract_id', $exception->errors());
            }
        }
    }

    public function test_check_in_requires_existing_contract_id(): void
    {
        $this->expectException(ValidationException::class);

        CheckIn::query()->create([
            'contract_id' => 999999,
            'check_in_date' => now()->toDateString(),
            'initial_population' => 5000,
        ]);
    }

    public function test_check_in_uses_contract_snapshot_ids_automatically(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        $checkIn = CheckIn::query()->create([
            'contract_id' => $contract->id,
            'check_in_date' => now()->toDateString(),
            'plasma_id' => 999999,
            'farm_id' => 999999,
            'cage_id' => 999999,
            'initial_population' => 7000,
        ]);

        $checkIn->refresh();

        $this->assertSame($contract->plasma_id, $checkIn->plasma_id);
        $this->assertSame($contract->farm_id, $checkIn->farm_id);
        $this->assertSame($contract->cage_id, $checkIn->cage_id);
    }

    public function test_contract_number_must_be_unique(): void
    {
        Contract::factory()->create(['contract_number' => 'CTR-UNIQ-0001']);

        $this->expectException(QueryException::class);

        Contract::factory()->create(['contract_number' => 'CTR-UNIQ-0001']);
    }

    public function test_contract_identity_fields_cannot_be_changed_after_it_has_check_ins(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
            'contract_number' => 'CTR-LOCK-0001',
        ]);

        CheckIn::factory()->create([
            'contract_id' => $contract->id,
        ]);

        $this->expectException(ValidationException::class);

        $contract->update([
            'contract_number' => 'CTR-LOCK-0002',
        ]);
    }

    public function test_contract_cost_parameter_is_calculated_automatically(): void
    {
        $contract = Contract::factory()->create();

        $parameter = ContractCostParameter::query()->create([
            'contract_id' => $contract->id,
            'side_type' => SideType::Inti->value,
            'harga_doc_per_ekor' => 1700,
            'harga_pakan_starter_per_kg' => 8300,
            'harga_pakan_finisher_per_kg' => 8100,
            'fcr_estimasi' => 2.5,
            'ovk_per_kg' => 500,
            'operasional_per_kg' => 2000,
            'faktor_doc_per_kg' => 0.9,
        ]);

        $parameter->refresh();

        $this->assertEqualsWithDelta(8200.0, (float) $parameter->rata_rata_harga_pakan, 0.0001);
        $this->assertEqualsWithDelta(20500.0, (float) $parameter->hpp, 0.0001);
        $this->assertEqualsWithDelta(1530.0, (float) $parameter->doc_per_kg, 0.0001);
        $this->assertEqualsWithDelta(22030.0, (float) $parameter->bep_dasar_per_kg, 0.0001);
        $this->assertEqualsWithDelta(24530.0, (float) $parameter->bep_total_per_kg, 0.0001);
    }
}
