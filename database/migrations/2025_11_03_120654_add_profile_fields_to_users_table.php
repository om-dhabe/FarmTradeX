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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 15)->nullable()->after('email');
            $table->string('mobile', 15)->nullable()->after('phone');
            $table->string('whatsapp', 15)->nullable()->after('mobile');
            $table->string('business_name')->nullable()->after('name');
            $table->string('gst_number', 20)->nullable()->after('business_name');
            $table->string('profile_image_path')->nullable()->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'mobile',
                'whatsapp',
                'business_name',
                'gst_number',
                'profile_image_path'
            ]);
        });
    }
};
