<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\PaymentReceipt;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminPaymentVerificationRequiredMail extends BaseMail
{
    public function __construct(
        public Order $order,
        public PaymentReceipt $paymentReceipt
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Verification Required - Order #' . $this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.payment-verification-required',
            with: [
                'order' => $this->order,
                'paymentReceipt' => $this->paymentReceipt,
                'buyer' => $this->order->buyer,
                'verificationUrl' => route('admin.payments.receipts.show', $this->paymentReceipt->id),
            ],
        );
    }
}
