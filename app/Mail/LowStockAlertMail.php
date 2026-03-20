<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LowStockAlertMail extends BaseMail
{
    public function __construct(
        public Product $product,
        public int $currentStock
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Low Stock Alert - ' . $this->product->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.products.low-stock-alert',
            with: [
                'product' => $this->product,
                'currentStock' => $this->currentStock,
                'trader' => $this->product->trader,
                'inventoryUrl' => route('trader.inventory.index'),
            ],
        );
    }
}
