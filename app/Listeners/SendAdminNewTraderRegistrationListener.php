<?php

namespace App\Listeners;

use App\Events\AdminNewTraderRegistration;
use App\Jobs\SendAdminNewTraderRegistrationJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAdminNewTraderRegistrationListener implements ShouldQueue
{
    public function handle(AdminNewTraderRegistration $event): void
    {
        SendAdminNewTraderRegistrationJob::dispatch($event->trader);
    }
}
