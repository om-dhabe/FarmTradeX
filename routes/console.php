<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Schedule cart cleanup to run daily at 2 AM
Schedule::command('cart:cleanup-expired')->dailyAt('02:00');

// Schedule payment due reminders to run daily at 9 AM
Schedule::command('payments:send-due-reminders')->dailyAt('09:00');

// Inventory Expiry Check & Report - Daily at Midnight
Schedule::command('inventory:check-expiry')->daily();

// Schedule PPO expiration to run daily at 11:59 PM (end of day)
Schedule::command('ppo:expire-pending')->dailyAt('23:59');

// Monitor dispatch commitments daily at 9 AM
Schedule::command('dispatch:monitor-commitments')->dailyAt('09:00');
