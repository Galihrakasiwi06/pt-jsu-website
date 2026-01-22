<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Test;

class DashboardRevenueMoveTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }
    #[Test]
    public function admin_dashboard_no_longer_shows_total_revenue()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Visit admin dashboard
        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Assert that total revenue is NOT displayed on dashboard
        $response->assertDontSee('Total Pendapatan');
        
        // Assert that other stats are still displayed
        $response->assertSee('Total Produk');
        $response->assertSee('Total Pesanan');
        $response->assertSee('Semua Stok Ready');
    }
    #[Test]
    public function dashboard_stats_no_longer_include_revenue_calculation()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Visit dashboard and check that stats array doesn't include total_revenue
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        
        $response->assertStatus(200);
        
        // Check view data doesn't contain total_revenue
        $viewData = $response->getOriginalContent()->getData();
        $stats = $viewData['stats'];
        
        $this->assertArrayNotHasKey('total_revenue', $stats);
        $this->assertArrayHasKey('total_products', $stats);
        $this->assertArrayHasKey('total_orders', $stats);
        $this->assertArrayHasKey('low_stock_count', $stats);
    }
    #[Test]
    public function dashboard_layout_adjusts_to_three_columns()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Visit admin dashboard
        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        
        // Assert that the grid layout is now 3 columns instead of 4
        $response->assertSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-3');
        $response->assertDontSee('grid-cols-1 md:grid-cols-2 lg:grid-cols-4');
    }
    #[Test]
    public function dashboard_loads_faster_without_revenue_calculation()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        $startTime = microtime(true);
        
        // Visit dashboard
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        
        $endTime = microtime(true);
        $executionTime = $endTime - $startTime;

        $response->assertStatus(200);
        
        // Dashboard should load reasonably fast without revenue calculation
        // This is a basic performance check
        $this->assertLessThan(3.0, $executionTime, 'Dashboard should load quickly without revenue calculation');
    }
}