<?php

namespace App\Listeners;

use App\Events\TraderOrderDelivered;
use App\Jobs\SendTraderOrderDeliveredJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderOrderDeliveredListener implements ShouldQueue
{
    public function handle(TraderOrderDelivered $event): void
    {
        SendTraderOrderDeliveredJob::dispatch($event->traderOrder, $event->trader);
    }
}
