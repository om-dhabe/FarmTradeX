<?php

namespace App\Listeners;

use App\Events\TraderOrderShipped;
use App\Jobs\SendTraderOrderShippedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderOrderShippedListener implements ShouldQueue
{
    public function handle(TraderOrderShipped $event): void
    {
        SendTraderOrderShippedJob::dispatch($event->traderOrder, $event->trader);
    }
}
