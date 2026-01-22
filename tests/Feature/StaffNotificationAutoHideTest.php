<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class StaffNotificationAutoHideTest extends TestCase
{
    use RefreshDatabase;
    #[Test]
    public function staff_can_get_unread_notification_count()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        
        // Create some notifications
        Notification::factory()->count(3)->create([
            'user_id' => $staff->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($staff)
            ->getJson(route('staff.notifications.count'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'unread_count' => 3
                ]
            ]);
    }
    #[Test]
    public function staff_can_mark_individual_notification_as_read()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        
        $notification = Notification::factory()->create([
            'user_id' => $staff->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($staff)
            ->postJson(route('staff.notifications.read', $notification->id));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sebagai dibaca'
            ]);

        $this->assertTrue($notification->fresh()->is_read);
    }
    #[Test]
    public function staff_can_mark_all_notifications_as_read()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        
        // Create multiple notifications
        Notification::factory()->count(5)->create([
            'user_id' => $staff->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($staff)
            ->postJson(route('staff.notifications.read-all'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'marked_count' => 5,
                    'unread_count' => 0
                ]
            ]);

        $this->assertEquals(0, Notification::where('user_id', $staff->id)->where('is_read', false)->count());
    }
    #[Test]
    public function staff_dashboard_includes_notification_count_in_view()
    {
        $staff = User::factory()->create(['role' => 'staff']);
        
        // Create some notifications
        Notification::factory()->count(2)->create([
            'user_id' => $staff->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($staff)
            ->get(route('staff.dashboard'));

        $response->assertStatus(200)
            ->assertViewHas('notificationCount', 2);
    }
    #[Test]
    public function staff_cannot_mark_other_users_notifications_as_read()
    {
        $staff1 = User::factory()->create(['role' => 'staff']);
        $staff2 = User::factory()->create(['role' => 'staff']);
        
        $notification = Notification::factory()->create([
            'user_id' => $staff2->id,
            'is_read' => false
        ]);

        $response = $this->actingAs($staff1)
            ->postJson(route('staff.notifications.read', $notification->id));

        $response->assertStatus(400);
        $this->assertFalse($notification->fresh()->is_read);
    }
}