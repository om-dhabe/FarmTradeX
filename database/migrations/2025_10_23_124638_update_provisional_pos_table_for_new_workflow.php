<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('provisional_pos', function (Blueprint $table) {
            // Update status column comment to reflect new workflow statuses
            // 1=Pending Admin Approval, 2=Approved Awaiting Payment, 3=Payment Submitted,
            // 4=Payment Verified, 5=Converted to Order, 6=Rejected, 7=Cancelled, 8=Expired
            $table->tinyInteger('status')->default(1)
                ->comment('1=Pending Admin Approval, 2=Approved Awaiting Payment, 3=Payment Submitted, 4=Payment Verified, 5=Converted to Order, 6=Rejected, 7=Cancelled, 8=Expired')
                ->change();

            // Admin approval tracking
            $table->foreignId('admin_approved_by')->nullable()->after('status')
                ->comment('Admin who approved the PO');
            $table->timestamp('admin_approved_at')->nullable()->after('admin_approved_by')
                ->comment('When admin approved');
            $table->text('admin_approval_notes')->nullable()->after('admin_approved_at')
                ->comment('Admin notes during approval');

            // Admin rejection tracking
            $table->foreignId('admin_rejected_by')->nullable()->after('admin_approval_notes')
                ->comment('Admin who rejected the PO');
            $table->timestamp('admin_rejected_at')->nullable()->after('admin_rejected_by')
                ->comment('When admin rejected');
            $table->text('admin_rejection_reason')->nullable()->after('admin_rejected_at')
                ->comment('Reason for rejection');

            // Payment submission tracking (buyer submits payment proof)
            $table->string('payment_proof_path')->nullable()->after('admin_rejection_reason')
                ->comment('Path to uploaded payment proof document');
            $table->decimal('paid_amount', 15, 2)->nullable()->after('payment_proof_path')
                ->comment('Amount paid by buyer');
            $table->string('payment_reference_number', 100)->nullable()->after('paid_amount')
                ->comment('UTR/Transaction reference from buyer');
            $table->text('payment_notes')->nullable()->after('payment_reference_number')
                ->comment('Payment notes from buyer');
            $table->timestamp('payment_submitted_at')->nullable()->after('payment_notes')
                ->comment('When buyer submitted payment proof');

            // Payment verification tracking (admin verifies payment)
            $table->foreignId('payment_verified_by')->nullable()->after('payment_submitted_at')
                ->comment('Admin who verified payment');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_verified_by')
                ->comment('When admin verified payment');
            $table->text('payment_verification_notes')->nullable()->after('payment_verified_at')
                ->comment('Admin notes during verification');

            // Indexes for new columns
            $table->index('admin_approved_by');
            $table->index('admin_rejected_by');
            $table->index('payment_verified_by');
            $table->index('admin_approved_at');
            $table->index('payment_verified_at');
        });

        // Update existing records: Keep status=1 (was PENDING, now PENDING_ADMIN_APPROVAL)
        // Status=2 (was PAID) becomes STATUS_PAYMENT_VERIFIED (4) since old system auto-converted
        DB::table('provisional_pos')
            ->where('status', 2)
            ->update(['status' => 4]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provisional_pos', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['admin_approved_by']);
            $table->dropIndex(['admin_rejected_by']);
            $table->dropIndex(['payment_verified_by']);
            $table->dropIndex(['admin_approved_at']);
            $table->dropIndex(['payment_verified_at']);

            // Drop columns
            $table->dropColumn([
                'admin_approved_by',
                'admin_approved_at',
                'admin_approval_notes',
                'admin_rejected_by',
                'admin_rejected_at',
                'admin_rejection_reason',
                'payment_proof_path',
                'paid_amount',
                'payment_reference_number',
                'payment_notes',
                'payment_submitted_at',
                'payment_verified_by',
                'payment_verified_at',
                'payment_verification_notes',
            ]);

            // Revert status column comment
            $table->tinyInteger('status')->default(1)
                ->comment('1=Pending Payment, 2=Paid, 3=Cancelled, 4=Expired')
                ->change();
        });

        // Revert status values back to old system
        DB::table('provisional_pos')
            ->where('status', 4)
            ->update(['status' => 2]);
    }
};
