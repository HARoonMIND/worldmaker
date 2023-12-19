<?php

	namespace App\Models\HR;

	use Illuminate\Database\Eloquent\Model;

	class Employee extends Model
	{
		protected $table = 'employees';

		protected $hidden = [
			"password"
		];

		protected $guarded = [];

		protected $dates = ['deleted_at'];

		public function setPasswordAttribute($value)
		{
			$this->attributes['password'] = bcrypt($value);
		}
	}
