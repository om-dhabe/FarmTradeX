<?php

namespace App\Console\Commands;

use App\Models\ProvisionalPO;
use Illuminate\Console\Command;

class ExpireProvisionalPOsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ppo:expire-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire all pending provisional POs at end of day (11:59 PM)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting PPO expiration process...');

        // Find all PPOs that should be expired
        // Criteria: expires_at is past AND status is pending/approved awaiting payment
        $pposToExpire = ProvisionalPO::where('expires_at', '<', now())
            ->whereIn('status', [
                ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL,
                ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
            ])
            ->whereNull('order_id') // Not yet converted
            ->get();

        if ($pposToExpire->isEmpty()) {
            $this->info('No PPOs to expire.');
            return 0;
        }

        $expiredCount = 0;

        foreach ($pposToExpire as $ppo) {
            try {
                // Mark as expired
                $ppo->status = ProvisionalPO::STATUS_EXPIRED;
                $ppo->remarks = 'Automatically expired at end of day (' . now()->format('Y-m-d H:i:s') . ')';
                $ppo->save();

                $expiredCount++;
                $this->line("Expired PPO: {$ppo->po_number}");
            } catch (\Exception $e) {
                $this->error("Failed to expire PPO {$ppo->po_number}: {$e->getMessage()}");
            }
        }

        $this->info("Successfully expired {$expiredCount} PPO(s).");

        return 0;
    }
}
