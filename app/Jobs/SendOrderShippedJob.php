<?php

namespace App\Jobs;

use App\Mail\OrderShippedMail;
use App\Models\TraderOrder;
use App\Models\User;

class SendOrderShippedJob extends BaseNotificationJob
{
    public function __construct(
        public TraderOrder $traderOrder,
        public User $buyer
    ) {}

    protected function getNotificationType(): string
    {
        return 'order_shipped';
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
        return 'TraderOrder';
    }

    protected function getRelatedModelId(): int
    {
        return $this->traderOrder->id;
    }

    protected function getMailable()
    {
        return new OrderShippedMail($this->traderOrder);
    }
}
