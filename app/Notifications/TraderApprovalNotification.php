<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Trader;

class TraderApprovalNotification extends Notification
{
    use Queueable;

    protected $trader;
    protected $type;
    protected $remark;

    /**
     * Create a new notification instance.
     */
    public function __construct(Trader $trader, string $type, string $remark = null)
    {
        $this->trader = $trader;
        $this->type = $type; // 'approved', 'rejected', 'disabled', 'activated'
        $this->remark = $remark;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $subject = '';
        $line1 = '';
        $line2 = '';
        $action = null;

        switch ($this->type) {
            case 'approved':
                $subject = 'Your FarmTradeX Account Has Been Approved';
                $line1 = 'Congratulations! Your trader account has been approved.';
                $line2 = 'You can now access all trading features.';
                $action = ['Login to FarmTradeX', route('login')];
                break;
            case 'rejected':
                $subject = 'Your FarmTradeX Account Was Rejected';
                $line1 = 'Unfortunately, your trader account was rejected.';
                $line2 = $this->remark ? 'Reason: ' . $this->remark : '';
                break;
            case 'disabled':
                $subject = 'Your FarmTradeX Account Has Been Disabled';
                $line1 = 'Your account has been disabled by the admin.';
                $line2 = $this->remark ? 'Reason: ' . $this->remark : '';
                break;
            case 'activated':
                $subject = 'Your FarmTradeX Account Has Been Reactivated';
                $line1 = 'Your account has been reactivated. You may now resume trading.';
                $line2 = '';
                $action = ['Login to FarmTradeX', route('login')];
                break;
        }

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Hello ' . $this->trader->trader_name . ',')
            ->line($line1);
        if ($line2) {
            $mail->line($line2);
        }
        if ($action) {
            $mail->action($action[0], $action[1]);
        }
        $mail->line('Thank you for using FarmTradeX!');

        return $mail;
    }
}
