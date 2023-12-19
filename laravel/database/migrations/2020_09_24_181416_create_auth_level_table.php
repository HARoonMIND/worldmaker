<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateAuthLevelTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			$this->down();
			Schema::create('auth_level', function (Blueprint $table) {
				$table->increments('id');
				$table->string('role', 50);
				$table->integer('level');
			});
			DB::table('auth_level')->insert(
				[
					['role' => 'employee', 'level' => 1],
					['role' => 'manager', 'level' => 2],
					['role' => 'admin', 'level' => 3]
				]
			);
		}

		/**
		 * Reverse the migrations.
		 *
		 * @return void
		 */
		public function down()
		{
			if (Schema::hasTable('auth_level')) {
				Schema::drop('auth_level');
			}
		}
	}
