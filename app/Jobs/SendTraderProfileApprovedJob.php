<?php

namespace App\Jobs;

use App\Mail\TraderProfileApprovedMail;
use App\Models\Trader;
use App\Models\AdminUser;

class SendTraderProfileApprovedJob extends BaseNotificationJob
{
    public function __construct(
        public Trader $trader,
        public ?AdminUser $admin = null
    ) {}

    protected function getNotificationType(): string
    {
        return 'trader_profile_approved';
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
        return 'Trader';
    }

    protected function getRelatedModelId(): int
    {
        return $this->trader->id;
    }

    protected function getMailable()
    {
        return new TraderProfileApprovedMail($this->trader, $this->admin);
    }
}
