<?php

namespace App\Jobs;

use App\Mail\OrderDeliveredMail;
use App\Models\Order;
use App\Models\User;

class SendOrderDeliveredJob extends BaseNotificationJob
{
    public function __construct(
        public Order $order,
        public User $buyer
    ) {}

    protected function getNotificationType(): string
    {
        return 'order_delivered';
    }

    protected function getRecipientEmail(): string
    {
        return $this->buyer->email;
    }

    protected function getRecipientId(): int
    {
        return $this->buyer->id;
    }

    protected function getRecipientType(): string
    {
        return 'buyer';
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
        return new OrderDeliveredMail($this->order);
    }
}
