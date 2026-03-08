<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Enums\SideType;
use App\Models\Cage;
use App\Models\CheckIn;
use App\Models\Contract;
use App\Models\ContractCostParameter;
use App\Models\ContractUmbrella;
use App\Models\ContractUmbrellaCostParameter;
use App\Models\Farm;
use App\Models\Plasma;
use App\Services\ContractChildGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ContractHybridModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_hybrid_migration_backfills_legacy_contract_and_copies_cost_parameters(): void
    {
        $migrationPath = database_path('migrations/2026_03_08_040000_rework_hybrid_contract_umbrellas.php');

        Artisan::call('migrate:rollback', [
            '--path' => $migrationPath,
            '--realpath' => true,
        ]);

        $plasma = Plasma::factory()->create();
        $farm = Farm::factory()->create(['plasma_id' => $plasma->id]);
        $cage = Cage::factory()->create(['farm_id' => $farm->id]);

        $now = now();

        $contractId = DB::table('contracts')->insertGetId([
            'contract_number' => 'CTR-BF-0001',
            'contract_date' => $now->toDateString(),
            'plasma_id' => $plasma->id,
            'farm_id' => $farm->id,
            'cage_id' => $cage->id,
            'plasma_name_snapshot' => $plasma->name,
            'farm_name_snapshot' => $farm->name,
            'cage_name_snapshot' => $cage->name,
            'status' => ContractStatus::Active->value,
            'notes' => 'Legacy contract',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('contract_cost_parameters')->insert([
            [
                'contract_id' => $contractId,
                'side_type' => SideType::Inti->value,
                'harga_doc_per_ekor' => 1700,
                'harga_pakan_starter_per_kg' => 8300,
                'harga_pakan_finisher_per_kg' => 8100,
                'fcr_estimasi' => 2.5,
                'ovk_per_kg' => 500,
                'operasional_per_kg' => 2000,
                'faktor_doc_per_kg' => 0.9,
                'rata_rata_harga_pakan' => 8200,
                'hpp' => 20500,
                'doc_per_kg' => 1530,
                'bep_dasar_per_kg' => 22030,
                'bep_total_per_kg' => 24530,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'contract_id' => $contractId,
                'side_type' => SideType::Plasma->value,
                'harga_doc_per_ekor' => 1800,
                'harga_pakan_starter_per_kg' => 8400,
                'harga_pakan_finisher_per_kg' => 8200,
                'fcr_estimasi' => 2.4,
                'ovk_per_kg' => 550,
                'operasional_per_kg' => 1900,
                'faktor_doc_per_kg' => 0.95,
                'rata_rata_harga_pakan' => 8300,
                'hpp' => 19920,
                'doc_per_kg' => 1710,
                'bep_dasar_per_kg' => 21630,
                'bep_total_per_kg' => 24030,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Artisan::call('migrate', [
            '--path' => $migrationPath,
            '--realpath' => true,
        ]);

        $contract = DB::table('contracts')->where('id', $contractId)->first();

        $this->assertNotNull($contract);
        $this->assertNotNull($contract->contract_umbrella_id);

        $this->assertDatabaseHas('contract_umbrellas', [
            'id' => $contract->contract_umbrella_id,
            'umbrella_number' => 'UMB-BF-000001',
            'title' => 'Backfill CTR-BF-0001',
        ]);

        $this->assertDatabaseCount('contract_umbrella_cost_parameters', 2);
        $this->assertDatabaseHas('contract_umbrella_cost_parameters', [
            'contract_umbrella_id' => $contract->contract_umbrella_id,
            'side_type' => SideType::Inti->value,
        ]);
        $this->assertDatabaseHas('contract_umbrella_cost_parameters', [
            'contract_umbrella_id' => $contract->contract_umbrella_id,
            'side_type' => SideType::Plasma->value,
        ]);
    }

    public function test_umbrella_can_have_many_child_contracts(): void
    {
        $umbrella = ContractUmbrella::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        $contractA = Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'status' => ContractStatus::Active->value,
        ]);

        $contractB = Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'status' => ContractStatus::Draft->value,
        ]);

        $umbrella->refresh();

        $this->assertTrue($umbrella->contracts->contains('id', $contractA->id));
        $this->assertTrue($umbrella->contracts->contains('id', $contractB->id));
        $this->assertSame(2, $umbrella->contracts()->count());
    }

    public function test_active_child_contract_requires_active_umbrella(): void
    {
        $umbrella = ContractUmbrella::factory()->create([
            'status' => ContractStatus::Draft->value,
        ]);

        $this->expectException(ValidationException::class);

        Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'status' => ContractStatus::Active->value,
        ]);
    }

    public function test_only_one_active_child_contract_allowed_for_same_umbrella_and_location(): void
    {
        $umbrella = ContractUmbrella::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);
        $plasma = Plasma::factory()->create();
        $farm = Farm::factory()->create(['plasma_id' => $plasma->id]);
        $cage = Cage::factory()->create(['farm_id' => $farm->id]);

        Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'plasma_id' => $plasma->id,
            'farm_id' => $farm->id,
            'cage_id' => $cage->id,
            'status' => ContractStatus::Active->value,
        ]);

        $this->expectException(ValidationException::class);

        Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'plasma_id' => $plasma->id,
            'farm_id' => $farm->id,
            'cage_id' => $cage->id,
            'status' => ContractStatus::Active->value,
        ]);
    }

    public function test_check_in_rejects_when_umbrella_is_no_longer_active(): void
    {
        $umbrella = ContractUmbrella::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);

        $contract = Contract::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'status' => ContractStatus::Active->value,
        ]);

        $umbrella->update([
            'status' => ContractStatus::Closed->value,
        ]);

        $this->expectException(ValidationException::class);

        CheckIn::query()->create([
            'contract_id' => $contract->id,
            'check_in_date' => now()->toDateString(),
            'initial_population' => 5000,
        ]);
    }

    public function test_bulk_generator_creates_child_contracts_and_copies_umbrella_cost_parameters(): void
    {
        $umbrella = ContractUmbrella::factory()->create([
            'umbrella_number' => 'UMB-HYB-0001',
            'status' => ContractStatus::Active->value,
        ]);

        ContractUmbrellaCostParameter::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'side_type' => SideType::Inti->value,
            'harga_doc_per_ekor' => 1700,
        ]);

        ContractUmbrellaCostParameter::factory()->create([
            'contract_umbrella_id' => $umbrella->id,
            'side_type' => SideType::Plasma->value,
            'harga_doc_per_ekor' => 1800,
        ]);

        $plasmaA = Plasma::factory()->create();
        $farmA = Farm::factory()->create(['plasma_id' => $plasmaA->id]);
        $cageA = Cage::factory()->create(['farm_id' => $farmA->id]);

        $plasmaB = Plasma::factory()->create();
        $farmB = Farm::factory()->create(['plasma_id' => $plasmaB->id]);
        $cageB = Cage::factory()->create(['farm_id' => $farmB->id]);

        $generated = app(ContractChildGenerator::class)->generate($umbrella, [
            [
                'plasma_id' => $plasmaA->id,
                'farm_id' => $farmA->id,
                'cage_id' => $cageA->id,
                'contract_number' => 'CTR-EDIT-0001',
                'contract_date' => now()->toDateString(),
                'status' => ContractStatus::Active->value,
            ],
            [
                'plasma_id' => $plasmaB->id,
                'farm_id' => $farmB->id,
                'cage_id' => $cageB->id,
                'contract_number' => '',
                'contract_date' => now()->toDateString(),
                'status' => ContractStatus::Active->value,
            ],
        ]);

        $this->assertCount(2, $generated);

        $this->assertDatabaseHas('contracts', [
            'contract_number' => 'CTR-EDIT-0001',
            'contract_umbrella_id' => $umbrella->id,
        ]);

        $autoNumberContract = Contract::query()
            ->where('contract_umbrella_id', $umbrella->id)
            ->where('contract_number', 'like', 'UMB-HYB-0001-%')
            ->first();

        $this->assertNotNull($autoNumberContract);

        foreach ($generated as $contract) {
            $this->assertSame(2, ContractCostParameter::query()->where('contract_id', $contract->id)->count());
            $this->assertDatabaseHas('contract_cost_parameters', [
                'contract_id' => $contract->id,
                'side_type' => SideType::Inti->value,
                'harga_doc_per_ekor' => 1700.0,
            ]);
            $this->assertDatabaseHas('contract_cost_parameters', [
                'contract_id' => $contract->id,
                'side_type' => SideType::Plasma->value,
                'harga_doc_per_ekor' => 1800.0,
            ]);
        }
    }
}
