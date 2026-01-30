<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $table = 'students';

    protected $fillable = [
        'student_name',
        'mobile',
        'gender',
        'dob',
        'experience',
        'course',
        'qualification',
        'language',
        'nationality',
        'marital_status',
        'city',
        'pincode',
        'photo',
        'resume',
        'username',
        'email',
        'password',
        'terms_accepted',
        'status'
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'terms_accepted' => 'boolean',
        'dob' => 'date',
    ];
}