<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminOrderApprovalRequiredMail extends BaseMail
{
    public function __construct(
        public Order $order
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Approval Required - Order #' . $this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.order-approval-required',
            with: [
                'order' => $this->order,
                'buyer' => $this->order->buyer,
                'approvalUrl' => route('admin.orders.show', $this->order->id),
            ],
        );
    }
}
