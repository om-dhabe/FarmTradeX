<?php

namespace App\Mail;

use App\Models\Refund;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminRefundRequestMail extends BaseMail
{
    public function __construct(
        public Refund $refund
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Refund Request - Order #' . $this->refund->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.refund-request',
            with: [
                'refund' => $this->refund,
                'order' => $this->refund->order,
                'buyer' => $this->refund->order->buyer,
                'approvalUrl' => route('admin.refunds.show', $this->refund->id),
            ],
        );
    }
}
