<?php

namespace App\Mail;

use App\Models\TraderOrder;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TraderOrderAssignedMail extends BaseMail
{
    public function __construct(
        public TraderOrder $traderOrder
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Order Received - ' . $this->traderOrder->supplier_po_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.order-assigned',
            with: [
                'traderOrder' => $this->traderOrder,
                'order' => $this->traderOrder->order,
                'trader' => $this->traderOrder->trader,
                'items' => $this->traderOrder->items()->with('product')->get(),
            ],
        );
    }
}
