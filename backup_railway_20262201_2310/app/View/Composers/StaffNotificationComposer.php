<?php

namespace App\View\Composers;

use App\Services\NotificationService;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class StaffNotificationComposer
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
        if (Auth::check() && Auth::user()->role === 'staff') {
            $user = Auth::user();
            
            // Clean up outdated notifications first
            $this->notificationService->cleanupOutdatedStockNotifications($user);
            
            $notifications = $this->notificationService->getUnreadNotifications($user);
            $notificationCount = $this->notificationService->getUnreadCount($user);

            $view->with([
                'notifications' => $notifications,
                'notificationCount' => $notificationCount,
            ]);
        } else {
            $view->with([
                'notifications' => collect(),
                'notificationCount' => 0,
            ]);
        }
    }
}