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
        Schema::table('job_listings', function (Blueprint $table) {
            // Add job_poster_type field
            if (!Schema::hasColumn('job_listings', 'job_poster_type')) {
                $table->string('job_poster_type')->nullable()->after('job_type');
            }
            
            // Add category_id field
            if (!Schema::hasColumn('job_listings', 'category_id')) {
                $table->integer('category_id')->nullable()->after('job_poster_type');
            }
            
            // Add type_category_id field
            if (!Schema::hasColumn('job_listings', 'type_category_id')) {
                $table->integer('type_category_id')->nullable()->after('category_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn(['job_poster_type', 'category_id', 'type_category_id']);
        });
    }
};
