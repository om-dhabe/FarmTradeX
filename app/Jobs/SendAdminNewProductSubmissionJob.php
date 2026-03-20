<?php

namespace App\Jobs;

use App\Mail\AdminNewProductSubmissionMail;
use App\Models\Product;

class SendAdminNewProductSubmissionJob extends BaseAdminNotificationJob
{
    public function __construct(
        public Product $product
    ) {}

    protected function getNotificationType(): string
    {
        return 'admin_new_product_submission';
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
        return new AdminNewProductSubmissionMail($this->product);
    }
}
