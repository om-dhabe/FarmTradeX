<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add indexes to optimize report queries for the Reports & Analytics feature.
     * These indexes improve performance for date range filtering, status filtering,
     * and common multi-column queries used in reports.
     */
    public function up(): void
    {
        // Add indexes to orders table
        Schema::table('orders', function (Blueprint $table) {
            // Index for date range filtering in reports
            $table->index('created_at', 'idx_orders_created_at');
            
            // Composite index for buyer reports with date filtering
            $table->index(['buyer_id', 'created_at'], 'idx_orders_buyer_created');
            
            // Composite index for status and date filtering
            $table->index(['order_status', 'created_at'], 'idx_orders_status_created');
        });

        // Add indexes to trader_orders table
        Schema::table('trader_orders', function (Blueprint $table) {
            // Indexes for shipment date filtering
            $table->index('shipped_at', 'idx_trader_orders_shipped_at');
            $table->index('delivered_at', 'idx_trader_orders_delivered_at');
            
            // Composite index for seller reports with shipment dates
            $table->index(['trader_id', 'shipped_at'], 'idx_trader_orders_trader_shipped');
            
            // Composite index for fulfillment status with dates
            $table->index(['fulfillment_status', 'created_at'], 'idx_trader_orders_status_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_created_at');
            $table->dropIndex('idx_orders_buyer_created');
            $table->dropIndex('idx_orders_status_created');
        });

        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropIndex('idx_trader_orders_shipped_at');
            $table->dropIndex('idx_trader_orders_delivered_at');
            $table->dropIndex('idx_trader_orders_trader_shipped');
            $table->dropIndex('idx_trader_orders_status_created');
        });
    }
};
