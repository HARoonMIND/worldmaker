<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateSectionName extends Migration
	{
		/**
		 * Run the migrations.
		 *
		 * @return void
		 */
		public function up()
		{
			$this->down();
			Schema::create('section_name', function (Blueprint $table) {
				$table->increments('id');
				$table->mediumText('section_heading');
				$table->mediumText('section_key');
				$table->integer('auth_level');
			});
			DB::table('section_name')->insert(
				[
					['section_heading' => 'Dependability', 'section_key' => 'dependability', 'auth_level' => 1],
					['section_heading' => 'Quality', 'section_key' => 'quality', 'auth_level' => 1],
					['section_heading' => 'Productivity', 'section_key' => 'productivity', 'auth_level' => 1],
					['section_heading' => 'Teamwork & Communication', 'section_key' => 'team_work_com', 'auth_level' => 1],
					['section_heading' => 'Objectives 70%', 'section_key' => 'objectives', 'auth_level' => 1],
					['section_heading' => 'Organizing and Planning Abilities', 'section_key' => 'organizing', 'auth_level' => 2],
					['section_heading' => 'Leadership', 'section_key' => 'leadership', 'auth_level' => 2]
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
			if (Schema::hasTable('section_name')) {
				Schema::drop('section_name');
			}
		}
	}
