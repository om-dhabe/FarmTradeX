<?php

namespace App\Observers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        $this->clearProductCache();
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        // Clear cache if approval status changed
        if ($product->isDirty(['is_approved', 'approved_at', 'approval_status'])) {
            $this->clearProductCache();
            $this->clearApprovalCache();
            
            // Dispatch notification events based on status change
            if ($product->isDirty('approval_status')) {
                if ($product->approval_status === 'approved') {
                    event(new \App\Events\ProductApproved($product));
                } elseif ($product->approval_status === 'rejected') {
                    $reason = $product->rejection_reason ?? 'Your product did not meet our quality standards. Please review and resubmit.';
                    event(new \App\Events\ProductRejected($product, $reason));
                }
            }
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        $this->clearProductCache();
    }

    /**
     * Clear product-related cache
     */
    protected function clearProductCache(): void
    {
        // Clear top products cache
        Cache::forget('top_products_10');
        Cache::forget('dashboard_top_products');
        
        // Clear sales by category cache
        Cache::forget('sales_by_category');
        Cache::forget('dashboard_category_data');
    }

    /**
     * Clear approval analytics cache
     */
    protected function clearApprovalCache(): void
    {
        // Clear approval analytics cache
        // Note: In production, consider using cache tags for more efficient clearing
    }
}
