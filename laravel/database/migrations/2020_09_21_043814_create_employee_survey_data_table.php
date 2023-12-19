<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateEmployeeSurveyDataTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('employee_survey_data')) {
				Schema::create('employee_survey_data', function (Blueprint $table) {
					$table->increments('id');
					$table->timestamps();
					$table->integer('employee_survey_id')->nullable();
					$table->mediumText('job_assignment')->nullable();
					$table->mediumText('expected_work_output')->nullable();
					$table->decimal('avg_completion_time_per_task', 10, 2)->nullable();
					$table->decimal('number_of_daily_load', 10, 2)->nullable();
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
