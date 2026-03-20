<?php

namespace App\Events;

use App\Models\Trader;
use App\Models\AdminUser;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TraderProfileRejected
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Trader $trader,
        public string $reason,
        public ?AdminUser $admin = null
    ) {}
}
