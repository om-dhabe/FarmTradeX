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
            // Add profile completion status field if it doesn't exist
            if (!Schema::hasColumn('traders', 'profile_completion_status')) {
                $table->string('profile_completion_status', 50)
                    ->default('incomplete')
                    ->after('profile_status')
                    ->comment('Profile completion workflow status: incomplete, pending_approval, approved, rejected');
            }

            // Add profile completion data field (JSON for storing completion progress)
            if (!Schema::hasColumn('traders', 'profile_completion_data')) {
                $table->json('profile_completion_data')
                    ->nullable()
                    ->after('profile_completion_status')
                    ->comment('JSON data storing profile completion progress and details');
            }

            // Add profile completed at timestamp
            if (!Schema::hasColumn('traders', 'profile_completed_at')) {
                $table->timestamp('profile_completed_at')
                    ->nullable()
                    ->after('profile_completion_data')
                    ->comment('Timestamp when profile was marked as complete');
            }

            // Add profile approved at timestamp
            if (!Schema::hasColumn('traders', 'profile_approved_at')) {
                $table->timestamp('profile_approved_at')
                    ->nullable()
                    ->after('profile_completed_at')
                    ->comment('Timestamp when profile was approved by admin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('traders', function (Blueprint $table) {
            if (Schema::hasColumn('traders', 'profile_completion_status')) {
                $table->dropColumn('profile_completion_status');
            }
            if (Schema::hasColumn('traders', 'profile_completion_data')) {
                $table->dropColumn('profile_completion_data');
            }
            if (Schema::hasColumn('traders', 'profile_completed_at')) {
                $table->dropColumn('profile_completed_at');
            }
            if (Schema::hasColumn('traders', 'profile_approved_at')) {
                $table->dropColumn('profile_approved_at');
            }
        });
    }
};
