<?php

	namespace App\Models\HR\Observation;

	use Illuminate\Database\Eloquent\Model;

	class ObservationComments extends Model
	{
		public $timestamps = false;
		protected $table = 'employee_observation_comments';
	}
