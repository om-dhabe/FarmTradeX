<?php

namespace App\Listeners;

use App\Events\OrderSplitCompleted;
use App\Jobs\SendOrderSplitJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendOrderSplitListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(OrderSplitCompleted $event): void
    {
        SendOrderSplitJob::dispatch($event->order, $event->buyer, $event->traderOrders);
    }
}
