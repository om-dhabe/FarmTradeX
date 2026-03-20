<?php

namespace App\Jobs;

use App\Mail\PaymentVerifiedMail;
use App\Models\BuyerPaymentReceipt;
use App\Models\NotificationLog;
use App\Models\NotificationPreference;
use App\Models\Order;
use App\Models\Trader;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendPaymentVerifiedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 900];

    public function __construct(
        public Order $order,
        public Trader $buyer,
        public ?BuyerPaymentReceipt $paymentReceipt = null
    ) {}

    public function handle(): void
    {
        try {
            if (!NotificationPreference::shouldSend($this->buyer->id, 'buyer', 'payment_verified')) {
                NotificationLog::create([
                    'type' => 'payment_verified',
                    'recipient_email' => $this->buyer->email,
                    'recipient_id' => $this->buyer->id,
                    'recipient_type' => 'buyer',
                    'related_model_type' => 'Order',
                    'related_model_id' => $this->order->id,
                    'status' => 'skipped',
                    'sent_at' => now(),
                ]);
                return;
            }

            Mail::to($this->buyer->email)->send(new PaymentVerifiedMail($this->order, $this->paymentReceipt));

            NotificationLog::create([
                'type' => 'payment_verified',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            NotificationLog::create([
                'type' => 'payment_verified',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'attempts' => $this->attempts(),
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        NotificationLog::where([
            'type' => 'payment_verified',
            'related_model_id' => $this->order->id,
            'status' => 'failed',
        ])->latest()->first()?->update([
            'status' => 'permanently_failed',
            'error_message' => $exception->getMessage(),
        ]);
    }
}
