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
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('user_type', 50); // 'buyer', 'trader', 'admin'
            $table->string('notification_type', 100);
            $table->string('channel', 50)->default('email');
            $table->boolean('enabled')->default(true);
            $table->string('digest_mode', 50)->default('immediate'); // 'immediate', 'daily', 'weekly'
            $table->timestamps();

            // Indexes
            $table->unique(['user_id', 'user_type', 'notification_type', 'channel'], 'unique_preference');
            $table->index(['user_id', 'user_type'], 'idx_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
