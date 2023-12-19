<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;

	class CreateSnapshotClosingDatesTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('snapshot_closing_dates')) {
				Schema::create('snapshot_closing_dates', function (Blueprint $table) {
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
