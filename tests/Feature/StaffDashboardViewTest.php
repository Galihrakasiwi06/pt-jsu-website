<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockReport;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StaffDashboardViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_dashboard_displays_staff_specific_content()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('staff.dashboard');
        
        // Check for staff-specific elements
        $response->assertSee('Dashboard Staff');
        $response->assertSee('JSU Staff'); // From layout
        $response->assertSee('Laporan Saya');
        $response->assertSee('Produk Perlu Perhatian');
        $response->assertSee('Status Stok Keseluruhan');
    }

    public function test_staff_dashboard_shows_staff_navigation()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        
        // Check for staff navigation elements
        $response->assertSee('Dashboard');
        $response->assertSee('Pesanan');
        $response->assertSee('Produk');
        $response->assertSee('Laporan Stok');
        $response->assertSee('Profil');
        
        // Should not see admin-specific navigation
        $response->assertDontSee('Analytics');
        $response->assertDontSee('Manual Sales');
        $response->assertDontSee('Transaction Management');
    }

    public function test_staff_dashboard_displays_user_reports()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::factory()->create(['name' => 'Test Product']);
        
        // Create a report by this staff
        $report = StockReport::factory()->create([
            'reported_by' => $staff->id,
            'product_id' => $product->id,
            'report_type' => 'low_stock',
            'status' => 'pending'
        ]);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Test Product');
        $response->assertSee('Pending');
    }

    public function test_staff_dashboard_shows_correct_layout()
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200);
        
        // Check that it uses staff layout (blue theme)
        $response->assertSee('bg-blue-800'); // Staff sidebar color
        $response->assertSee('JSU Staff'); // Staff title
        
        // Should not see admin layout elements
        $response->assertDontSee('JSU Admin');
    }
}