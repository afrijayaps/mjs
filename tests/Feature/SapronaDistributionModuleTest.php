<?php

namespace Tests\Feature;

use App\Enums\ContractStatus;
use App\Models\Contract;
use App\Models\Saprona;
use App\Models\SapronaDistribution;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SapronaDistributionModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_update_soft_delete_and_restore_saprona_distribution(): void
    {
        $contract = Contract::factory()->create([
            'status' => ContractStatus::Active->value,
        ]);
        $saprona = Saprona::factory()->create([
            'unit' => 'kg',
        ]);

        $distribution = SapronaDistribution::query()->create([
            'distribution_date' => now()->toDateString(),
            'contract_id' => $contract->id,
            'saprona_id' => $saprona->id,
            'quantity' => 100,
            'unit' => '',
            'unit_price' => 5000,
            'notes' => 'Pengiriman awal',
        ]);

        $distribution->refresh();

        $this->assertSame('kg', $distribution->unit);
        $this->assertEqualsWithDelta(500000.0, (float) $distribution->total_price, 0.0001);

        $distribution->update([
            'quantity' => 120,
            'unit_price' => 5500,
        ]);

        $distribution->refresh();

        $this->assertEqualsWithDelta(660000.0, (float) $distribution->total_price, 0.0001);

        $distribution->delete();
        $this->assertSoftDeleted('saprona_distributions', ['id' => $distribution->id]);

        $distribution->restore();
        $this->assertDatabaseHas('saprona_distributions', ['id' => $distribution->id, 'deleted_at' => null]);
    }

    public function test_distribution_must_belong_to_existing_contract(): void
    {
        $this->expectException(QueryException::class);

        SapronaDistribution::query()->create([
            'distribution_date' => now()->toDateString(),
            'contract_id' => 999999,
            'saprona_id' => Saprona::factory()->create()->id,
            'quantity' => 10,
            'unit' => 'kg',
            'unit_price' => 10000,
        ]);
    }

    public function test_distribution_must_belong_to_existing_saprona(): void
    {
        $this->expectException(QueryException::class);

        SapronaDistribution::query()->create([
            'distribution_date' => now()->toDateString(),
            'contract_id' => Contract::factory()->create()->id,
            'saprona_id' => 999999,
            'quantity' => 10,
            'unit' => 'kg',
            'unit_price' => 10000,
        ]);
    }
}
