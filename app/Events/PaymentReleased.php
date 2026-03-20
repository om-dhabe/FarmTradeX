<?php

namespace App\Events;

use App\Models\SupplierPaymentRecord;
use App\Models\Trader;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentReleased
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public SupplierPaymentRecord $paymentRecord,
        public Trader $trader
    ) {}
}
