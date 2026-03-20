<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\BuyerPaymentReceipt;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PaymentVerifiedMail extends BaseMail
{
    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        public ?BuyerPaymentReceipt $paymentReceipt = null
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Confirmed - ' . $this->order->order_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.payment-verified',
            with: [
                'order' => $this->order,
                'paymentReceipt' => $this->paymentReceipt,
                'buyer' => $this->order->buyer,
            ],
        );
    }
}
