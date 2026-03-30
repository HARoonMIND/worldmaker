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
        if (!Schema::hasTable('job_listings')) {
            Schema::create('job_listings', function (Blueprint $table) {
                $table->id();
                
                // Job details
                $table->string('title');
                $table->text('description');
                $table->string('location')->nullable();
                $table->enum('job_type', ['full_time', 'part_time', 'contract', 'internship', 'freelance'])->default('full_time');
                $table->foreignId('supplier_category_id')->nullable()->constrained('supplier_categories')->nullOnDelete();
                
                // Application details
                $table->string('application_email')->nullable();
                $table->string('application_url')->nullable();
                
                // Salary details
                $table->decimal('salary_min', 12, 2)->nullable();
                $table->decimal('salary_max', 12, 2)->nullable();
                $table->string('salary_currency', 3)->default('INR');
                $table->enum('salary_period', ['hourly', 'daily', 'weekly', 'monthly', 'yearly'])->nullable();
                
                // Company details (can be overridden from supplier profile)
                $table->string('company_name');
                $table->string('company_website')->nullable();
                $table->string('company_tagline')->nullable();
                $table->string('company_video_url')->nullable();
                $table->string('company_twitter')->nullable();
                $table->string('company_logo')->nullable();
                
                // Job settings
                $table->date('closing_date')->nullable();
                $table->integer('application_limit')->default(0); // 0 = unlimited
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                
                // Relationships
                $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                
                // Timestamps
                $table->timestamps();
                $table->timestamp('published_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
