<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register view composer for admin notification count
        view()->composer('layouts.admin', \App\View\Composers\AdminNotificationComposer::class);
        
        // Register view composer for staff notification count
        view()->composer('layouts.staff', \App\View\Composers\StaffNotificationComposer::class);
        
        // Register view composer for staff dashboard
        view()->composer('staff.dashboard', \App\View\Composers\StaffNotificationComposer::class);
    }
}
