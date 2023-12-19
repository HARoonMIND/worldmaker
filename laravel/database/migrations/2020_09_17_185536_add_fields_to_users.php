<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;

	class AddFieldsToUsers extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			Schema::table('users', function (Blueprint $table) {
				$table->string('username', 255)->unique();
				$table->string('allowed_resource', 255);
				$table->integer('status');
			});
		}

		/**
		 * Reverse the migrations.
		 *
		 * @return void
		 */
		public function down()
		{
			Schema::table('users', function (Blueprint $table) {
				$table->dropColumn('context_id');
				$table->dropColumn('deleted_at');
				$table->dropColumn('type');
			});
		}
	}
