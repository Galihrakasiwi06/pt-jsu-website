<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class StaffDashboardRoutingFixTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the original issue is fixed: staff users should go to staff dashboard
     */
    public function test_staff_user_login_goes_to_staff_dashboard_not_admin()
    {
        // Create a staff user (like the one that was causing issues)
        $staff = User::factory()->create([
            'name' => 'Staff Admin',
            'email' => 'staff@jayasatwaunggul.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
        ]);

        // Login as staff
        $response = $this->post(route('admin.login.post'), [
            'email' => 'staff@jayasatwaunggul.com',
            'password' => 'password123',
        ]);

        // Should redirect to STAFF dashboard, not admin dashboard
        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($staff);
    }

    /**
     * Test that staff dashboard shows staff-specific content, not admin content
     */
    public function test_staff_dashboard_shows_staff_content_not_admin_content()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        
        // Should see staff-specific elements
        $response->assertSee('JSU Staff'); // Staff layout title
        $response->assertSee('Dashboard Staff'); // Staff page title
        $response->assertSee('Laporan Saya'); // Staff-specific section
        
        // Should NOT see admin-specific elements
        $response->assertDontSee('JSU Admin'); // Admin layout title
        $response->assertDontSee('Analytics'); // Admin-only navigation
        $response->assertDontSee('Data Penjualan'); // Admin-only navigation
    }

    /**
     * Test that admin users still work correctly
     */
    public function test_admin_user_login_still_goes_to_admin_dashboard()
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        // Should redirect to admin dashboard
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test that the fix doesn't break admin access to staff routes
     */
    public function test_admin_can_still_access_staff_dashboard()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('staff.dashboard');
    }

    /**
     * Test that staff cannot access admin dashboard (security check)
     */
    public function test_staff_cannot_access_admin_dashboard()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('admin.dashboard'));

        // Should be redirected to login due to AdminMiddleware
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest(); // Should be logged out
    }
}