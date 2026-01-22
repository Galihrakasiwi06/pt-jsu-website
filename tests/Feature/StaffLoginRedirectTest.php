<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class StaffLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_user_redirects_to_staff_dashboard_after_login()
    {
        // Create a staff user
        $staff = User::factory()->create([
            'email' => 'staff@test.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);

        // Attempt to login
        $response = $this->post(route('admin.login.post'), [
            'email' => 'staff@test.com',
            'password' => 'password123',
        ]);

        // Should redirect to staff dashboard
        $response->assertRedirect(route('staff.dashboard'));
        
        // User should be authenticated
        $this->assertAuthenticatedAs($staff);
    }

    public function test_admin_user_redirects_to_admin_dashboard_after_login()
    {
        // Create an admin user
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Attempt to login
        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        // Should redirect to admin dashboard
        $response->assertRedirect(route('admin.dashboard'));
        
        // User should be authenticated
        $this->assertAuthenticatedAs($admin);
    }

    public function test_staff_can_access_staff_dashboard()
    {
        // Create and authenticate staff user
        $staff = User::factory()->create([
            'role' => 'staff',
        ]);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('staff.dashboard');
    }

    public function test_admin_can_access_staff_dashboard()
    {
        // Create and authenticate admin user
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('staff.dashboard');
    }
}