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
        if (!Schema::hasTable('company_profiles')) {
            Schema::create('company_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                
                // Company Type
                $table->enum('company_type', ['other_companies', 'contractors', 'builders', 'valuers', 'designers_planners', 'tender', 'property_dealers', 'other'])->nullable();
                
                // Basic Info
                $table->string('company_name')->nullable();
                $table->boolean('is_active')->default(true);
                $table->string('age_of_company')->nullable();
                $table->integer('number_of_members')->nullable();
                
                // Address
                $table->text('address')->nullable();
                $table->string('city')->nullable();
                $table->string('pincode')->nullable();
                
                // Contact
                $table->string('telephone')->nullable();
                $table->string('mobile')->nullable();
                $table->string('fax')->nullable();
                
                // Office Hours
                $table->time('opening_time')->nullable();
                $table->time('closing_time')->nullable();
                $table->enum('working_days_from', ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'])->nullable();
                $table->enum('working_days_to', ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'])->nullable();
                
                // Other Info
                $table->text('overview')->nullable();
                $table->string('website')->nullable();
                $table->string('logo')->nullable();
                $table->boolean('terms_accepted')->default(false);
                
                $table->timestamps();

                $table->index('user_id');
                $table->index('company_type');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
