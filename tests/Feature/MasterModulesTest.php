<?php

namespace Tests\Feature;

use App\Models\Bakul;
use App\Models\Cage;
use App\Models\Farm;
use App\Models\FieldOfficer;
use App\Models\Plasma;
use App\Models\Saprona;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_update_soft_delete_and_restore_master_records(): void
    {
        $plasma = Plasma::factory()->create(['code' => 'PLS-TEST-001']);
        $plasma->update(['name' => 'Plasma Updated']);
        $this->assertDatabaseHas('plasmas', ['id' => $plasma->id, 'name' => 'Plasma Updated']);
        $plasma->delete();
        $this->assertSoftDeleted('plasmas', ['id' => $plasma->id]);
        $plasma->restore();
        $this->assertDatabaseHas('plasmas', ['id' => $plasma->id, 'deleted_at' => null]);

        $farm = Farm::factory()->create();
        $farm->update(['name' => 'Farm Updated']);
        $this->assertDatabaseHas('farms', ['id' => $farm->id, 'name' => 'Farm Updated']);
        $farm->delete();
        $this->assertSoftDeleted('farms', ['id' => $farm->id]);
        $farm->restore();
        $this->assertDatabaseHas('farms', ['id' => $farm->id, 'deleted_at' => null]);

        $cage = Cage::factory()->create();
        $cage->update(['name' => 'Kandang Updated']);
        $this->assertDatabaseHas('cages', ['id' => $cage->id, 'name' => 'Kandang Updated']);
        $cage->delete();
        $this->assertSoftDeleted('cages', ['id' => $cage->id]);
        $cage->restore();
        $this->assertDatabaseHas('cages', ['id' => $cage->id, 'deleted_at' => null]);

        $officer = FieldOfficer::factory()->create();
        $officer->update(['name' => 'Petugas Updated']);
        $this->assertDatabaseHas('field_officers', ['id' => $officer->id, 'name' => 'Petugas Updated']);
        $officer->delete();
        $this->assertSoftDeleted('field_officers', ['id' => $officer->id]);
        $officer->restore();
        $this->assertDatabaseHas('field_officers', ['id' => $officer->id, 'deleted_at' => null]);

        $bakul = Bakul::factory()->create();
        $bakul->update(['name' => 'Bakul Updated']);
        $this->assertDatabaseHas('bakuls', ['id' => $bakul->id, 'name' => 'Bakul Updated']);
        $bakul->delete();
        $this->assertSoftDeleted('bakuls', ['id' => $bakul->id]);
        $bakul->restore();
        $this->assertDatabaseHas('bakuls', ['id' => $bakul->id, 'deleted_at' => null]);

        $saprona = Saprona::factory()->create();
        $saprona->update(['name' => 'Saprona Updated']);
        $this->assertDatabaseHas('sapronas', ['id' => $saprona->id, 'name' => 'Saprona Updated']);
        $saprona->delete();
        $this->assertSoftDeleted('sapronas', ['id' => $saprona->id]);
        $saprona->restore();
        $this->assertDatabaseHas('sapronas', ['id' => $saprona->id, 'deleted_at' => null]);
    }

    public function test_plasma_code_must_be_unique(): void
    {
        Plasma::factory()->create(['code' => 'PLS-UNIQ-001']);

        $this->expectException(QueryException::class);

        Plasma::factory()->create(['code' => 'PLS-UNIQ-001']);
    }
}
