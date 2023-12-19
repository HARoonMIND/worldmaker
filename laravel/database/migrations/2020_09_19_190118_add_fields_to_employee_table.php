<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;

	class AddFieldsToEmployeeTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			Schema::table('employees', function (Blueprint $table) {
				$table->string('emp_code', 255);
				$table->string('job_title', 255)->nullable();
				$table->string('department')->nullable();
				$table->string('password')->nullable();
				$table->string('manager_emp_code')->nullable();
				$table->integer('is_manager')->default(0);
				$table->string('company_bu')->nullable();
				$table->string('work_location')->nullable();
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
				$table->dropColumn('designation');
				$table->dropColumn('gender');
				$table->dropColumn('mobile');
				$table->dropColumn('mobile2');
				$table->dropColumn('dept');
				$table->dropColumn('city');
				$table->dropColumn('address');
				$table->dropColumn('about');
				$table->dropColumn('date_birth');
				$table->dropColumn('date_left');
				$table->dropColumn('salary_cur');
				$table->dropColumn('deleted_at');
			});
		}
	}
