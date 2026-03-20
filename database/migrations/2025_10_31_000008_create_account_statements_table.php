<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Account Statements - Track for generating periodic account statements
     */
    public function up(): void
    {
        Schema::create('account_statements', function (Blueprint $table) {
            $table->id();

            // Trader Reference
            $table->foreignId('trader_id')->constrained()->comment('Statement for which trader');

            // Statement Details
            $table->string('statement_number', 50)->unique()->comment('AS-TRADERID-YYYYMM');
            $table->date('from_date')->comment('Statement period start');
            $table->date('to_date')->comment('Statement period end');
            $table->enum('period_type', ['monthly', 'quarterly', 'custom'])->default('monthly');

            // Financial Summary
            $table->decimal('opening_balance', 15, 2)->default(0)->comment('Balance at period start');
            $table->decimal('total_purchases', 15, 2)->default(0)->comment('Total orders placed (for buyers)');
            $table->decimal('total_sales', 15, 2)->default(0)->comment('Total orders received (for sellers)');
            $table->decimal('total_payments_made', 15, 2)->default(0)->comment('Payments made');
            $table->decimal('total_payments_received', 15, 2)->default(0)->comment('Payments received');
            $table->decimal('total_refunds', 15, 2)->default(0)->comment('Refunds given/received');
            $table->decimal('total_commission', 15, 2)->default(0)->comment('Commission charged (sellers)');
            $table->decimal('total_penalties', 15, 2)->default(0)->comment('Penalties levied');
            $table->decimal('closing_balance', 15, 2)->default(0)->comment('Balance at period end');

            // Transaction Counts
            $table->integer('order_count')->default(0);
            $table->integer('payment_count')->default(0);
            $table->integer('refund_count')->default(0);

            // Status
            $table->enum('status', ['draft', 'generated', 'sent', 'downloaded'])->default('draft');
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->integer('download_count')->default(0);
            $table->timestamp('last_downloaded_at')->nullable();

            // PDF Storage
            $table->string('pdf_path')->nullable()->comment('Generated statement PDF');

            // Admin Tracking
            $table->foreignId('generated_by')->nullable()->comment('Admin who generated statement');
            $table->foreignId('sent_by')->nullable()->comment('Admin who sent statement');

            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('statement_number');
            $table->index(['trader_id', 'from_date', 'to_date']);
            $table->index(['trader_id', 'status']);
            $table->index(['status', 'period_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_statements');
    }
};
