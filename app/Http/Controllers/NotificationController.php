<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get unread notifications for current user.
     */
    public function getUnread()
    {
        $user = Auth::user();
        
        // Clean up outdated notifications first
        $this->notificationService->cleanupOutdatedStockNotifications($user);
        
        $notifications = $this->notificationService->getUnreadNotifications($user);
        $count = $this->notificationService->getUnreadCount($user);

        return response()->json([
            'notifications' => $notifications,
            'count' => $count,
        ]);
    }

    /**
     * Get unread notification count for current user.
     */
    public function getUnreadCount()
    {
        try {
            $user = Auth::user();
            
            Log::info('Getting unread notification count', [
                'user_id' => $user->id,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            
            // Clean up outdated notifications first
            $this->notificationService->cleanupOutdatedStockNotifications($user);
            
            $count = $this->notificationService->getUnreadCount($user);

            Log::info('Unread notification count retrieved', [
                'user_id' => $user->id,
                'count' => $count,
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'unread_count' => $count
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting unread notification count', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server, silakan coba lagi'
            ], 500);
        }
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(Request $request, $id)
    {
        try {
            $user = Auth::user();
            
            Log::info('NotificationController::markAsRead called', [
                'notification_id' => $id,
                'user_id' => $user->id,
                'user_role' => $user->role,
                'request_method' => $request->method(),
                'request_headers' => $request->headers->all(),
                'request_content_type' => $request->header('Content-Type'),
                'request_accept' => $request->header('Accept'),
            ]);
            
            // Validate notification ID exists
            if (!is_numeric($id)) {
                Log::warning('Invalid notification ID provided', [
                    'notification_id' => $id,
                    'user_id' => $user->id,
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'ID notifikasi tidak valid'
                ], 400);
            }
            
            $success = $this->notificationService->markAsRead($id, $user);
            
            if (!$success) {
                Log::warning('Failed to mark notification as read', [
                    'notification_id' => $id,
                    'user_id' => $user->id,
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menandai notifikasi sebagai dibaca'
                ], 400);
            }
            
            // Get updated count
            $unreadCount = $this->notificationService->getUnreadCount($user);

            Log::info('Notification marked as read successfully', [
                'notification_id' => $id,
                'user_id' => $user->id,
                'unread_count' => $unreadCount,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi berhasil ditandai sebagai dibaca',
                'data' => [
                    'notification_id' => (int)$id,
                    'unread_count' => $unreadCount
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error marking notification as read', [
                'notification_id' => $id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server, silakan coba lagi'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        try {
            $user = Auth::user();
            $markedCount = $this->notificationService->markAllAsRead($user);
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil menandai {$markedCount} notifikasi sebagai dibaca",
                'data' => [
                    'marked_count' => $markedCount,
                    'unread_count' => 0
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error marking all notifications as read', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server, silakan coba lagi'
            ], 500);
        }
    }
}