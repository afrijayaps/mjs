<?php

namespace Tests\Feature;

use App\Models\Cage;
use App\Models\Farm;
use App\Models\Plasma;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationshipIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_farm_must_belong_to_existing_plasma(): void
    {
        $this->expectException(QueryException::class);

        Farm::query()->create([
            'plasma_id' => 999999,
            'name' => 'Farm Invalid',
            'is_active' => true,
        ]);
    }

    public function test_cage_must_belong_to_existing_farm(): void
    {
        $this->expectException(QueryException::class);

        Cage::query()->create([
            'farm_id' => 999999,
            'code' => 'KDG-INVALID',
            'name' => 'Kandang Invalid',
            'is_active' => true,
        ]);
    }

    public function test_hierarchical_relations_are_resolved_correctly(): void
    {
        $plasma = Plasma::factory()->create();
        $farm = Farm::factory()->create(['plasma_id' => $plasma->id]);
        $cage = Cage::factory()->create(['farm_id' => $farm->id]);

        $this->assertSame($plasma->id, $farm->plasma->id);
        $this->assertSame($farm->id, $cage->farm->id);
    }
}
