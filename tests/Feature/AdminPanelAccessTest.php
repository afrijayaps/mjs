<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_user_can_access_filament_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $nonAdmin = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertSuccessful();

        auth()->logout();

        $this->actingAs($nonAdmin)
            ->get('/admin')
            ->assertStatus(403);
    }
}
