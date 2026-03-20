<?php

namespace App\Jobs;

use App\Mail\AdminOrderApprovalRequiredMail;
use App\Models\Order;

class SendAdminOrderApprovalRequiredJob extends BaseAdminNotificationJob
{
    public function __construct(
        public Order $order
    ) {}

    protected function getNotificationType(): string
    {
        return 'admin_order_approval_required';
    }

    protected function getRelatedModelType(): string
    {
        return 'Order';
    }

    protected function getRelatedModelId(): int
    {
        return $this->order->id;
    }

    protected function getMailable()
    {
        return new AdminOrderApprovalRequiredMail($this->order);
    }
}
