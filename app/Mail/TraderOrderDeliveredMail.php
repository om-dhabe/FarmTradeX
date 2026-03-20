<?php

namespace App\Mail;

use App\Models\TraderOrder;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TraderOrderDeliveredMail extends BaseMail
{
    public function __construct(
        public TraderOrder $traderOrder
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Delivery Confirmed - ' . $this->traderOrder->supplier_po_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.order-delivered',
            with: [
                'traderOrder' => $this->traderOrder,
                'trader' => $this->traderOrder->trader,
            ],
        );
    }
}
