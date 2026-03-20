<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Enhance supplier_payment_records table with complete payment workflow
     */
    public function up(): void
    {
        Schema::table('supplier_payment_records', function (Blueprint $table) {
            // Add trader_order reference
            $table->foreignId('trader_order_id')->nullable()->after('order_id')
                ->constrained()->comment('Specific supplier order reference');

            // Bank Details for Payment
            $table->foreignId('bank_detail_id')->nullable()->after('trader_id')
                ->constrained()->comment('Supplier bank account for payment');

            // Payment Request by Supplier
            $table->boolean('payment_requested')->default(false)->after('payment_status')
                ->comment('Supplier requested payment');
            $table->timestamp('payment_requested_at')->nullable()->after('payment_requested');
            $table->text('payment_request_remarks')->nullable()->after('payment_requested_at');

            // Admin Approval
            $table->boolean('admin_approved')->default(false)->after('payment_request_remarks')
                ->comment('Admin approved payment release');
            $table->foreignId('approved_by')->nullable()->after('admin_approved')
                ->comment('Admin who approved');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('approval_remarks')->nullable()->after('approved_at');

            // Payment Gateway Transaction
            $table->foreignId('payment_transaction_id')->nullable()->after('payment_reference')
                ->constrained()->comment('Link to payment transaction if paid online');

            // UTR/Reference for bank transfers
            $table->string('utr_number', 100)->nullable()->after('payment_transaction_id')
                ->comment('UTR/Reference for NEFT/RTGS/IMPS');

            // Rejection Handling
            $table->boolean('is_rejected')->default(false)->after('admin_approved');
            $table->foreignId('rejected_by')->nullable()->after('is_rejected');
            $table->timestamp('rejected_at')->nullable()->after('rejected_by');
            $table->text('rejection_reason')->nullable()->after('rejected_at');

            // On Hold Reason
            $table->text('hold_reason')->nullable()->after('rejection_reason')
                ->comment('Why payment is on hold');

            // Indexes
            $table->index('trader_order_id');
            $table->index('bank_detail_id');
            $table->index(['payment_requested', 'payment_status']);
            $table->index(['admin_approved', 'payment_status']);
            $table->index('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supplier_payment_records', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['payment_requested', 'payment_status']);
            $table->dropIndex(['admin_approved', 'payment_status']);

            // Drop columns
            $table->dropColumn([
                'trader_order_id',
                'bank_detail_id',
                'payment_requested',
                'payment_requested_at',
                'payment_request_remarks',
                'admin_approved',
                'approved_by',
                'approved_at',
                'approval_remarks',
                'payment_transaction_id',
                'utr_number',
                'is_rejected',
                'rejected_by',
                'rejected_at',
                'rejection_reason',
                'hold_reason',
            ]);
        });
    }
};
