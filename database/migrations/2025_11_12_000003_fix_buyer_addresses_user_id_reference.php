<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration fixes the buyer_addresses table to reference traders table
     * instead of users table, since the system uses traders for both buyers and sellers.
     */
    public function up(): void
    {
        Schema::table('buyer_addresses', function (Blueprint $table) {
            // Drop the existing foreign key if it exists
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {
                // Foreign key might not exist, continue
            }
            
            // Add foreign key to traders table
            $table->foreign('user_id')
                ->references('id')
                ->on('traders')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buyer_addresses', function (Blueprint $table) {
            // Drop the traders foreign key
            $table->dropForeign(['user_id']);
            
            // Restore the users foreign key
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
