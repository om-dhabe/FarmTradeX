<?php

namespace App\Console\Commands;

use App\Models\TraderOrder;
use Illuminate\Console\Command;

class SyncTraderOrderStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:sync-trader-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync TraderOrder fulfillment status to OrderItems shipment_flag and parent Order status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting sync of TraderOrder statuses to OrderItems...');

        $traderOrders = TraderOrder::with(['items', 'parentOrder'])->get();
        $synced = 0;

        foreach ($traderOrders as $traderOrder) {
            // Map fulfillment_status to shipment_flag
            $shipmentFlag = match ($traderOrder->fulfillment_status) {
                'pending', 'confirmed', 'processing' => 0, // Not Shipped
                'shipped' => 1, // Shipped
                'delivered' => 2, // Received
                default => 0,
            };

            // Update all order items
            $updated = $traderOrder->items()->update([
                'fulfillment_status' => $traderOrder->fulfillment_status,
                'shipment_flag' => $shipmentFlag,
            ]);

            if ($updated > 0) {
                $synced++;
                $this->line("Synced TraderOrder #{$traderOrder->id} ({$traderOrder->trader_order_number}) - {$updated} items updated");
            }
        }

        $this->info("Sync complete! {$synced} trader orders synced.");

        // Now sync parent order statuses
        $this->info('Syncing parent order statuses...');
        
        foreach ($traderOrders->groupBy('parent_order_id') as $parentOrderId => $orders) {
            if (!$parentOrderId) continue;

            $parentOrder = $orders->first()->parentOrder;
            if (!$parentOrder) continue;

            // Check if all are delivered
            if ($orders->every(fn($to) => $to->fulfillment_status === 'delivered')) {
                $parentOrder->updateStatus('delivered', 'All items delivered - synced by command', null, 'system');
                $this->line("Parent Order #{$parentOrder->id} ({$parentOrder->order_number}) -> delivered");
            }
            // Check if all are shipped
            elseif ($orders->every(fn($to) => in_array($to->fulfillment_status, ['shipped', 'delivered']))) {
                if ($parentOrder->order_status !== 'shipped' && $parentOrder->order_status !== 'delivered') {
                    $parentOrder->updateStatus('shipped', 'All items shipped - synced by command', null, 'system');
                    $this->line("Parent Order #{$parentOrder->id} ({$parentOrder->order_number}) -> shipped");
                }
            }
        }

        $this->info('All done!');
        return 0;
    }
}
