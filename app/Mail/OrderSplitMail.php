<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

class OrderSplitMail extends BaseMail
{
    public function __construct(
        public Order $order,
        public Collection $traderOrders
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Processing Update - ' . $this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.split',
            with: [
                'order' => $this->order,
                'traderOrders' => $this->traderOrders,
                'buyer' => $this->order->buyer,
            ],
        );
    }
}
