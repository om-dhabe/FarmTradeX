<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * Penalties - Track penalties for order cancellations after payment
     */
    public function up(): void
    {
        Schema::create('penalties', function (Blueprint $table) {
            $table->id();

            // Order References
            $table->foreignId('order_id')->constrained()->comment('Order with penalty');
            $table->foreignId('provisional_po_id')->nullable()->constrained();
            $table->foreignId('refund_id')->nullable()->constrained()->comment('Associated refund');

            // Penalty For
            $table->foreignId('trader_id')->constrained()->comment('Who is penalized');
            $table->enum('penalized_party', ['buyer', 'seller'])->comment('Who gets penalized');

            // Penalty Details
            $table->string('penalty_number', 50)->unique()->comment('PN-YYYYMMDD-XXXXX');
            $table->date('penalty_date');

            // Amount Calculation
            $table->decimal('order_amount', 15, 2)->comment('Total order amount');
            $table->decimal('penalty_percentage', 5, 2)->comment('Penalty % (configurable)');
            $table->decimal('penalty_amount', 10, 2)->comment('Calculated penalty');
            $table->decimal('gst_on_penalty', 10, 2)->default(0)->comment('GST on penalty if applicable');
            $table->decimal('total_penalty', 10, 2)->comment('Total penalty including GST');

            // Penalty Type & Reason
            $table->enum('penalty_type', [
                'cancellation_after_payment',
                'cancellation_after_dispatch',
                'late_delivery',
                'quality_issue',
                'breach_of_terms',
                'other'
            ])->comment('Type of violation');

            $table->text('penalty_reason')->comment('Detailed reason');

            // Status
            $table->enum('status', [
                'pending',
                'deducted',
                'waived',
                'disputed'
            ])->default('pending');

            // Deduction Tracking
            $table->timestamp('deducted_at')->nullable()->comment('When penalty was deducted');
            $table->foreignId('deducted_by')->nullable()->comment('Admin who deducted');

            // Waiver/Dispute
            $table->timestamp('waived_at')->nullable();
            $table->foreignId('waived_by')->nullable()->comment('Admin who waived penalty');
            $table->text('waiver_reason')->nullable();

            $table->boolean('is_disputed')->default(false);
            $table->text('dispute_reason')->nullable();
            $table->timestamp('disputed_at')->nullable();

            // Admin Remarks
            $table->text('admin_remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('penalty_number');
            $table->index(['order_id', 'status']);
            $table->index(['trader_id', 'penalized_party']);
            $table->index('refund_id');
            $table->index(['status', 'penalty_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penalties');
    }
};
