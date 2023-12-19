<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateAppealAcknowledgeTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('appeal_acknowledge')) {
				Schema::create('appeal_acknowledge', function (Blueprint $table) {
					$table->increments('id');
					$table->timestamps();
					$table->string('emp_code');
					$table->integer('appeal_ack')->default(0);
					$table->mediumText('appeal_comment');
					$table->string('appeal_file_path');
					$table->decimal('final_rating', 10, 2);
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

		}
	}
