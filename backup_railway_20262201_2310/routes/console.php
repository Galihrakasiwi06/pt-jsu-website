<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule payment status checking every 30 seconds
Schedule::command('payment:check-status')->cron('*/30 * * * * *');

// Schedule stock monitoring every 2 hours
Schedule::command('stock:monitor')->everyTwoHours();
