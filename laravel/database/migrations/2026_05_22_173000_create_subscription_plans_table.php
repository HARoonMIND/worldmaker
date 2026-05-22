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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // FREE, PAID, SILVER, GOLD, DIAMOND
            $table->string('display_name');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('duration'); // monthly, yearly
            $table->integer('job_applications_limit')->default(0);
            $table->integer('job_posting_limit')->default(0);
            $table->json('features')->nullable(); // Additional features
            $table->boolean('is_active')->default(true);
            $table->string('target_user_type')->default('student'); // student, supplier, company, all
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
