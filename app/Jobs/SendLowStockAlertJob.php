<?php

namespace App\Jobs;

use App\Mail\LowStockAlertMail;
use App\Models\Product;

class SendLowStockAlertJob extends BaseNotificationJob
{
    public function __construct(
        public Product $product,
        public int $currentStock
    ) {}

    protected function getNotificationType(): string
    {
        return 'low_stock_alert';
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
        return new LowStockAlertMail($this->product, $this->currentStock);
    }
}
