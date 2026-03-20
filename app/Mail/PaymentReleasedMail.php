<?php

namespace App\Mail;

use App\Models\SupplierPaymentRecord;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PaymentReleasedMail extends BaseMail
{
    public function __construct(
        public SupplierPaymentRecord $paymentRecord
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Released - ' . $this->paymentRecord->payment_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader.payment-released',
            with: [
                'paymentRecord' => $this->paymentRecord,
                'trader' => $this->paymentRecord->trader,
            ],
        );
    }
}
