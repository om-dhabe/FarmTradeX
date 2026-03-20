<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_reassignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('trader_order_id')->nullable()->constrained('trader_orders')->onDelete('set null');
            $table->foreignId('original_seller_id')->constrained('traders')->onDelete('cascade');
            $table->foreignId('new_seller_id')->constrained('traders')->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('traders')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('admin_users')->onDelete('cascade');
            
            // Pricing details
            $table->decimal('original_amount', 10, 2);
            $table->decimal('new_amount', 10, 2);
            $table->decimal('price_difference', 10, 2)->default(0);
            
            // Buyer consent
            $table->enum('buyer_consent_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->datetime('buyer_consent_requested_at')->nullable();
            $table->datetime('buyer_consent_responded_at')->nullable();
            $table->text('buyer_remarks')->nullable();
            
            // Admin details
            $table->text('admin_reason')->nullable();
            $table->text('admin_remarks')->nullable();
            
            // Seller failure details
            $table->text('seller_failure_reason')->nullable();
            $table->datetime('seller_failure_reported_at')->nullable();
            
            // Reassignment status
            $table->enum('status', ['pending_consent', 'approved', 'rejected', 'completed', 'cancelled'])->default('pending_consent');
            $table->datetime('completed_at')->nullable();
            $table->datetime('cancelled_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('buyer_consent_status');
            $table->index('status');
            $table->index(['order_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_reassignments');
    }
};
