<?php

namespace App\Observers;

use App\Models\Trader;
use Illuminate\Support\Facades\Cache;

class TraderObserver
{
    /**
     * Handle the Trader "created" event.
     */
    public function created(Trader $trader): void
    {
        $this->clearTraderCache();
    }

    /**
     * Handle the Trader "updated" event.
     */
    public function updated(Trader $trader): void
    {
        // Clear cache if approval status changed
        if ($trader->isDirty(['is_approved', 'approved_at', 'profile_status'])) {
            $this->clearTraderCache();
            $this->clearApprovalCache();
            
            // Dispatch notification events based on status change
            if ($trader->isDirty('profile_status')) {
                if ($trader->profile_status === 'approved') {
                    event(new \App\Events\TraderProfileApproved($trader));
                } elseif ($trader->profile_status === 'rejected') {
                    $reason = $trader->rejection_reason ?? 'Your profile did not meet our requirements. Please review and resubmit.';
                    event(new \App\Events\TraderProfileRejected($trader, $reason));
                }
            }
        }
    }

    /**
     * Handle the Trader "deleted" event.
     */
    public function deleted(Trader $trader): void
    {
        $this->clearTraderCache();
    }

    /**
     * Clear trader-related cache
     */
    protected function clearTraderCache(): void
    {
        // Clear buyer activity cache
        Cache::forget('buyer_activity_metrics_' . md5(''));
        Cache::forget('buyer_registration_trend_' . md5(''));

        // Clear customer analytics cache
        Cache::forget('repeat_customer_stats_' . md5(json_encode([])));
    }

    /**
     * Clear approval analytics cache
     */
    protected function clearApprovalCache(): void
    {
        // Clear approval analytics cache
        // Note: In production, consider using cache tags for more efficient clearing
        Cache::flush(); // This is aggressive but ensures consistency
    }
}
