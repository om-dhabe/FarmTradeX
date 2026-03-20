<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ProductInventory;
use App\Models\User;
use App\Notifications\InventoryExpiredNotification; // Will create this next
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckInventoryExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired inventory and mark as inactive';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting inventory expiry check...');
        Log::error('DEBUG: Starting inventory expiry check... Time: ' . Carbon::now());

        $expiredItems = ProductInventory::where('status', 'active')
            ->where('valid_until', '<', Carbon::now())
            ->get();
            
        Log::error('DEBUG: Found expired items count: ' . $expiredItems->count());

        if ($expiredItems->isEmpty()) {
            $this->info('No expired inventory found.');
            return;
        }

        $count = 0;
        foreach ($expiredItems as $item) {
            try {
                // Mark as inactive
                $item->expire();
                
                // Notify logic here (simple log for now, can be expanded to proper Notification class)
                Log::info("Inventory item {$item->id} expired. Product: {$item->product_id}");

                // Notify Seller
                if ($item->product && $item->product->trader) {
                    $item->product->trader->notify(new InventoryExpiredNotification($item));
                    Log::info("Notification sent to trader {$item->product->trader->id}");
                }

                $count++;
            } catch (\Exception $e) {
                Log::error("Failed to expire inventory item {$item->id}: " . $e->getMessage());
            }
        }

        // --- Generate Admin Report Stats ---
        $totalActive = ProductInventory::activeStatus()->count();
        $expiringSoon = ProductInventory::activeStatus()
            ->where('valid_until', '<=', Carbon::now()->addDays(3))
            ->count();
        
        $stats = [
            'expired_count' => $count,
            'expiring_soon_count' => $expiringSoon,
            'total_active' => $totalActive,
        ];

        // Notify Admin (using the first admin found or a specific admin email setting)
        // For now, we'll notify the Super Admin (id 1) or a configured email
        // Adjust this finding logic based on your Admin User model/structure
        $admin = \App\Models\AdminUser::first(); 
        if ($admin) {
            $admin->notify(new \App\Notifications\InventoryDailyReportNotification($stats));
            $this->info("Daily report sent to Admin.");
        }

        $this->info("Processed {$count} expired items.");
    }
}
