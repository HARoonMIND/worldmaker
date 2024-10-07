<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCorporateObjectives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('corporate_objectives', function (Blueprint $table) {
            $table->increments('objective_id');
            $table->mediumText('bsc_objective')->nullable();
            $table->mediumText('objective')->nullable();
            $table->mediumText('goal')->nullable();
            $table->mediumText('measure')->nullable();
            $table->integer('weight')->nullable();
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
        Schema::dropIfExists('corporate_objectives');
    }
}
