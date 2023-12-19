<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateObjectivesTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('objectives')) {
				Schema::create('objectives', function (Blueprint $table) {
					$table->increments('objective_id');
					$table->mediumText('objective')->nullable();
					$table->mediumText('measure')->nullable();
					$table->integer('weight');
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
