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
        if (!Schema::hasTable('supplier_profiles')) {
            Schema::create('supplier_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('phone')->nullable();
                $table->string('contact_person')->nullable();
                $table->text('description')->nullable();
                $table->text('services')->nullable();
                $table->time('opening_time')->nullable();
                $table->time('closing_time')->nullable();
                $table->foreignId('supplier_category_id')->nullable()->constrained()->onDelete('set null');
                $table->string('logo')->nullable();
                $table->string('address')->nullable();
                $table->string('city')->nullable();
                $table->string('pincode')->nullable();
                $table->boolean('terms_accepted')->default(false);
                $table->timestamps();

                $table->index('user_id');
                $table->index('supplier_category_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_profiles');
    }
};
