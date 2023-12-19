<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateSurveyClosingDatesTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('survey_closing_dates')) {
				Schema::create('survey_closing_dates', function (Blueprint $table) {
					$table->increments('id');
					$table->date('closing_date');
					$table->integer('is_lock')->default(0);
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
