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
            // Task 46: Goods Received fields
            $table->boolean('goods_received_confirmed')->default(false)->after('delivered_at');
            $table->timestamp('goods_received_at')->nullable()->after('goods_received_confirmed');
            $table->text('goods_received_notes')->nullable()->after('goods_received_at');
            $table->unsignedBigInteger('goods_received_by')->nullable()->after('goods_received_notes');

            // Task 47: Delivery Follow-up fields
            $table->integer('follow_up_count')->default(0)->after('goods_received_by');
            $table->timestamp('last_follow_up_at')->nullable()->after('follow_up_count');
            $table->text('follow_up_notes')->nullable()->after('last_follow_up_at');
            $table->boolean('buyer_notified')->default(false)->after('follow_up_notes');
            $table->timestamp('buyer_notified_at')->nullable()->after('buyer_notified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn([
                'goods_received_confirmed',
                'goods_received_at',
                'goods_received_notes',
                'goods_received_by',
                'follow_up_count',
                'last_follow_up_at',
                'follow_up_notes',
                'buyer_notified',
                'buyer_notified_at',
            ]);
        });
    }
};
