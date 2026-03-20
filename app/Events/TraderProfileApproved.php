<?php

namespace App\Events;

use App\Models\Trader;
use App\Models\AdminUser;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TraderProfileApproved
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Trader $trader,
        public ?AdminUser $admin = null
    ) {}
}
