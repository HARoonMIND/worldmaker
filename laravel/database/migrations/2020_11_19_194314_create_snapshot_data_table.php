<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;

	class CreateSnapshotDataTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('snapshot_data')) {
				Schema::create('snapshot_data', function (Blueprint $table) {
					$table->increments('id');
					$table->string('status');
					$table->integer('submitted_by');
					$table->integer('employee_id');
					$table->mediumText('manager_comment');
					$table->integer('is_met_employee');
					$table->integer('closing_date_id');
					$table->timestamps();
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
