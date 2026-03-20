<?php

namespace App\Jobs;

use App\Mail\TraderOrderCancelledMail;
use App\Models\TraderOrder;
use App\Models\Trader;

class SendTraderOrderCancelledJob extends BaseNotificationJob
{
    public function __construct(
        public TraderOrder $traderOrder,
        public Trader $trader,
        public ?string $reason = null
    ) {}

    protected function getNotificationType(): string
    {
        return 'trader_order_cancelled';
    }

    protected function getRecipientEmail(): string
    {
        return $this->trader->email;
    }

    protected function getRecipientId(): int
    {
        return $this->trader->id;
    }

    protected function getRecipientType(): string
    {
        return 'trader';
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
        return new TraderOrderCancelledMail($this->traderOrder, $this->reason);
    }
}
