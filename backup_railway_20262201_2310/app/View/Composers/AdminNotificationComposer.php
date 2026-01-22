<?php

namespace App\View\Composers;

use App\Services\NotificationService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AdminNotificationComposer
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $user = Auth::user();
        
        if ($user && in_array($user->role, ['admin', 'super_admin'])) {
            // Clean up outdated notifications first
            $this->notificationService->cleanupOutdatedStockNotifications($user);
            
            // Get current notification count
            $notificationCount = $this->notificationService->getUnreadCount($user);
            
            $view->with('notificationCount', $notificationCount);
        } else {
            $view->with('notificationCount', 0);
        }
    }
}