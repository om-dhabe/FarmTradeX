<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProductApprovedMail extends BaseMail
{
    public function __construct(
        public Product $product
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Product Approved - ' . $this->product->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.products.approved',
            with: [
                'product' => $this->product,
                'trader' => $this->product->trader,
                'productUrl' => route('trader.products.edit', $this->product->id),
            ],
        );
    }
}
