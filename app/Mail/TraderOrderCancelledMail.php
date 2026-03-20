<?php

namespace App\Mail;

use App\Models\TraderOrder;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TraderOrderCancelledMail extends BaseMail
{
    public function __construct(
        public TraderOrder $traderOrder,
        public ?string $reason = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Cancellation - ' . $this->traderOrder->supplier_po_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.order-cancelled',
            with: [
                'traderOrder' => $this->traderOrder,
                'trader' => $this->traderOrder->trader,
                'reason' => $this->reason,
            ],
        );
    }
}
