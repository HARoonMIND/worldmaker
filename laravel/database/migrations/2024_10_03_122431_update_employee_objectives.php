<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEmployeeObjectives extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Add the new field 'assign_cop_obj'
            $table->unsignedBigInteger('assign_cop_obj')->nullable();
            // Foreign key to 'corporate_objectives' table

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {

            // Drop the 'assign_cop_obj' column
            $table->dropColumn('assign_cop_obj');
        });
    }
}
