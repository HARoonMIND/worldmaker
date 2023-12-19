<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateFormResponseTable extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			if (!Schema::hasTable('form_response')) {
				Schema::create('form_response', function (Blueprint $table) {
					$table->string('emp_code');
					$table->longText('form_response');
					$table->integer('emp_submit');
					$table->integer('admin_submit');
					$table->mediumText('emp_comment');
					$table->mediumText('admin_comment');
					$table->mediumText('suggestion');
					$table->mediumText('others');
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

		}
	}
