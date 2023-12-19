<?php

	use Illuminate\Database\Schema\Blueprint;
	use Illuminate\Database\Migrations\Migration;
	use Illuminate\Support\Facades\Schema;

	class CreateSectionInformation extends Migration
	{
		public function up()
		{
			$this->down();
			Schema::create('section_information', function (Blueprint $table) {
				$table->increments('id');
				$table->integer('section_id');
				$table->mediumText('section_description');

			});

			$sectionInformationData = [];

			$sectionInformationData['dependability'] = [
				"Meets work commitments on time",
				"Shows initiative",
				"Stays focused under pressure",
				"Meets attendance requirements (commits to assigned work hours coming & leaving on time )",
				"Gains reasonable job experience within reasonable time"
			];

			$sectionInformationData['quality'] = [
				"Is attentive to details and accuracy / conduct regular checks and evaluates own work",
				"Actively follows and supports quality standards",
				"Owns and acts on quality problems",
				"Monitors quality levels"
			];

			$sectionInformationData['productivity'] = [
				"Takes on additional responsibilities as needed",
				"Manages priorities correctly; distinguishes between important and unimportant tasks",
				"Capable of multi‐tasking",
				"Delivers on assigned tasks and targets on time",
				"Initiates and works persistently on improving and refining work processes and methodologies"
			];

			$sectionInformationData['team_work_com'] = [
				"Gives proper attention and actively listens to others",
				"Makes oral and written communication clear and easy to understand",
				"Is supportive and encouraging of colleagues",
				"Works collaboratively with others, in own team and/or from other departments, in pursuit of a common goal",
				"Listens to and respects other people’s ideas and takes them on board as appropriate"
			];

			$sectionInformationData['organizing'] = [
				"Able to organize an effective work environment and plan effectively for performing assignments and projects.",
				"Delegates effectively and distributes workload appropriately.",
				"Aligns the department tasks with the business requirement goals",
				"Plans for and utilizes the resources effectively.",
				"Empowers staff with the right tools, information, and resources required to enable them do their jobs."
			];

			$sectionInformationData['leadership'] = [
				"Shares responsibility and influence with direct reports.",
				"Has high positive energy level.",
				"Able to manage and stay cool in high pressure situations.",
				"Mentors, coaches and motivates people to learn, develop and grow.",
				"Establishes SMART objectives and goals.",
				"Provides timely and constructive feedback."
			];
			foreach ($sectionInformationData as $sectionKey => $sectionInfo) {
				$section = DB::table('section_name')->where('section_key', '=', $sectionKey)->first();
				if ($section) {
					$sectionId = $section->id;
					foreach ($sectionInfo as $value) {
						DB::table('section_information')->insert(
							['section_id' => $sectionId, 'section_description' => $value]
						);
					}
				}
			}
		}

		/**
		 * Reverse the migrations.
		 *
		 * @return void
		 */
		public function down()
		{
			if (Schema::hasTable('section_information')) {
				Schema::drop('section_information');
			}
		}
	}
