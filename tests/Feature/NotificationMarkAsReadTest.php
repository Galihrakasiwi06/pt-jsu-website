<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class NotificationMarkAsReadTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /** @test */
    public function admin_can_mark_notification_as_read_via_correct_route()
    {
        // Create admin user
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create notification for admin
        $notification = Notification::create([
            'type' => 'stock_alert',
            'title' => 'Test Notification',
            'message' => 'This is a test notification',
            'data' => ['test' => 'data'],
            'user_id' => $admin->id,
            'is_read' => false,
        ]);

        // Test the correct route
        $response = $this->actingAs($admin)
            ->postJson("/admin/notifications/{$notification->id}/read");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sebagai dibaca'
            ]);

        // Verify notification is marked as read
        $notification->refresh();
        $this->assertTrue($notification->is_read);
        $this->assertNotNull($notification->read_at);
    }

    /** @test */
    public function staff_can_mark_notification_as_read_via_correct_route()
    {
        // Create staff user
        $staff = User::factory()->create(['role' => 'staff']);
        
        // Create notification for staff
        $notification = Notification::create([
            'type' => 'stock_alert',
            'title' => 'Test Notification',
            'message' => 'This is a test notification',
            'data' => ['test' => 'data'],
            'user_id' => $staff->id,
            'is_read' => false,
        ]);

        // Test the correct route
        $response = $this->actingAs($staff)
            ->postJson("/staff/notifications/{$notification->id}/read");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sebagai dibaca'
            ]);

        // Verify notification is marked as read
        $notification->refresh();
        $this->assertTrue($notification->is_read);
        $this->assertNotNull($notification->read_at);
    }

    /** @test */
    public function admin_can_mark_all_notifications_as_read()
    {
        // Create admin user
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create multiple notifications for admin
        $notifications = [];
        for ($i = 0; $i < 3; $i++) {
            $notifications[] = Notification::create([
                'type' => 'stock_alert',
                'title' => "Test Notification {$i}",
                'message' => "This is test notification {$i}",
                'data' => ['test' => 'data'],
                'user_id' => $admin->id,
                'is_read' => false,
            ]);
        }

        // Test mark all as read
        $response = $this->actingAs($admin)
            ->postJson('/admin/notifications/read-all');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'marked_count' => 3,
                    'unread_count' => 0
                ]
            ]);

        // Verify all notifications are marked as read
        foreach ($notifications as $notification) {
            $notification->refresh();
            $this->assertTrue($notification->is_read);
            $this->assertNotNull($notification->read_at);
        }
    }

    /** @test */
    public function staff_can_mark_all_notifications_as_read()
    {
        // Create staff user
        $staff = User::factory()->create(['role' => 'staff']);
        
        // Create multiple notifications for staff
        $notifications = [];
        for ($i = 0; $i < 2; $i++) {
            $notifications[] = Notification::create([
                'type' => 'stock_alert',
                'title' => "Test Notification {$i}",
                'message' => "This is test notification {$i}",
                'data' => ['test' => 'data'],
                'user_id' => $staff->id,
                'is_read' => false,
            ]);
        }

        // Test mark all as read
        $response = $this->actingAs($staff)
            ->postJson('/staff/notifications/read-all');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'marked_count' => 2,
                    'unread_count' => 0
                ]
            ]);

        // Verify all notifications are marked as read
        foreach ($notifications as $notification) {
            $notification->refresh();
            $this->assertTrue($notification->is_read);
            $this->assertNotNull($notification->read_at);
        }
    }

    /** @test */
    public function invalid_notification_id_returns_error()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->postJson('/admin/notifications/99999/read');

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Gagal menandai notifikasi sebagai dibaca'
            ]);
    }

    /** @test */
    public function user_cannot_mark_other_users_notification_as_read()
    {
        $admin1 = User::factory()->create(['role' => 'admin']);
        $admin2 = User::factory()->create(['role' => 'admin']);
        
        // Create notification for admin1
        $notification = Notification::create([
            'type' => 'stock_alert',
            'title' => 'Test Notification',
            'message' => 'This is a test notification',
            'data' => ['test' => 'data'],
            'user_id' => $admin1->id,
            'is_read' => false,
        ]);

        // Try to mark as read by admin2
        $response = $this->actingAs($admin2)
            ->postJson("/admin/notifications/{$notification->id}/read");

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Gagal menandai notifikasi sebagai dibaca'
            ]);

        // Verify notification is still unread
        $notification->refresh();
        $this->assertFalse($notification->is_read);
        $this->assertNull($notification->read_at);
    }
}