<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrantAdminRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_grants_admin_role_to_an_existing_account(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->artisan('admin:grant', ['email' => $user->email])
            ->assertSuccessful();

        $this->assertSame('admin', $user->fresh()->role);
    }
}
