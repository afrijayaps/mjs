<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilamentResourcesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_resource_index_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $paths = [
            '/admin/plasmas',
            '/admin/farms',
            '/admin/cages',
            '/admin/field-officers',
            '/admin/bakuls',
            '/admin/sapronas',
            '/admin/contract-umbrellas',
            '/admin/contract-umbrella-cost-parameters',
            '/admin/contracts',
            '/admin/contract-cost-parameters',
            '/admin/check-ins',
            '/admin/saprona-distributions',
            '/admin/harvests',
            '/admin/contract-settlements',
        ];

        foreach ($paths as $path) {
            $this->actingAs($admin)
                ->get($path)
                ->assertSuccessful();
        }
    }

    public function test_admin_can_open_transaction_create_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $paths = [
            '/admin/contract-umbrellas/create',
            '/admin/contract-umbrella-cost-parameters/create',
            '/admin/contracts/create',
            '/admin/contract-cost-parameters/create',
            '/admin/check-ins/create',
            '/admin/saprona-distributions/create',
            '/admin/harvests/create',
            '/admin/contract-settlements/create',
        ];

        foreach ($paths as $path) {
            $this->actingAs($admin)
                ->get($path)
                ->assertSuccessful();
        }
    }
}
