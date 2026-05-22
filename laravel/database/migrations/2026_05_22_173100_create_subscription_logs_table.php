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
        Schema::create('subscription_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');
            $table->string('action'); // subscribed, upgraded, downgraded, cancelled, renewed, points_used, points_added
            $table->text('description')->nullable();
            $table->integer('points_before')->default(0);
            $table->integer('points_after')->default(0);
            $table->integer('points_change')->default(0);
            $table->string('reference_type')->nullable(); // job_application, job_posting, manual_adjustment
            $table->integer('reference_id')->nullable();
            $table->json('metadata')->nullable(); // Additional data
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'action']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_logs');
    }
};
