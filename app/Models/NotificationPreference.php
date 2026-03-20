<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'user_type',
        'notification_type',
        'channel',
        'enabled',
        'digest_mode',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    /**
     * Check if user wants to receive this notification
     *
     * @param int $userId
     * @param string $userType
     * @param string $notificationType
     * @return bool
     */
    public static function shouldSend(
        int $userId,
        string $userType,
        string $notificationType
    ): bool {
        // Check if notification is critical - always send critical notifications
        if (self::isCritical($notificationType)) {
            return true;
        }

        $preference = static::where([
            'user_id' => $userId,
            'user_type' => $userType,
            'notification_type' => $notificationType,
            'channel' => 'email',
        ])->first();

        // Default to enabled if no preference set
        return $preference ? $preference->enabled : true;
    }

    /**
     * Check if notification type is critical (always sent)
     *
     * @param string $notificationType
     * @return bool
     */
    public static function isCritical(string $notificationType): bool
    {
        return in_array($notificationType, [
            'order_placed',
            'payment_verified',
            'trader_order_assigned',
            'payment_released',
            'refund_processed',
        ]);
    }

    /**
     * Get user's digest mode for a notification type
     *
     * @param int $userId
     * @param string $userType
     * @param string $notificationType
     * @return string
     */
    public static function getDigestMode(
        int $userId,
        string $userType,
        string $notificationType
    ): string {
        $preference = static::where([
            'user_id' => $userId,
            'user_type' => $userType,
            'notification_type' => $notificationType,
            'channel' => 'email',
        ])->first();

        return $preference ? $preference->digest_mode : 'immediate';
    }
}
