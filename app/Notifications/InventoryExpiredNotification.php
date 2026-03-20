<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ProductInventory;

class InventoryExpiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $inventory;

    /**
     * Create a new notification instance.
     */
    public function __construct(ProductInventory $inventory)
    {
        $this->inventory = $inventory;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // Using database and mail
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Inventory Expired')
                    ->line('Your inventory item for ' . $this->inventory->product->product_name . ' has expired.')
                    ->line('Please resubmit the inventory to restart its validity.')
                    ->action('View Inventory', url('/trader/products/' . $this->inventory->product_id . '/inventory'))
                    ->line('Thank you for using FarmTradeX.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'inventory_expired',
            'inventory_id' => $this->inventory->id,
            'product_name' => $this->inventory->product->product_name,
            'message' => 'Inventory has expired and is now inactive.',
        ];
    }
}
