<?php

	namespace App\Models\HR\Observation;

	use Illuminate\Database\Eloquent\Model;

	class ClosingDate extends Model
	{
		public $timestamps = false;

		protected $table = 'observation_closing_dates';
	}
