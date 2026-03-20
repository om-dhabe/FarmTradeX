<?php

namespace App\Listeners;

use App\Events\AdminRefundRequest;
use App\Jobs\SendAdminRefundRequestJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAdminRefundRequestListener implements ShouldQueue
{
    public function handle(AdminRefundRequest $event): void
    {
        SendAdminRefundRequestJob::dispatch($event->refund);
    }
}
