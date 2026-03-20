<?php

namespace App\Listeners;

use App\Events\TraderProfileRejected;
use App\Jobs\SendTraderProfileRejectedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderProfileRejectedListener implements ShouldQueue
{
    public function handle(TraderProfileRejected $event): void
    {
        SendTraderProfileRejectedJob::dispatch($event->trader, $event->reason, $event->admin);
    }
}
