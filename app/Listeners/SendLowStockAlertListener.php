<?php

namespace App\Listeners;

use App\Events\LowStockAlert;
use App\Jobs\SendLowStockAlertJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendLowStockAlertListener implements ShouldQueue
{
    public function handle(LowStockAlert $event): void
    {
        SendLowStockAlertJob::dispatch($event->product, $event->currentStock);
    }
}
