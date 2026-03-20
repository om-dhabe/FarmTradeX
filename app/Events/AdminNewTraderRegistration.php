<?php

namespace App\Events;

use App\Models\Trader;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdminNewTraderRegistration
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Trader $trader
    ) {}
}
