<?php

namespace App\Console\Commands;

use App\Models\Cart;
use Illuminate\Console\Command;

class CleanupExpiredCarts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:cleanup-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired guest carts (older than 30 days)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting expired carts cleanup...');

        $deletedCount = Cart::cleanupExpired();

        if ($deletedCount > 0) {
            $this->info("Successfully deleted {$deletedCount} expired cart(s).");
        } else {
            $this->info('No expired carts found.');
        }

        return Command::SUCCESS;
    }
}
