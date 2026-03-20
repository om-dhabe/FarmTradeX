<?php

namespace App\Events;

use App\Models\Refund;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdminRefundRequest
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Refund $refund
    ) {}
}
