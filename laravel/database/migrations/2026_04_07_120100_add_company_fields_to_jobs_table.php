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
            // Add video URL field
            if (!Schema::hasColumn('job_listings', 'company_video_url')) {
                $table->text('company_video_url')->nullable()->after('company_tagline');
            }
            
            // Add twitter username field
            if (!Schema::hasColumn('job_listings', 'company_twitter')) {
                $table->string('company_twitter')->nullable()->after('company_video_url');
            }
            
            // Add logo field
            if (!Schema::hasColumn('job_listings', 'company_logo')) {
                $table->string('company_logo')->nullable()->after('company_twitter');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn(['company_video_url', 'company_twitter', 'company_logo']);
        });
    }
};
