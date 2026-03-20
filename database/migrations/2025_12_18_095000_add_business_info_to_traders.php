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
        Schema::table('traders', function (Blueprint $table) {
            $table->tinyInteger('business_constitution')->nullable()->after('gst_number')->comment('1:Proprietor, 2:Partnership, 3:Co-operative, 4:Farmer Cluster, 5:Private Ltd, 6:Public Ltd, 7:LLC, 8:SPC');
            $table->tinyInteger('nature_of_business')->nullable()->after('business_constitution')->comment('1:Wholesale Trader, 2:Commodity Broker, 3:Mandi Broker, 4:Distributor, 5:Agency, 6:Exporter, 7:Importer, 8:Manufacturer, 9:Mill Owner, 10:Processor, 11:Representative, 12:Farmer Cluster');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('traders', function (Blueprint $table) {
            $table->dropColumn(['business_constitution', 'nature_of_business']);
        });
    }
};
