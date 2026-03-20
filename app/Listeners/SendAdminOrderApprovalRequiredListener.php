<?php

namespace App\Listeners;

use App\Events\AdminOrderApprovalRequired;
use App\Jobs\SendAdminOrderApprovalRequiredJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAdminOrderApprovalRequiredListener implements ShouldQueue
{
    public function handle(AdminOrderApprovalRequired $event): void
    {
        SendAdminOrderApprovalRequiredJob::dispatch($event->order);
    }
}
