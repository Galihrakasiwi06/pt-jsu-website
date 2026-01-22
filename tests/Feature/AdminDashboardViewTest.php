<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminDashboardViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_admin_specific_content()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
        
        // Check for admin-specific elements
        $response->assertSee('Dashboard'); // Admin dashboard title
        $response->assertSee('JSU Admin'); // Admin layout title
        $response->assertSee('Total Produk');
        $response->assertSee('Total Pesanan');
        $response->assertSee('Laporan Stok Pending');
    }

    public function test_super_admin_can_access_admin_dashboard()
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    public function test_admin_can_access_staff_routes()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Admin should be able to access staff dashboard
        $response = $this->actingAs($admin)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('staff.dashboard');
    }

    public function test_staff_cannot_access_admin_dashboard()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('admin.dashboard'));

        // Should be redirected to login due to AdminMiddleware
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_redirects_to_admin_dashboard()
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_super_admin_login_redirects_to_admin_dashboard()
    {
        $superAdmin = User::factory()->create([
            'email' => 'superadmin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'super_admin',
        ]);

        $response = $this->post(route('admin.login.post'), [
            'email' => 'superadmin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($superAdmin);
    }
}