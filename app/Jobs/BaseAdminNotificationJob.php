<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

abstract class BaseAdminNotificationJob
{
    use Dispatchable;

    // Removed ShouldQueue - emails now send immediately
    // No more retries - emails send synchronously

    /**
     * Get the notification type
     */
    abstract protected function getNotificationType(): string;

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
     * Get admin email addresses with validation
     */
    protected function getAdminEmails(): array
    {
        // Always get from config first
        $emails = config('mail.admin_emails', []);
        
        // If config is empty, use env variable
        if (empty($emails)) {
            $envEmail = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS');
            if ($envEmail) {
                $emails = [$envEmail];
            }
        }

        // Filter out invalid emails
        $emails = array_filter($emails, function($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        // If still empty, use a safe fallback
        if (empty($emails)) {
            \Log::warning('No valid admin emails configured. Using MAIL_FROM_ADDRESS as fallback.');
            $emails = [config('mail.from.address', 'alerts@farmtradex.com')];
        }

        return array_values($emails);
    }

    /**
     * Execute the job - sends email immediately (synchronously)
     */
    public function handle(): void
    {
        $adminEmails = $this->getAdminEmails();

        foreach ($adminEmails as $email) {
            try {
                // Send email immediately
                Mail::to($email)->send($this->getMailable());
                
                // Log success for each admin
                $this->logNotification('sent', $email);
                
            } catch (\Exception $e) {
                // Log failure but continue to next email
                $this->logNotification('failed', $email, $e->getMessage());
                \Log::error("Failed to send admin notification to {$email}: " . $e->getMessage());
                
                // Don't throw - we want to try sending to other admins
            }
        }
    }

    // Removed failed() method - no longer needed for synchronous sending

    /**
     * Log notification attempt
     */
    protected function logNotification(string $status, string $recipientEmail, ?string $errorMessage = null): void
    {
        NotificationLog::create([
            'type' => $this->getNotificationType(),
            'recipient_email' => $recipientEmail,
            'recipient_id' => null,
            'recipient_type' => 'admin',
            'related_model_type' => $this->getRelatedModelType(),
            'related_model_id' => $this->getRelatedModelId(),
            'status' => $status,
            'error_message' => $errorMessage,
            'attempts' => 0, // Always 0 for synchronous sending
            'sent_at' => $status === 'sent' ? now() : null,
        ]);
    }
}
