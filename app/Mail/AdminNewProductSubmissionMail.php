<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AdminNewProductSubmissionMail extends BaseMail
{
    public function __construct(
        public Product $product
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Product Submission - ' . $this->product->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin.new-product-submission',
            with: [
                'product' => $this->product,
                'trader' => $this->product->trader,
                'approvalUrl' => route('admin.products.show', $this->product->id),
            ],
        );
    }
}
