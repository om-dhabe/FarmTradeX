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
        Schema::create('report_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_user_id');
            $table->string('report_type', 100)->index();
            $table->string('action', 50)->index(); // 'view', 'export', 'generate'
            $table->string('export_format', 20)->nullable(); // 'csv', 'excel', 'pdf'
            $table->json('filters')->nullable(); // Store applied filters
            $table->integer('record_count')->nullable(); // Number of records in report
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('accessed_at')->index();
            $table->timestamps();

            $table->foreign('admin_user_id')->references('id')->on('admin_users')->onDelete('cascade');
            
            // Composite indexes for common queries
            $table->index(['admin_user_id', 'accessed_at']);
            $table->index(['report_type', 'accessed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_audit_logs');
    }
};
