<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InventoryDailyReportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $stats;

    /**
     * Create a new notification instance.
     *
     * @param array $stats keys: expired_count, expiring_soon_count, total_active
     */
    public function __construct(array $stats)
    {
        $this->stats = $stats;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail']; // Email report
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Daily Inventory Status Report - ' . now()->format('d M Y'))
                    ->greeting('Hello Admin,')
                    ->line('Here is the daily summary of inventory status on FarmTradeX:')
                    ->line('----------------------------------------')
                    ->line('Total Active Inventory: ' . $this->stats['total_active'])
                    ->line('Expired Today (Made Inactive): ' . $this->stats['expired_count'])
                    ->line('Expiring Soon (Next 3 Days): ' . $this->stats['expiring_soon_count'])
                    ->line('----------------------------------------')
                    ->line('Please review the platform for any supply gaps.')
                    ->action('View All Inventory', url('/admin/reports/inventory')) // Assuming a route or just admin dashboard
                    ->line('Thank you!');
    }
}
