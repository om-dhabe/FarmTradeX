<?php

namespace App\Events;

use App\Models\Order;
use App\Models\Trader;
use App\Models\BuyerPaymentReceipt;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentVerified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Order $order,
        public Trader $buyer,
        public ?BuyerPaymentReceipt $paymentReceipt = null
    ) {}
}
