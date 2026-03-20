<?php

namespace App\Listeners;

use App\Events\AdminNewProductSubmission;
use App\Jobs\SendAdminNewProductSubmissionJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAdminNewProductSubmissionListener implements ShouldQueue
{
    public function handle(AdminNewProductSubmission $event): void
    {
        SendAdminNewProductSubmissionJob::dispatch($event->product);
    }
}
