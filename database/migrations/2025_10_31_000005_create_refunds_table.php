<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Refunds - Track refund processing for cancelled orders
     */
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();

            // Order References
            $table->foreignId('order_id')->constrained()->comment('Order being refunded');
            $table->foreignId('provisional_po_id')->nullable()->constrained()->comment('If PO cancelled before conversion');
            $table->foreignId('buyer_id')->constrained('traders')->comment('Buyer receiving refund');

            // Original Payment Reference
            $table->foreignId('payment_transaction_id')->nullable()->constrained()->comment('Original payment');
            $table->foreignId('buyer_payment_receipt_id')->nullable()->constrained()->comment('Original receipt');

            // Refund Details
            $table->string('refund_number', 50)->unique()->comment('RF-YYYYMMDD-XXXXX');
            $table->date('refund_date')->comment('Refund processing date');

            // Amount Calculation
            $table->decimal('original_amount', 15, 2)->comment('Original payment amount');
            $table->decimal('refund_amount', 15, 2)->comment('Amount being refunded');
            $table->decimal('penalty_amount', 10, 2)->default(0)->comment('Cancellation penalty deducted');
            $table->decimal('processing_fee', 10, 2)->default(0)->comment('Gateway/processing fee deducted');
            $table->decimal('net_refund', 15, 2)->comment('Final refund to buyer');

            // Refund Type
            $table->enum('refund_type', [
                'full',
                'partial',
                'cancellation',
                'force_close',
                'goods_return'
            ])->comment('Reason for refund');

            // Status Tracking
            $table->enum('status', [
                'pending',
                'processing',
                'approved',
                'completed',
                'failed',
                'rejected'
            ])->default('pending');

            // Refund Method
            $table->enum('refund_method', [
                'gateway_reversal',
                'bank_transfer',
                'neft',
                'rtgs',
                'imps',
                'upi',
                'cheque'
            ])->nullable();
            $table->string('refund_reference', 100)->nullable()->comment('UTR/transaction reference');

            // Gateway Refund
            $table->string('gateway_refund_id', 200)->nullable()->comment('Gateway refund ID');
            $table->json('gateway_refund_response')->nullable();

            // Bank Details (if bank transfer)
            $table->foreignId('bank_detail_id')->nullable()->constrained()->comment('Buyer bank for refund');

            // Timestamps
            $table->timestamp('requested_at')->nullable()->comment('When refund was requested');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Admin Tracking
            $table->foreignId('requested_by')->nullable()->comment('Who initiated refund (buyer/admin)');
            $table->foreignId('approved_by')->nullable()->comment('Admin who approved');
            $table->foreignId('processed_by')->nullable()->comment('Admin who processed');

            // Reason & Remarks
            $table->text('refund_reason')->comment('Cancellation reason');
            $table->text('admin_remarks')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('refund_number');
            $table->index(['order_id', 'status']);
            $table->index(['buyer_id', 'status']);
            $table->index('payment_transaction_id');
            $table->index(['status', 'refund_date']);
            $table->index('refund_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
