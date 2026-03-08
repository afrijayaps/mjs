<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\PaymentStatus;
use App\Enums\SideType;
use App\Models\Bakul;
use App\Models\Contract;
use App\Models\ContractCostParameter;
use App\Models\ContractSettlement;
use App\Models\Harvest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ContractSettlementModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_update_soft_delete_and_restore_settlement_with_calculation(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        $plasmaParameter = ContractCostParameter::query()->create([
            'contract_id' => $contract->id,
            'side_type' => SideType::Plasma->value,
            'harga_doc_per_ekor' => 1700,
            'harga_pakan_starter_per_kg' => 8300,
            'harga_pakan_finisher_per_kg' => 8100,
            'fcr_estimasi' => 2.0,
            'ovk_per_kg' => 500,
            'operasional_per_kg' => 1000,
            'faktor_doc_per_kg' => 0.9,
        ]);
        $plasmaParameter->refresh();

        $bakul = Bakul::factory()->create();

        Harvest::query()->create([
            'contract_id' => $contract->id,
            'bakul_id' => $bakul->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 5000,
            'total_weight_kg' => 7500,
            'price_per_kg' => 20000,
            'deduction_amount' => 1000000,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);

        Harvest::query()->create([
            'contract_id' => $contract->id,
            'bakul_id' => $bakul->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 4800,
            'total_weight_kg' => 7200,
            'price_per_kg' => 20500,
            'deduction_amount' => 1200000,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);

        $settlement = ContractSettlement::query()->create([
            'contract_id' => $contract->id,
            'settlement_date' => now()->toDateString(),
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_amount' => 0,
        ]);

        $settlement->refresh();

        $totalHarvestKg = (float) $contract->harvests()->sum('total_weight_kg');
        $totalNetRevenue = (float) $contract->harvests()->sum('net_amount');
        $bep = (float) $plasmaParameter->bep_total_per_kg;
        $estimatedCost = $totalHarvestKg * $bep;
        $diff = $totalNetRevenue - $estimatedCost;

        $this->assertEqualsWithDelta($totalHarvestKg, (float) $settlement->total_harvest_kg, 0.0001);
        $this->assertEqualsWithDelta($totalNetRevenue, (float) $settlement->total_net_revenue, 0.0001);
        $this->assertEqualsWithDelta($bep, (float) $settlement->bep_plasma_per_kg, 0.0001);
        $this->assertEqualsWithDelta($estimatedCost, (float) $settlement->estimated_cost_plasma, 0.0001);
        $this->assertEqualsWithDelta(max($diff, 0), (float) $settlement->payable_to_plasma, 0.0001);
        $this->assertEqualsWithDelta(max($diff * -1, 0), (float) $settlement->plasma_debt_amount, 0.0001);

        $settlement->update([
            'payment_status' => PaymentStatus::Paid->value,
            'paid_amount' => (float) $settlement->payable_to_plasma,
            'paid_at' => now(),
        ]);

        $settlement->refresh();
        $this->assertSame(PaymentStatus::Paid, $settlement->payment_status);
        $this->assertNotNull($settlement->paid_at);

        $settlement->delete();
        $this->assertSoftDeleted('contract_settlements', ['id' => $settlement->id]);

        $settlement->restore();
        $this->assertDatabaseHas('contract_settlements', ['id' => $settlement->id, 'deleted_at' => null]);
    }

    public function test_settlement_requires_harvest_data(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        try {
            ContractSettlement::query()->create([
                'contract_id' => $contract->id,
                'settlement_date' => now()->toDateString(),
                'payment_status' => PaymentStatus::Unpaid->value,
                'paid_amount' => 0,
            ]);

            $this->fail('Settlement harus gagal jika kontrak belum memiliki panen.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('contract_id', $exception->errors());
        }
    }

    public function test_settlement_paid_requires_paid_at_and_sufficient_paid_amount(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        ContractCostParameter::query()->create([
            'contract_id' => $contract->id,
            'side_type' => SideType::Plasma->value,
            'harga_doc_per_ekor' => 1000,
            'harga_pakan_starter_per_kg' => 5000,
            'harga_pakan_finisher_per_kg' => 5000,
            'fcr_estimasi' => 1.0,
            'ovk_per_kg' => 0,
            'operasional_per_kg' => 0,
            'faktor_doc_per_kg' => 0.5,
        ]);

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

        try {
            ContractSettlement::query()->create([
                'contract_id' => $contract->id,
                'settlement_date' => now()->toDateString(),
                'payment_status' => PaymentStatus::Paid->value,
                'paid_amount' => 0,
            ]);
            $this->fail('Settlement paid harus gagal jika paid_at kosong.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('paid_at', $exception->errors());
        }

        $payable = (float) ContractSettlement::query()->create([
            'contract_id' => $contract->id,
            'settlement_date' => now()->toDateString(),
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_amount' => 0,
        ])->payable_to_plasma;

        $existing = ContractSettlement::query()->where('contract_id', $contract->id)->firstOrFail();

        try {
            $existing->update([
                'payment_status' => PaymentStatus::Paid->value,
                'paid_amount' => max($payable - 1, 0),
                'paid_at' => now(),
            ]);
            $this->fail('Settlement paid harus gagal jika paid_amount kurang dari payable.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('paid_amount', $exception->errors());
        }
    }

    public function test_contract_closing_requires_settlement_payment_when_payable_positive(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        ContractCostParameter::query()->create([
            'contract_id' => $contract->id,
            'side_type' => SideType::Plasma->value,
            'harga_doc_per_ekor' => 1000,
            'harga_pakan_starter_per_kg' => 5000,
            'harga_pakan_finisher_per_kg' => 5000,
            'fcr_estimasi' => 1.0,
            'ovk_per_kg' => 0,
            'operasional_per_kg' => 0,
            'faktor_doc_per_kg' => 0.5,
        ]);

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

        try {
            $contract->update([
                'status' => ContractStatus::Closed->value,
            ]);
            $this->fail('Kontrak harus gagal ditutup jika settlement belum ada.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $settlement = ContractSettlement::query()->create([
            'contract_id' => $contract->id,
            'settlement_date' => now()->toDateString(),
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_amount' => 0,
        ]);

        try {
            $contract->update([
                'status' => ContractStatus::Closed->value,
            ]);
            $this->fail('Kontrak harus gagal ditutup jika settlement payable belum dibayar.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('status', $exception->errors());
        }

        $settlement->update([
            'payment_status' => PaymentStatus::Paid->value,
            'paid_amount' => (float) $settlement->payable_to_plasma,
            'paid_at' => now(),
        ]);

        $contract->update([
            'status' => ContractStatus::Closed->value,
        ]);

        $contract->refresh();

        $this->assertSame(ContractStatus::Closed, $contract->status);
    }

    public function test_contract_can_be_closed_when_settlement_results_in_plasma_debt(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        ContractCostParameter::query()->create([
            'contract_id' => $contract->id,
            'side_type' => SideType::Plasma->value,
            'harga_doc_per_ekor' => 8000,
            'harga_pakan_starter_per_kg' => 15000,
            'harga_pakan_finisher_per_kg' => 15000,
            'fcr_estimasi' => 2.0,
            'ovk_per_kg' => 3000,
            'operasional_per_kg' => 5000,
            'faktor_doc_per_kg' => 1.0,
        ]);

        Harvest::query()->create([
            'contract_id' => $contract->id,
            'bakul_id' => Bakul::factory()->create()->id,
            'harvest_date' => now()->toDateString(),
            'quantity_ekor' => 1000,
            'total_weight_kg' => 1500,
            'price_per_kg' => 12000,
            'deduction_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid->value,
        ]);

        $settlement = ContractSettlement::query()->create([
            'contract_id' => $contract->id,
            'settlement_date' => now()->toDateString(),
            'payment_status' => PaymentStatus::Unpaid->value,
            'paid_amount' => 0,
        ]);

        $this->assertGreaterThan(0, (float) $settlement->plasma_debt_amount);

        $contract->update([
            'status' => ContractStatus::Closed->value,
        ]);

        $contract->refresh();

        $this->assertSame(ContractStatus::Closed, $contract->status);
    }
}
