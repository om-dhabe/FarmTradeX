<?php

namespace App\Events;

use App\Models\TraderOrder;
use App\Models\Trader;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TraderOrderCancelled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public TraderOrder $traderOrder,
        public Trader $trader,
        public ?string $reason = null
    ) {}
}
