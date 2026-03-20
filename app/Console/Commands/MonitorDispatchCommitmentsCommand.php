<?php

namespace App\Console\Commands;

use App\Models\TraderOrder;
use Illuminate\Console\Command;

class MonitorDispatchCommitmentsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dispatch:monitor-commitments';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor seller dispatch commitments and flag overdue dispatches';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting dispatch commitment monitoring...');

        // Find all trader orders with committed dispatch date that are overdue
        $overdueOrders = TraderOrder::whereNotNull('committed_dispatch_date')
            ->where('committed_dispatch_date', '<', now()->toDateString())
            ->whereNull('actual_dispatch_date')
            ->whereIn('fulfillment_status', ['confirmed', 'processing'])
            ->where('dispatch_overdue', false)
            ->get();

        if ($overdueOrders->isEmpty()) {
            $this->info('No overdue dispatches found.');
            return 0;
        }

        $flaggedCount = 0;

        foreach ($overdueOrders as $order) {
            try {
                // Mark as overdue
                $order->update([
                    'dispatch_overdue' => true,
                    'dispatch_overdue_notified_at' => now(),
                ]);

                $flaggedCount++;
                $this->line("Flagged overdue: {$order->trader_order_number} (Committed: {$order->committed_dispatch_date})");

                // TODO: Send notification to admin and seller
                
            } catch (\Exception $e) {
                $this->error("Failed to flag order {$order->trader_order_number}: {$e->getMessage()}");
            }
        }

        $this->info("Successfully flagged {$flaggedCount} overdue dispatch(es).");

        return 0;
    }
}
