<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateEmployeeObjectivesTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('employee_objectives')) {
				Schema::create('employee_objectives', function (Blueprint $table) {
					$table->increments('id');
					$table->string('emp_code');
					$table->mediumText('assigned_objectives');
					$table->integer('submitted_by');
					$table->mediumText('emp_comment');
					$table->mediumText('admin_comment');
					$table->tinyInteger('met_employee');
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
