<?php

namespace App\Listeners;

use App\Events\PaymentVerified;
use App\Jobs\SendPaymentVerifiedJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPaymentVerifiedListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(PaymentVerified $event): void
    {
        SendPaymentVerifiedJob::dispatch($event->order, $event->buyer, $event->paymentReceipt);
    }
}
