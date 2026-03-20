<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Payment Transactions - Track all online payment gateway transactions
     */
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            // Order Reference
            $table->foreignId('provisional_po_id')->nullable()->constrained()->comment('PO being paid');
            $table->foreignId('order_id')->nullable()->constrained()->comment('Order after PO conversion');
            $table->foreignId('buyer_id')->constrained('traders')->comment('Buyer making payment');

            // Gateway Information
            $table->foreignId('payment_gateway_id')->constrained()->comment('Gateway used');
            $table->string('gateway_code', 50)->comment('razorpay, stripe, etc');

            // Transaction Details
            $table->string('transaction_id', 100)->unique()->comment('Our internal transaction ID');
            $table->string('gateway_transaction_id', 200)->nullable()->comment('Gateway reference ID');
            $table->string('gateway_order_id', 200)->nullable()->comment('Gateway order ID');
            $table->string('gateway_payment_id', 200)->nullable()->comment('Gateway payment ID');

            // Amount Details
            $table->decimal('amount', 15, 2)->comment('Transaction amount');
            $table->decimal('gateway_fee', 10, 2)->default(0)->comment('Gateway charges');
            $table->decimal('net_amount', 15, 2)->comment('Amount after gateway fee');
            $table->string('currency', 3)->default('INR');

            // Status Tracking
            $table->enum('status', [
                'initiated',
                'pending',
                'processing',
                'success',
                'failed',
                'cancelled',
                'refunded',
                'partially_refunded'
            ])->default('initiated');

            // Payment Method Used
            $table->string('payment_method', 50)->nullable()->comment('upi, netbanking, card, wallet');
            $table->json('payment_method_details')->nullable()->comment('UPI ID, card last 4, etc');

            // Timestamps
            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();

            // Callback & Response
            $table->json('gateway_request')->nullable()->comment('Request sent to gateway');
            $table->json('gateway_response')->nullable()->comment('Response from gateway');
            $table->text('callback_url')->nullable();
            $table->text('return_url')->nullable();

            // Error Handling
            $table->string('error_code', 50)->nullable();
            $table->text('error_message')->nullable();
            $table->integer('retry_count')->default(0);

            // Customer Details (for gateway)
            $table->string('customer_name', 100)->nullable();
            $table->string('customer_email', 100)->nullable();
            $table->string('customer_phone', 20)->nullable();

            // IP & Device
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['provisional_po_id', 'status']);
            $table->index(['order_id', 'status']);
            $table->index(['buyer_id', 'status']);
            $table->index('gateway_transaction_id');
            $table->index('gateway_payment_id');
            $table->index('transaction_id');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
