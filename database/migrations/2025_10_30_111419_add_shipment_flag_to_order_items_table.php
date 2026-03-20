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
        Schema::table('order_items', function (Blueprint $table) {
            $table->tinyInteger('shipment_flag')->default(0)->after('delivered_at')
                ->comment('0=Not Shipped, 1=Shipped, 2=Received, 3=Short Close');
            $table->timestamp('received_at')->nullable()->after('shipment_flag');
            $table->timestamp('acknowledged_at')->nullable()->after('received_at');
            $table->text('buyer_acknowledgement_notes')->nullable()->after('acknowledged_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['shipment_flag', 'received_at', 'acknowledged_at', 'buyer_acknowledgement_notes']);
        });
    }
};
