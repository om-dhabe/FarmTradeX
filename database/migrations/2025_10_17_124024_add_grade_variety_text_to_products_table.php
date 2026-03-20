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
        Schema::table('products', function (Blueprint $table) {
            // Add text fields for grade and variety (trader can enter any value)
            // grade_id and variety_id remain for optional FK to parameters table
            $table->string('grade', 100)->nullable()->after('grade_id');
            $table->string('variety', 100)->nullable()->after('variety_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['grade', 'variety']);
        });
    }
};
