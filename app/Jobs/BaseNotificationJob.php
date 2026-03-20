<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Models\NotificationPreference;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

abstract class BaseNotificationJob
{
    use Dispatchable;

    // Removed ShouldQueue - emails now send immediately
    // No more retries - emails send synchronously

    /**
     * Get the notification type
     */
    abstract protected function getNotificationType(): string;

    /**
     * Get the recipient email
     */
    abstract protected function getRecipientEmail(): string;

    /**
     * Get the recipient ID
     */
    abstract protected function getRecipientId(): int;

    /**
     * Get the recipient type
     */
    abstract protected function getRecipientType(): string;

    /**
     * Get the related model type
     */
    abstract protected function getRelatedModelType(): string;

    /**
     * Get the related model ID
     */
    abstract protected function getRelatedModelId(): int;

    /**
     * Get the mailable instance
     */
    abstract protected function getMailable();

    /**
     * Execute the job - sends email immediately (synchronously)
     */
    public function handle(): void
    {
        try {
            // Check if user wants this notification
            if (!NotificationPreference::shouldSend(
                $this->getRecipientId(),
                $this->getRecipientType(),
                $this->getNotificationType()
            )) {
                $this->logNotification('skipped');
                return;
            }

            // Validate email address
            $email = $this->getRecipientEmail();
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->logNotification('failed', "Invalid email address: {$email}");
                \Log::error("Invalid recipient email: {$email}");
                return;
            }

            // Send email immediately
            Mail::to($email)->send($this->getMailable());

            // Log success
            $this->logNotification('sent');
            
        } catch (\Exception $e) {
            // Log failure but don't throw - email sent synchronously
            $this->logNotification('failed', $e->getMessage());
            \Log::error("Failed to send notification to {$this->getRecipientEmail()}: " . $e->getMessage());
        }
    }

    // Removed failed() method - no longer needed for synchronous sending

    /**
     * Log notification attempt
     */
    protected function logNotification(string $status, ?string $errorMessage = null): void
    {
        NotificationLog::create([
            'type' => $this->getNotificationType(),
            'recipient_email' => $this->getRecipientEmail(),
            'recipient_id' => $this->getRecipientId(),
            'recipient_type' => $this->getRecipientType(),
            'related_model_type' => $this->getRelatedModelType(),
            'related_model_id' => $this->getRelatedModelId(),
            'status' => $status,
            'error_message' => $errorMessage,
            'attempts' => 0, // Always 0 for synchronous sending
            'sent_at' => in_array($status, ['sent', 'skipped']) ? now() : null,
        ]);
    }
}
