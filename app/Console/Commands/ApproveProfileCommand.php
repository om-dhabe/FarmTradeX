<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Trader;

class ApproveProfileCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profile:approve {email? : Email of trader to approve}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Approve pending trader profiles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        if ($email) {
            // Approve specific trader
            $trader = Trader::where('email', $email)->first();
            
            if (!$trader) {
                $this->error("Trader with email {$email} not found.");
                return 1;
            }
            
            if ($trader->profile_completion_status === Trader::COMPLETION_APPROVED) {
                $this->info("Trader {$email} is already approved.");
                return 0;
            }
            
            $trader->update([
                'profile_completion_status' => Trader::COMPLETION_APPROVED,
                'profile_approved_at' => now(),
                'is_approved' => true,
            ]);
            
            $this->info("Successfully approved profile for {$email}");
            
        } else {
            // Show all pending profiles and approve them
            $pendingTraders = Trader::where('profile_completion_status', Trader::COMPLETION_PENDING_APPROVAL)->get();
            
            if ($pendingTraders->isEmpty()) {
                $this->info('No pending profiles found.');
                return 0;
            }
            
            $this->info("Found {$pendingTraders->count()} pending profiles:");
            
            foreach ($pendingTraders as $trader) {
                $this->line("- {$trader->email} (ID: {$trader->id})");
            }
            
            if ($this->confirm('Do you want to approve all pending profiles?')) {
                foreach ($pendingTraders as $trader) {
                    $trader->update([
                        'profile_completion_status' => Trader::COMPLETION_APPROVED,
                        'profile_approved_at' => now(),
                        'is_approved' => true,
                    ]);
                }
                
                $this->info("Successfully approved {$pendingTraders->count()} profiles.");
            }
        }
        
        return 0;
    }
}
