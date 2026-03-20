<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Trader;
use App\Models\BankDetail;
use App\Models\StatutoryDetail;

class MigrateProfileCompletionData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profile:migrate-completion-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing profile completion data to separate bank_details and statutory_details tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration of profile completion data...');

        $traders = Trader::whereNotNull('profile_completion_data')
            ->where('profile_completion_status', '!=', 'incomplete')
            ->get();

        $this->info("Found {$traders->count()} traders with profile completion data.");

        $migrated = 0;
        $skipped = 0;

        foreach ($traders as $trader) {
            try {
                $profileData = $trader->profile_completion_data;

                if (!is_array($profileData)) {
                    $this->warn("Skipping trader {$trader->id}: Invalid profile data");
                    $skipped++;
                    continue;
                }

                // Migrate bank details
                if (isset($profileData['bank_details'])) {
                    $this->migrateBankDetails($trader, $profileData);
                }

                // Migrate statutory details
                if (isset($profileData['business_info'])) {
                    $this->migrateStatutoryDetails($trader, $profileData);
                }

                $migrated++;
                $this->info("Migrated data for trader: {$trader->trader_name} (ID: {$trader->id})");

            } catch (\Exception $e) {
                $this->error("Error migrating trader {$trader->id}: " . $e->getMessage());
                $skipped++;
            }
        }

        $this->info("Migration completed!");
        $this->info("Migrated: {$migrated} traders");
        $this->info("Skipped: {$skipped} traders");

        return Command::SUCCESS;
    }

    private function migrateBankDetails($trader, $profileData)
    {
        $bankData = $profileData['bank_details'];
        $personalInfo = $profileData['personal_info'] ?? [];

        BankDetail::updateOrCreate(
            ['trader_id' => $trader->id],
            [
                'bank_name' => $bankData['bank_name'] ?? null,
                'account_holder_name' => $personalInfo['full_name'] ?? $trader->trader_name,
                'account_number' => $bankData['account_number'] ?? null,
                'ifsc_code' => $bankData['ifsc_code'] ?? null,
                'branch_name' => $bankData['branch_name'] ?? 'Main Branch',
                'account_type' => 1, // Savings
                'account_verified' => false,
            ]
        );
    }

    private function migrateStatutoryDetails($trader, $profileData)
    {
        $businessInfo = $profileData['business_info'];

        StatutoryDetail::updateOrCreate(
            ['trader_id' => $trader->id],
            [
                'pan_number' => $businessInfo['pan_number'] ?? $trader->pan_number ?? null,
                'gst_number' => $businessInfo['gst_number'] ?? $trader->gst_number ?? null,
                'company_name' => $businessInfo['business_name'] ?? $trader->organization_name,
                'verification_status' => 0, // Pending
            ]
        );
    }
}
