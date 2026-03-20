<?php

namespace App\Listeners;

use App\Events\ProductApproved;
use App\Jobs\SendProductApprovedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendProductApprovedListener implements ShouldQueue
{
    public function handle(ProductApproved $event): void
    {
        SendProductApprovedJob::dispatch($event->product);
    }
}
