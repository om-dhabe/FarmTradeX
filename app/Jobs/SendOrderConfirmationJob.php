<?php

namespace App\Jobs;

use App\Mail\OrderConfirmationMail;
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

class SendOrderConfirmationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 300, 900]; // 1min, 5min, 15min

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Order $order,
        public Trader $buyer
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Check if user wants this notification (critical notifications always sent)
            if (!NotificationPreference::shouldSend(
                $this->buyer->id,
                'buyer',
                'order_placed'
            )) {
                NotificationLog::create([
                    'type' => 'order_placed',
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

            // Send email
            Mail::to($this->buyer->email)
                ->send(new OrderConfirmationMail($this->order));

            // Log success
            NotificationLog::create([
                'type' => 'order_placed',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log failure
            NotificationLog::create([
                'type' => 'order_placed',
                'recipient_email' => $this->buyer->email,
                'recipient_id' => $this->buyer->id,
                'recipient_type' => 'buyer',
                'related_model_type' => 'Order',
                'related_model_id' => $this->order->id,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'attempts' => $this->attempts(),
            ]);

            throw $e; // Re-throw for queue retry
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        NotificationLog::where([
            'type' => 'order_placed',
            'related_model_id' => $this->order->id,
            'status' => 'failed',
        ])->latest()->first()?->update([
            'status' => 'permanently_failed',
            'error_message' => $exception->getMessage(),
        ]);
    }
}
