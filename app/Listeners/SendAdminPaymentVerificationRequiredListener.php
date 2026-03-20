<?php

namespace App\Listeners;

use App\Events\AdminPaymentVerificationRequired;
use App\Jobs\SendAdminPaymentVerificationRequiredJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAdminPaymentVerificationRequiredListener implements ShouldQueue
{
    public function handle(AdminPaymentVerificationRequired $event): void
    {
        SendAdminPaymentVerificationRequiredJob::dispatch($event->order, $event->paymentReceipt);
    }
}
