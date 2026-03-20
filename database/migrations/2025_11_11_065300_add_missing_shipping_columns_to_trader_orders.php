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
            // Task 48: Pickup Advice - Missing columns
            $table->dateTime('pickup_scheduled_at')->nullable()->after('buyer_notified_at');
            $table->dateTime('actual_pickup_at')->nullable()->after('pickup_scheduled_at');
            $table->string('consignment_number', 100)->nullable()->after('actual_pickup_at');
            $table->decimal('consignment_weight', 10, 2)->nullable()->after('consignment_number');
            $table->string('consignment_weight_unit', 20)->nullable()->after('consignment_weight');
            $table->string('consignment_dimensions', 100)->nullable()->after('consignment_weight_unit');
            $table->text('goods_description')->nullable()->after('consignment_dimensions');
            $table->json('pickup_address')->nullable()->after('goods_description');
            $table->string('pickup_contact_person')->nullable()->after('pickup_address');
            $table->string('pickup_contact_mobile', 20)->nullable()->after('pickup_contact_person');
            $table->string('carrier_name')->nullable()->after('pickup_contact_mobile');
            $table->text('route_details')->nullable()->after('carrier_name');
            
            // Task 49: Insurance - Missing columns
            $table->boolean('has_insurance')->default(false)->after('route_details');
            $table->string('insurance_type', 50)->nullable()->after('has_insurance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trader_orders', function (Blueprint $table) {
            $table->dropColumn([
                'pickup_scheduled_at',
                'actual_pickup_at',
                'consignment_number',
                'consignment_weight',
                'consignment_weight_unit',
                'consignment_dimensions',
                'goods_description',
                'pickup_address',
                'pickup_contact_person',
                'pickup_contact_mobile',
                'carrier_name',
                'route_details',
                'has_insurance',
                'insurance_type',
            ]);
        });
    }
};
