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
        Schema::table('job_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('job_applications', 'full_name')) {
                $table->string('full_name')->nullable()->after('student_profile_id');
            }
            if (!Schema::hasColumn('job_applications', 'email')) {
                $table->string('email')->nullable()->after('student_profile_id');
            }
            if (!Schema::hasColumn('job_applications', 'job_post_user_id')) {
                $table->foreignId('job_post_user_id')->nullable()->after('job_id')->constrained('users')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_applications', function (Blueprint $table) {
            if (Schema::hasColumn('job_applications', 'job_post_user_id')) {
                $table->dropForeign(['job_post_user_id']);
                $table->dropColumn('job_post_user_id');
            }
            if (Schema::hasColumn('job_applications', 'full_name')) {
                $table->dropColumn('full_name');
            }
            if (Schema::hasColumn('job_applications', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
