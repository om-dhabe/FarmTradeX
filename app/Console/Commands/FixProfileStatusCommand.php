<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Trader;

class FixProfileStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profile:fix-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix profile completion status for approved users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Find users who are approved but have incorrect profile_completion_status
        $usersToFix = Trader::where('is_approved', true)
            ->where('profile_completion_status', '!=', Trader::COMPLETION_APPROVED)
            ->get();

        if ($usersToFix->isEmpty()) {
            $this->info('No users need status fixing.');
            return 0;
        }

        $this->info("Found {$usersToFix->count()} users with mismatched status:");
        
        foreach ($usersToFix as $user) {
            $this->line("- {$user->email} (Status: {$user->profile_completion_status}, Approved: Y)");
        }

        if ($this->confirm('Fix these users\' profile completion status?')) {
            foreach ($usersToFix as $user) {
                $user->update([
                    'profile_completion_status' => Trader::COMPLETION_APPROVED,
                    'profile_approved_at' => $user->profile_approved_at ?? $user->approved_at ?? now(),
                ]);
            }
            
            $this->info("Successfully fixed {$usersToFix->count()} users' status.");
        }

        return 0;
    }
}
