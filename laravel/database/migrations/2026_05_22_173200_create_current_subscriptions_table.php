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
        Schema::create('current_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');
            $table->string('plan_name')->default('FREE');
            $table->integer('job_applications_used')->default(0);
            $table->integer('job_applications_limit')->default(5);
            $table->integer('job_postings_used')->default(0);
            $table->integer('job_postings_limit')->default(0);
            $table->integer('points_balance')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('active'); // active, expired, cancelled, suspended
            $table->json('metadata')->nullable(); // Additional subscription data
            $table->timestamps();
            
            $table->unique('user_id');
            $table->index(['user_id', 'status']);
            $table->index(['expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('current_subscriptions');
    }
};
