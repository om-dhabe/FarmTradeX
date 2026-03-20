<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * Creates payment tracking tables for buyer payments (receivables) and supplier payments (payables).
     * Based on legacy farmtradex system's offline payment processing model.
     */
    public function up(): void
    {
        // Buyer Payment Receipts - Track payments received from buyers
        Schema::create('buyer_payment_receipts', function (Blueprint $table) {
            $table->id();

            // Order References
            $table->foreignId('order_id')->comment('Order being paid for');
            $table->foreignId('buyer_id')->comment('Trader making payment');

            // Receipt Details
            $table->string('receipt_number', 50)->unique()->comment('Auto-generated receipt number');
            $table->date('receipt_date')->comment('Date payment was received');
            $table->decimal('received_amount', 15, 2)->comment('Amount received in this receipt');

            // Payment Method
            $table->enum('payment_mode', [
                'bank_transfer',
                'neft',
                'rtgs',
                'imps',
                'cheque',
                'demand_draft',
                'upi',
                'cash'
            ])->default('bank_transfer');
            $table->string('reference_number', 100)->nullable()->comment('Bank reference/cheque number');
            $table->string('bank_name', 100)->nullable();
            $table->date('instrument_date')->nullable()->comment('Cheque/DD date');

            // Verification
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->comment('Admin who verified');
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_remarks')->nullable();

            // Additional Details
            $table->text('remarks')->nullable();
            $table->string('attachment_path')->nullable()->comment('Payment proof upload');

            // Admin tracking
            $table->foreignId('created_by')->comment('Admin who recorded receipt');

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['order_id', 'buyer_id']);
            $table->index('receipt_number');
            $table->index('receipt_date');
            $table->index('verification_status');
        });

        // Supplier Payment Records - Track payments to be made to suppliers
        Schema::create('supplier_payment_records', function (Blueprint $table) {
            $table->id();

            // Order Item Reference (payment per supplier per order)
            $table->foreignId('order_id')->comment('Original order');
            $table->foreignId('trader_id')->comment('Supplier/seller to be paid');

            // Payment Calculation
            $table->decimal('order_amount', 15, 2)->comment('Total order value for this supplier');
            $table->decimal('commission_percentage', 5, 2)->default(0)->comment('Platform commission %');
            $table->decimal('commission_amount', 15, 2)->default(0)->comment('Commission deducted');
            $table->decimal('net_payable', 15, 2)->comment('Amount to pay supplier (after commission)');

            // Payment Status
            $table->enum('payment_status', ['pending', 'processing', 'paid', 'on_hold'])->default('pending');
            $table->date('payment_due_date')->nullable();
            $table->date('payment_date')->nullable()->comment('Actual payment date');

            // Payment Details
            $table->string('payment_reference', 100)->nullable()->comment('UTR/transaction reference');
            $table->string('payment_method', 50)->nullable();
            $table->text('payment_remarks')->nullable();

            // Goods Receipt Confirmation
            $table->boolean('goods_received_confirmed')->default(false)->comment('Buyer confirmed goods receipt');
            $table->date('goods_received_date')->nullable();
            $table->text('goods_receipt_notes')->nullable();

            // Admin tracking
            $table->foreignId('processed_by')->nullable()->comment('Admin who processed payment');
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['order_id', 'trader_id']);
            $table->index('payment_status');
            $table->index('payment_due_date');
            $table->index('goods_received_confirmed');
        });

        // Payment Status Summary - Quick lookup for order payment status
        Schema::create('order_payment_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->comment('One summary per order');

            // Buyer Payment (Receivable)
            $table->decimal('order_total', 15, 2)->comment('Total order amount');
            $table->decimal('total_received', 15, 2)->default(0)->comment('Total payments received');
            $table->decimal('balance_due', 15, 2)->default(0)->comment('Remaining balance');
            $table->integer('receipt_count')->default(0)->comment('Number of payment receipts');
            $table->enum('receivable_status', ['unpaid', 'partial', 'paid', 'overpaid'])->default('unpaid');

            // Supplier Payment (Payable)
            $table->decimal('total_payable', 15, 2)->default(0)->comment('Total to pay all suppliers');
            $table->decimal('total_paid_to_suppliers', 15, 2)->default(0)->comment('Total paid out');
            $table->decimal('supplier_balance', 15, 2)->default(0)->comment('Remaining to pay suppliers');
            $table->integer('paid_supplier_count')->default(0);
            $table->integer('pending_supplier_count')->default(0);
            $table->enum('payable_status', ['pending', 'partial', 'completed'])->default('pending');

            // Platform Revenue
            $table->decimal('total_commission', 15, 2)->default(0)->comment('Platform earnings');

            $table->timestamps();

            // Index
            $table->index(['receivable_status', 'payable_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_payment_summaries');
        Schema::dropIfExists('supplier_payment_records');
        Schema::dropIfExists('buyer_payment_receipts');
    }
};
