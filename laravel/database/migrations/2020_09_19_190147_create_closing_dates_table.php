<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateClosingDatesTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('closing_dates')) {
				Schema::create('closing_dates', function (Blueprint $table) {
					$table->increments('id');
					$table->date('closing_date');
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
