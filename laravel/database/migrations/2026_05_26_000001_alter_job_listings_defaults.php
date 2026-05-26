<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->integer('application_limit')->default(5000)->change();
            $table->date('closing_date')->nullable()->default(null)->change();
        });

        // Update existing rows that have the old defaults
        DB::table('job_listings')
            ->where('application_limit', 0)
            ->update(['application_limit' => 5000]);

        DB::table('job_listings')
            ->whereNull('closing_date')
            ->update(['closing_date' => now()->addMonths(6)->toDateString()]);
    }

    public function down(): void
    {
        Schema::table('job_listings', function (Blueprint $table) {
            $table->integer('application_limit')->default(0)->change();
            $table->date('closing_date')->nullable()->default(null)->change();
        });
    }
};
