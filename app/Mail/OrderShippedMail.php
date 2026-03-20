<?php

namespace App\Mail;

use App\Models\TraderOrder;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderShippedMail extends BaseMail
{
    public function __construct(
        public TraderOrder $traderOrder
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Order Has Been Shipped - ' . $this->traderOrder->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.shipped',
            with: [
                'traderOrder' => $this->traderOrder,
                'order' => $this->traderOrder->order,
                'buyer' => $this->traderOrder->order->buyer,
            ],
        );
    }
}
