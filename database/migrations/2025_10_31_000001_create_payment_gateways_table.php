<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Payment Gateway Configuration Table
     * Stores API credentials and settings for payment gateways like Razorpay, Stripe, PayU
     */
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();

            // Gateway Details
            $table->string('name', 100)->comment('Razorpay, Stripe, PayU, etc');
            $table->string('code', 50)->unique()->comment('razorpay, stripe, payu');
            $table->text('description')->nullable();

            // Configuration
            $table->text('api_key')->nullable()->comment('Encrypted API key');
            $table->text('api_secret')->nullable()->comment('Encrypted API secret');
            $table->text('webhook_secret')->nullable()->comment('Webhook verification secret');
            $table->json('additional_config')->nullable()->comment('Gateway-specific settings');

            // Environment & Status
            $table->enum('environment', ['sandbox', 'production'])->default('sandbox');
            $table->boolean('is_active')->default(false)->comment('Enable/disable gateway');
            $table->boolean('is_default')->default(false)->comment('Default gateway for payments');

            // Payment Methods Supported
            $table->boolean('supports_upi')->default(false);
            $table->boolean('supports_netbanking')->default(false);
            $table->boolean('supports_cards')->default(false);
            $table->boolean('supports_wallets')->default(false);

            // Fee Structure
            $table->decimal('transaction_fee_percentage', 5, 2)->default(0)->comment('Gateway fee %');
            $table->decimal('transaction_fee_flat', 10, 2)->default(0)->comment('Flat fee per transaction');

            // Order & Display
            $table->integer('display_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('code');
            $table->index(['is_active', 'environment']);
            $table->index('is_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
