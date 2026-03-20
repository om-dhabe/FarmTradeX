<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProductRejectedMail extends BaseMail
{
    public function __construct(
        public Product $product,
        public string $reason
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Product Submission - Action Required',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.products.rejected',
            with: [
                'product' => $this->product,
                'reason' => $this->reason,
                'trader' => $this->product->trader,
                'editUrl' => route('trader.products.edit', $this->product->id),
            ],
        );
    }
}
