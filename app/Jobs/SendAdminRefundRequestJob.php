<?php

namespace App\Jobs;

use App\Mail\AdminRefundRequestMail;
use App\Models\Refund;

class SendAdminRefundRequestJob extends BaseAdminNotificationJob
{
    public function __construct(
        public Refund $refund
    ) {}

    protected function getNotificationType(): string
    {
        return 'admin_refund_request';
    }

    protected function getRelatedModelType(): string
    {
        return 'Refund';
    }

    protected function getRelatedModelId(): int
    {
        return $this->refund->id;
    }

    protected function getMailable()
    {
        return new AdminRefundRequestMail($this->refund);
    }
}
