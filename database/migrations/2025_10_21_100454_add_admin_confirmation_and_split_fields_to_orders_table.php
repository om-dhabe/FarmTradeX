<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Admin confirmation fields (added after cancelled_at)
            $table->boolean('admin_confirmed')->default(false)->after('cancelled_at');
            $table->unsignedBigInteger('admin_confirmed_by')->nullable()->after('admin_confirmed');
            $table->timestamp('admin_confirmed_at')->nullable()->after('admin_confirmed_by');

            // Order splitting fields
            $table->boolean('split_to_traders')->default(false)->after('admin_confirmed_at');
            $table->timestamp('split_at')->nullable()->after('split_to_traders');

            // Foreign key for admin user - Commented out to avoid constraint errors
            // $table->foreign('admin_confirmed_by')->references('id')->on('users')->onDelete('set null');
        });
    }    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // $table->dropForeign(['admin_confirmed_by']); // FK removed - no need to drop
            $table->dropColumn([
                'admin_confirmed',
                'admin_confirmed_by',
                'admin_confirmed_at',
                'split_to_traders',
                'split_at'
            ]);
        });
    }
};
