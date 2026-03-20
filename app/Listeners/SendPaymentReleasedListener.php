<?php

namespace App\Listeners;

use App\Events\PaymentReleased;
use App\Jobs\SendPaymentReleasedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPaymentReleasedListener implements ShouldQueue
{
    public function handle(PaymentReleased $event): void
    {
        SendPaymentReleasedJob::dispatch($event->paymentRecord, $event->trader);
    }
}
