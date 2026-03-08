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
            '/admin/check-ins',
            '/admin/contracts',
            '/admin/contract-cost-parameters',
        ];

        foreach ($paths as $path) {
            $this->actingAs($admin)
                ->get($path)
                ->assertSuccessful();
        }
    }
}
