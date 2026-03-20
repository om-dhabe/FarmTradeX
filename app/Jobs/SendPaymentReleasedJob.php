<?php

namespace App\Jobs;

use App\Mail\PaymentReleasedMail;
use App\Models\SupplierPaymentRecord;
use App\Models\Trader;

class SendPaymentReleasedJob extends BaseNotificationJob
{
    public function __construct(
        public SupplierPaymentRecord $paymentRecord,
        public Trader $trader
    ) {}

    protected function getNotificationType(): string
    {
        return 'payment_released';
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
        return 'SupplierPaymentRecord';
    }

    protected function getRelatedModelId(): int
    {
        return $this->paymentRecord->id;
    }

    protected function getMailable()
    {
        return new PaymentReleasedMail($this->paymentRecord);
    }
}
