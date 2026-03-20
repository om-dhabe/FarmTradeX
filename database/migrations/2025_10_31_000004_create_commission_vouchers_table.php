<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Commission Vouchers - Platform commission earned from each order
     */
    public function up(): void
    {
        Schema::create('commission_vouchers', function (Blueprint $table) {
            $table->id();

            // Order References
            $table->foreignId('order_id')->constrained()->comment('Order reference');
            $table->foreignId('trader_order_id')->nullable()->constrained()->comment('Supplier order');
            $table->foreignId('trader_id')->constrained()->comment('Supplier from whom commission earned');

            // Voucher Details
            $table->string('voucher_number', 50)->unique()->comment('CV-YYYYMMDD-XXXXX');
            $table->date('voucher_date')->comment('Commission calculation date');

            // Commission Calculation
            $table->decimal('order_subtotal', 15, 2)->comment('Supplier order amount before commission');
            $table->decimal('commission_rate', 5, 2)->comment('Platform commission % from subcategory');
            $table->decimal('commission_amount', 15, 2)->comment('Commission earned');
            $table->decimal('gst_on_commission', 10, 2)->default(0)->comment('GST on commission (18%)');
            $table->decimal('total_commission', 15, 2)->comment('Commission + GST');

            // Payment Status
            $table->enum('status', ['draft', 'generated', 'sent', 'acknowledged'])->default('generated');
            $table->timestamp('sent_at')->nullable()->comment('When voucher was sent to seller');
            $table->timestamp('acknowledged_at')->nullable()->comment('When seller acknowledged');

            // PDF Storage
            $table->string('pdf_path')->nullable()->comment('Generated voucher PDF');

            // Notes
            $table->text('remarks')->nullable();

            // Admin Tracking
            $table->foreignId('generated_by')->nullable()->comment('Admin who generated voucher');
            $table->foreignId('sent_by')->nullable()->comment('Admin who sent voucher');

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('voucher_number');
            $table->index(['order_id', 'trader_id']);
            $table->index('trader_order_id');
            $table->index(['trader_id', 'status']);
            $table->index(['status', 'voucher_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_vouchers');
    }
};
