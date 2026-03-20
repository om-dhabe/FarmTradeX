<?php

namespace App\Listeners;

use App\Events\ProductRejected;
use App\Jobs\SendProductRejectedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendProductRejectedListener implements ShouldQueue
{
    public function handle(ProductRejected $event): void
    {
        SendProductRejectedJob::dispatch($event->product, $event->reason);
    }
}
