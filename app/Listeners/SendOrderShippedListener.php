<?php

namespace App\Listeners;

use App\Events\OrderShipped;
use App\Jobs\SendOrderShippedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderShippedListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(OrderShipped $event): void
    {
        SendOrderShippedJob::dispatch($event->traderOrder, $event->buyer);
    }
}
