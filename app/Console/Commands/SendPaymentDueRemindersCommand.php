<?php

namespace App\Console\Commands;

use App\Events\PaymentDueReminder;
use App\Models\SupplierPaymentRecord;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendPaymentDueRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'payments:send-due-reminders';

    /**
     * The console command description.
     */
    protected $description = 'Send payment due reminders to traders for upcoming and overdue payments';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Checking for payment due reminders...');

        // Get payments that are due within 3 days or overdue
        $dueDate = Carbon::now()->addDays(3);
        
        $paymentRecords = SupplierPaymentRecord::with(['trader', 'order', 'traderOrder'])
            ->where('payment_status', '!=', SupplierPaymentRecord::STATUS_PAID)
            ->whereNotNull('payment_due_date')
            ->where('payment_due_date', '<=', $dueDate)
            ->where('admin_approved', true)
            ->get();

        if ($paymentRecords->isEmpty()) {
            $this->info('No payment due reminders to send.');
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($paymentRecords as $paymentRecord) {
            // Dispatch payment due reminder event
            event(new PaymentDueReminder($paymentRecord));
            $count++;
            
            $this->info("Sent reminder for payment #{$paymentRecord->id} to {$paymentRecord->trader->name}");
        }

        $this->info("Sent {$count} payment due reminders.");

        return Command::SUCCESS;
    }
}
