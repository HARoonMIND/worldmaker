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
        if (!Schema::hasTable('job_applications')) {
            Schema::create('job_applications', function (Blueprint $table) {
                $table->id();
                
                // Relationships
                $table->foreignId('job_id')->constrained('job_listings')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('student_profile_id')->nullable()->constrained('student_profiles')->nullOnDelete();
                
                // Application details
                $table->text('cover_letter')->nullable();
                $table->string('resume_path')->nullable();
                $table->json('answers')->nullable(); // For any additional questions
                
                // Status
                $table->enum('status', ['pending', 'reviewing', 'shortlisted', 'rejected', 'hired'])->default('pending');
                $table->text('admin_notes')->nullable();
                
                // Timestamps
                $table->timestamp('applied_at');
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                
                // Unique constraint to prevent duplicate applications
                $table->unique(['job_id', 'user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
