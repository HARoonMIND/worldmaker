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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->enum('user_type', ['student', 'supplier', 'company', 'admin'])->default('student')->after('password');
            $table->boolean('is_active')->default(true)->after('user_type');
            $table->string('phone')->nullable()->after('user_type');
            $table->string('photo')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'user_type', 'is_active', 'phone', 'photo']);
        });
    }
};
