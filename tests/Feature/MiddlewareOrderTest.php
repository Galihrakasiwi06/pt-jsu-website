<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MiddlewareOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_middleware_allows_staff_users()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
    }

    public function test_staff_middleware_allows_admin_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
    }

    public function test_staff_middleware_allows_super_admin_users()
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
    }

    public function test_admin_middleware_blocks_staff_users()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_middleware_allows_admin_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
    }

    public function test_unauthenticated_users_redirected_to_login()
    {
        $response = $this->get(route('staff.dashboard'));
        $response->assertRedirect(route('admin.login'));

        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }
}