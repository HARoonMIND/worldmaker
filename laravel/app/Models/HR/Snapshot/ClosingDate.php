<?php

	namespace App\Models\HR\Snapshot;

	use Illuminate\Database\Eloquent\Model;

	class ClosingDate extends Model
	{
		public $timestamps = false;

		protected $table = 'snapshot_closing_dates';
	}
