<?php

	namespace App\Models\HR\Survey;

	use Illuminate\Database\Eloquent\Model;

	class ClosingDate extends Model
	{
		public $timestamps = false;

		protected $table = 'survey_closing_dates';
	}
