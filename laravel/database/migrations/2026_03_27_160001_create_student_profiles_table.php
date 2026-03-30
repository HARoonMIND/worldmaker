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
        if (!Schema::hasTable('student_profiles')) {
            Schema::create('student_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('mobile')->nullable();
                $table->enum('gender', ['male', 'female', 'other'])->nullable();
                $table->date('dob')->nullable();
                $table->string('experience')->nullable();
                $table->string('course')->nullable();
                $table->string('qualification')->nullable();
                $table->string('language')->nullable();
                $table->string('nationality')->nullable();
                $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
                $table->string('city')->nullable();
                $table->string('pincode')->nullable();
                $table->string('photo')->nullable();
                $table->string('resume')->nullable();
                $table->boolean('terms_accepted')->default(false);
                $table->timestamps();

                $table->index('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
