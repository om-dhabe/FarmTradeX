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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type', 100);
            $table->string('recipient_email', 255);
            $table->unsignedBigInteger('recipient_id')->nullable();
            $table->string('recipient_type', 50)->nullable(); // 'buyer', 'trader', 'admin'
            $table->string('related_model_type', 100)->nullable();
            $table->unsignedBigInteger('related_model_id')->nullable();
            $table->string('status', 50); // 'queued', 'sent', 'failed', 'permanently_failed', 'sent_in_digest'
            $table->text('error_message')->nullable();
            $table->integer('attempts')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['recipient_id', 'recipient_type'], 'idx_recipient');
            $table->index('status', 'idx_status');
            $table->index('type', 'idx_type');
            $table->index(['related_model_type', 'related_model_id'], 'idx_related');
            $table->index('sent_at', 'idx_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
