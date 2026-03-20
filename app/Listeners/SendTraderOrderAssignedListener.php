<?php

namespace App\Listeners;

use App\Events\TraderOrderAssigned;
use App\Jobs\SendTraderOrderAssignedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderOrderAssignedListener implements ShouldQueue
{
    public function handle(TraderOrderAssigned $event): void
    {
        SendTraderOrderAssignedJob::dispatch($event->traderOrder, $event->trader);
    }
}
