<?php

namespace App\Observers;

use App\Events\OrderPlaced;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $this->clearReportCache();
        
        // Dispatch OrderPlaced event for email notification
        if ($order->buyer) {
            event(new OrderPlaced($order, $order->buyer));
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Only clear cache if payment status changed
        if ($order->isDirty('payment_status')) {
            $this->clearReportCache();
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        $this->clearReportCache();
    }

    /**
     * Clear report-related cache
     */
    protected function clearReportCache(): void
    {
        // Clear dashboard cache
        Cache::forget('dashboard_kpi_stats');
        Cache::forget('dashboard_sales_trend');
        Cache::forget('dashboard_category_data');
        Cache::forget('dashboard_top_products');

        // Clear sales analytics cache
        Cache::forget('sales_stats_month');
        Cache::forget('sales_stats_quarter');
        Cache::forget('sales_stats_year');
        Cache::forget('sales_trend_12months');
        Cache::forget('top_products_10');
        Cache::forget('sales_by_category');

        // Clear financial cache
        $fromDate = now()->startOfMonth()->format('Y-m-d');
        $toDate = now()->endOfMonth()->format('Y-m-d');
        Cache::forget('financial_stats_' . $fromDate . '_' . $toDate);
        Cache::forget('payment_breakdown_' . $fromDate . '_' . $toDate);
        Cache::forget('outstanding_receivables');
        Cache::forget('outstanding_payables');
        Cache::forget('monthly_financial_' . now()->year);

        // Clear buyer activity cache
        Cache::forget('buyer_activity_metrics_' . md5(''));
        Cache::forget('buyer_registration_trend_' . md5(''));

        // Clear customer analytics cache
        Cache::forget('repeat_customer_stats_' . md5(json_encode([])));
    }
}
