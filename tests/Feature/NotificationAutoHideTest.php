<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class NotificationAutoHideTest extends TestCase
{
    use RefreshDatabase;
    #[Test]
    public function admin_can_get_unread_notification_count()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create some notifications
        Notification::factory()->count(3)->create([
            'user_id' => $admin->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.notifications.count'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'unread_count' => 3
                ]
            ]);
    }
    #[Test]
    public function admin_can_mark_individual_notification_as_read()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $notification = Notification::factory()->create([
            'user_id' => $admin->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.notifications.read', $notification->id));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sebagai dibaca'
            ]);

        $this->assertTrue($notification->fresh()->is_read);
    }
    #[Test]
    public function admin_can_mark_all_notifications_as_read()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create multiple notifications
        Notification::factory()->count(5)->create([
            'user_id' => $admin->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.notifications.read-all'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'marked_count' => 5,
                    'unread_count' => 0
                ]
            ]);

        $this->assertEquals(0, Notification::where('user_id', $admin->id)->where('is_read', false)->count());
    }
    #[Test]
    public function notification_routes_are_rate_limited()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Make 61 requests (exceeding the 60 per minute limit)
        for ($i = 0; $i < 61; $i++) {
            $response = $this->actingAs($admin)
                ->getJson(route('admin.notifications.count'));
                
            if ($i < 60) {
                $response->assertStatus(200);
            } else {
                $response->assertStatus(429)
                    ->assertJson([
                        'success' => false,
                        'message' => 'Terlalu banyak permintaan. Silakan tunggu sebentar.'
                    ]);
            }
        }
    }
    #[Test]
    public function dashboard_includes_notification_count_in_view()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create some notifications
        Notification::factory()->count(2)->create([
            'user_id' => $admin->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200)
            ->assertViewHas('notificationCount', 2);
    }
    #[Test]
    public function invalid_notification_id_returns_error()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.notifications.read', 999999));

        $response->assertStatus(400)
            ->assertJson([
                'success' => false
            ]);
    }
    #[Test]
    public function user_cannot_mark_other_users_notifications_as_read()
    {
        $admin1 = User::factory()->create(['role' => 'admin']);
        $admin2 = User::factory()->create(['role' => 'admin']);
        
        $notification = Notification::factory()->create([
            'user_id' => $admin2->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($admin1)
            ->postJson(route('admin.notifications.read', $notification->id));

        $response->assertStatus(400);
        $this->assertFalse($notification->fresh()->is_read);
    }
}