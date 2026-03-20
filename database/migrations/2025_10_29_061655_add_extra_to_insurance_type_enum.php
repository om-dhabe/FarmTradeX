<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'extra' to the insurance_type ENUM
        DB::statement("ALTER TABLE products MODIFY COLUMN insurance_type ENUM('not_available', 'optional', 'included', 'mandatory', 'extra') DEFAULT 'not_available'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'extra' from the insurance_type ENUM
        DB::statement("ALTER TABLE products MODIFY COLUMN insurance_type ENUM('not_available', 'optional', 'included', 'mandatory') DEFAULT 'not_available'");
    }
};
