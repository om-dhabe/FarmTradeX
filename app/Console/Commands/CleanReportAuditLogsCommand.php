<?php

namespace App\Console\Commands;

use App\Services\ReportAuditService;
use Illuminate\Console\Command;

class CleanReportAuditLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:clean-audit-logs {--days=90 : Number of days to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean old report audit logs';

    /**
     * Execute the console command.
     */
    public function handle(ReportAuditService $auditService): int
    {
        $days = (int) $this->option('days');
        
        $this->info("Cleaning audit logs older than {$days} days...");
        
        $deleted = $auditService->cleanOldLogs($days);
        
        $this->info("Deleted {$deleted} old audit log entries.");
        
        return Command::SUCCESS;
    }
}
