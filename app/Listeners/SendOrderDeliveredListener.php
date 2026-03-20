<?php

namespace App\Listeners;

use App\Events\OrderDelivered;
use App\Jobs\SendOrderDeliveredJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderDeliveredListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(OrderDelivered $event): void
    {
        SendOrderDeliveredJob::dispatch($event->order, $event->buyer);
    }
}
