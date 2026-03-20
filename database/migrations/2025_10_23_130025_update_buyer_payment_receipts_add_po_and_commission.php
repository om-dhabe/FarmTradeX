<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('buyer_payment_receipts', function (Blueprint $table) {
            // Link to ProvisionalPO (payment submitted before order creation)
            $table->foreignId('provisional_po_id')->nullable()->after('order_id')
                ->comment('Provisional PO being paid for (before order creation)');

            // Make order_id nullable since payment is initially against PO
            $table->foreignId('order_id')->nullable()->change();

            // Commission tracking (calculated from SubCategory.our_margin)
            $table->decimal('order_subtotal', 15, 2)->nullable()->after('received_amount')
                ->comment('Order subtotal before commission');
            $table->decimal('commission_rate', 5, 2)->default(0)->after('order_subtotal')
                ->comment('Platform commission % from subcategory');
            $table->decimal('commission_amount', 15, 2)->default(0)->after('commission_rate')
                ->comment('Commission deducted (order_subtotal * commission_rate / 100)');
            $table->decimal('net_payable', 15, 2)->nullable()->after('commission_amount')
                ->comment('Amount payable to suppliers after commission deduction');

            // Payment submission by buyer (not admin)
            $table->foreignId('submitted_by')->nullable()->after('created_by')
                ->comment('Buyer/trader who submitted payment proof');
            $table->timestamp('submitted_at')->nullable()->after('submitted_by')
                ->comment('When buyer submitted payment proof');

            // Indexes
            $table->index('provisional_po_id');
            $table->index('submitted_by');
            $table->index('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buyer_payment_receipts', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['provisional_po_id']);
            $table->dropIndex(['submitted_by']);
            $table->dropIndex(['submitted_at']);

            // Drop columns
            $table->dropColumn([
                'provisional_po_id',
                'order_subtotal',
                'commission_rate',
                'commission_amount',
                'net_payable',
                'submitted_by',
                'submitted_at',
            ]);

            // Revert order_id to non-nullable
            $table->foreignId('order_id')->nullable(false)->change();
        });
    }
};
