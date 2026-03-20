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
        Schema::table('trader_orders', function (Blueprint $table) {
            // Add committed dispatch date - seller's commitment for dispatch
            $table->date('committed_dispatch_date')->nullable();
            
            // Add actual dispatch date - when goods were actually dispatched
            $table->datetime('actual_dispatch_date')->nullable();
            
            // Add dispatch delay reason - if dispatch is delayed
            $table->text('dispatch_delay_reason')->nullable();
            
            // Add admin monitoring flags
            $table->boolean('dispatch_overdue')->default(false);
            $table->datetime('dispatch_overdue_notified_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn([
                'committed_dispatch_date',
                'actual_dispatch_date',
                'dispatch_delay_reason',
                'dispatch_overdue',
                'dispatch_overdue_notified_at',
            ]);
        });
    }
};
