<?php

namespace App\Jobs;

use App\Mail\AdminPaymentVerificationRequiredMail;
use App\Models\Order;
use App\Models\PaymentReceipt;

class SendAdminPaymentVerificationRequiredJob extends BaseAdminNotificationJob
{
    public function __construct(
        public Order $order,
        public PaymentReceipt $paymentReceipt
    ) {}

    protected function getNotificationType(): string
    {
        return 'admin_payment_verification_required';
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
        return new AdminPaymentVerificationRequiredMail($this->order, $this->paymentReceipt);
    }
}
