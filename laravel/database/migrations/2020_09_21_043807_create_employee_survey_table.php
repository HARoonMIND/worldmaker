<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateEmployeeSurveyTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('employee_survey')) {
				Schema::create('employee_survey', function (Blueprint $table) {
					$table->increments('id');
					$table->timestamps();
					$table->integer('employee_id')->nullable();
					$table->integer('survey_closing_date_id')->nullable();
				});
			}
		}

		/**
		 * Reverse the migrations.
		 *
		 * @return void
		 */
		public function down()
		{
			//
		}
	}
