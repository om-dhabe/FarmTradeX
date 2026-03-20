<?php

namespace App\Jobs;

use App\Mail\ProductRejectedMail;
use App\Models\Product;

class SendProductRejectedJob extends BaseNotificationJob
{
    public function __construct(
        public Product $product,
        public string $reason
    ) {}

    protected function getNotificationType(): string
    {
        return 'product_rejected';
    }

    protected function getRecipientEmail(): string
    {
        return $this->product->trader->email;
    }

    protected function getRecipientId(): int
    {
        return $this->product->trader->id;
    }

    protected function getRecipientType(): string
    {
        return 'trader';
    }

    protected function getRelatedModelType(): string
    {
        return 'Product';
    }

    protected function getRelatedModelId(): int
    {
        return $this->product->id;
    }

    protected function getMailable()
    {
        return new ProductRejectedMail($this->product, $this->reason);
    }
}
