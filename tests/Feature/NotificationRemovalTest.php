<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\StockBatch;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class NotificationRemovalTest extends TestCase
{
    use RefreshDatabase;

    protected $notificationService;
    protected $admin;
    protected $staff;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->notificationService = app(NotificationService::class);
        
        // Create test users
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->staff = User::factory()->create(['role' => 'staff']);
        
        // Create test product
        $this->product = Product::factory()->create([
            'name' => 'Test Product',
            'stock_threshold' => 10,
        ]);
    }
    #[Test]
    public function it_removes_stock_alert_notifications_when_stock_is_restored()
    {
        // Create stock alert notification for staff
        Notification::create([
            'type' => 'stock_alert',
            'title' => '🚨 Stok Habis!',
            'message' => "Produk {$this->product->name} telah habis.",
            'data' => [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'status' => 'habis',
            ],
            'user_id' => $this->staff->id,
        ]);

        // Verify notification exists
        $this->assertDatabaseHas('notifications', [
            'type' => 'stock_alert',
            'user_id' => $this->staff->id,
            'is_read' => false,
        ]);

        // Add stock to make product ready
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Above threshold
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Refresh product to get updated stock
        $this->product->refresh();

        // Remove notifications based on stock status
        $this->notificationService->checkAndRemoveNotificationsBasedOnStock($this->product);

        // Verify notification is removed
        $this->assertDatabaseMissing('notifications', [
            'type' => 'stock_alert',
            'user_id' => $this->staff->id,
            'is_read' => false,
        ]);
    }
    #[Test]
    public function it_removes_staff_report_notifications_when_stock_is_restored()
    {
        // Create staff report notification for admin
        Notification::create([
            'type' => 'staff_report',
            'title' => '📋 Laporan: Stok Habis',
            'message' => "Staff {$this->staff->name} melaporkan bahwa produk {$this->product->name} telah habis.",
            'data' => [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'staff_id' => $this->staff->id,
                'report_type' => 'out_of_stock',
            ],
            'user_id' => $this->admin->id,
        ]);

        // Verify notification exists
        $this->assertDatabaseHas('notifications', [
            'type' => 'staff_report',
            'user_id' => $this->admin->id,
            'is_read' => false,
        ]);

        // Add stock to make product ready
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Above threshold
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Refresh product to get updated stock
        $this->product->refresh();

        // Remove notifications based on stock status
        $this->notificationService->checkAndRemoveNotificationsBasedOnStock($this->product);

        // Verify notification is removed
        $this->assertDatabaseMissing('notifications', [
            'type' => 'staff_report',
            'user_id' => $this->admin->id,
            'is_read' => false,
        ]);
    }
    #[Test]
    public function it_does_not_remove_notifications_when_stock_is_still_critical()
    {
        // Create stock alert notification for staff
        Notification::create([
            'type' => 'stock_alert',
            'title' => '⚠️ Stok Menipis!',
            'message' => "Produk {$this->product->name} stok menipis.",
            'data' => [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'status' => 'kritis',
            ],
            'user_id' => $this->staff->id,
        ]);

        // Add stock but still below threshold
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 5, // Still below threshold of 10
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Refresh product to get updated stock
        $this->product->refresh();

        // Try to remove notifications based on stock status
        $this->notificationService->checkAndRemoveNotificationsBasedOnStock($this->product);

        // Verify notification still exists (not removed)
        $this->assertDatabaseHas('notifications', [
            'type' => 'stock_alert',
            'user_id' => $this->staff->id,
            'is_read' => false,
        ]);
    }
    #[Test]
    public function it_removes_all_stock_notifications_for_product()
    {
        // Create both types of notifications
        Notification::create([
            'type' => 'stock_alert',
            'title' => '🚨 Stok Habis!',
            'message' => "Produk {$this->product->name} telah habis.",
            'data' => ['product_id' => $this->product->id],
            'user_id' => $this->staff->id,
        ]);

        Notification::create([
            'type' => 'staff_report',
            'title' => '📋 Laporan: Stok Habis',
            'message' => "Staff melaporkan stok habis.",
            'data' => ['product_id' => $this->product->id],
            'user_id' => $this->admin->id,
        ]);

        // Verify both notifications exist
        $this->assertEquals(2, Notification::where('is_read', false)->count());

        // Remove all stock notifications
        $this->notificationService->removeAllStockNotifications($this->product);

        // Verify all notifications are removed
        $this->assertEquals(0, Notification::where('is_read', false)->count());
    }
    #[Test]
    public function it_automatically_cleans_up_notifications_when_getting_unread_count()
    {
        // Create stock alert notification for staff
        $notification = Notification::create([
            'type' => 'stock_alert',
            'title' => '🚨 Stok Habis!',
            'message' => "Produk {$this->product->name} telah habis.",
            'data' => [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'status' => 'habis',
            ],
            'user_id' => $this->staff->id,
        ]);

        // Verify notification exists
        $this->assertEquals(1, Notification::where('is_read', false)->count());

        // Add stock to make product ready (well above threshold of 10)
        $stockBatch = StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Above threshold of 10
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Refresh product to ensure stock is loaded
        $this->product->refresh();
        $this->product->load('stockBatches');
        
        // Debug: Check actual values
        $currentStock = $this->product->total_stock;
        $threshold = $this->product->stock_threshold_value;
        
        // Verify stock is actually above threshold
        $this->assertGreaterThan($threshold, $currentStock, 
            "Stock ($currentStock) should be greater than threshold ($threshold)");

        // Debug: Manually check what cleanupOutdatedStockNotifications would do
        $stockNotifications = Notification::where('user_id', $this->staff->id)
            ->whereIn('type', ['stock_alert', 'staff_report'])
            ->unread()
            ->get();
            
        $this->assertEquals(1, $stockNotifications->count(), "Should have 1 stock notification");
        
        $testNotification = $stockNotifications->first();
        $productId = $testNotification->data['product_id'] ?? null;
        $this->assertEquals($this->product->id, $productId, "Product ID should match");
        
        $testProduct = Product::with('stockBatches')->find($productId);
        $testCurrentStock = $testProduct->total_stock;
        $testThreshold = $testProduct->stock_threshold_value;
        
        $this->assertGreaterThan($testThreshold, $testCurrentStock, 
            "In cleanup logic: Stock ($testCurrentStock) should be greater than threshold ($testThreshold)");

        // Get unread count - this should trigger cleanup
        $count = $this->notificationService->getUnreadCount($this->staff);

        // Verify notification was automatically cleaned up
        $this->assertEquals(0, $count, "Unread count should be 0 after cleanup");
        $this->assertEquals(0, Notification::where('is_read', false)->count(), 
            "No unread notifications should remain after cleanup");
    }
    #[Test]
    public function it_automatically_filters_notifications_when_getting_unread_notifications()
    {
        // Create stock alert notification for staff
        Notification::create([
            'type' => 'stock_alert',
            'title' => '🚨 Stok Habis!',
            'message' => "Produk {$this->product->name} telah habis.",
            'data' => [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'status' => 'habis',
            ],
            'user_id' => $this->staff->id,
        ]);

        // Add stock to make product ready
        StockBatch::create([
            'product_id' => $this->product->id,
            'quantity' => 50, // Above threshold
            'package_size' => '20kg',
            'entry_date' => now(),
        ]);

        // Get unread notifications - this should filter out outdated ones
        $notifications = $this->notificationService->getUnreadNotifications($this->staff);

        // Verify notification was filtered out and deleted
        $this->assertEquals(0, $notifications->count());
        $this->assertEquals(0, Notification::where('is_read', false)->count());
    }
}