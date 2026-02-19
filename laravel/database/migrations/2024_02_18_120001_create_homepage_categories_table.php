<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHomepageCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('homepage_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title'); // Contractors, Builders, etc.
            $table->text('description');
            $table->string('icon_class'); // fas fa-building, etc.
            $table->string('color')->default('#3498db'); // icon color
            $table->string('link_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('homepage_categories');
    }
}
