<?php

namespace App\Jobs;

use App\Mail\OrderSplitMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

class SendOrderSplitJob extends BaseNotificationJob
{
    public function __construct(
        public Order $order,
        public User $buyer,
        public Collection $traderOrders
    ) {}

    protected function getNotificationType(): string
    {
        return 'order_split_completed';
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
        return new OrderSplitMail($this->order, $this->traderOrders);
    }
}
