<?php

namespace App\Listeners;

use App\Events\TraderOrderCancelled;
use App\Jobs\SendTraderOrderCancelledJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderOrderCancelledListener implements ShouldQueue
{
    public function handle(TraderOrderCancelled $event): void
    {
        SendTraderOrderCancelledJob::dispatch($event->traderOrder, $event->trader, $event->reason);
    }
}
