<?php

namespace App\Listeners;

use App\Events\TraderProfileApproved;
use App\Jobs\SendTraderProfileApprovedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTraderProfileApprovedListener implements ShouldQueue
{
    public function handle(TraderProfileApproved $event): void
    {
        SendTraderProfileApprovedJob::dispatch($event->trader, $event->admin);
    }
}
