<?php

namespace App\Jobs;

use App\Mail\AdminNewTraderRegistrationMail;
use App\Models\Trader;

class SendAdminNewTraderRegistrationJob extends BaseAdminNotificationJob
{
    public function __construct(
        public Trader $trader
    ) {}

    protected function getNotificationType(): string
    {
        return 'admin_new_trader_registration';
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
        return new AdminNewTraderRegistrationMail($this->trader);
    }
}
