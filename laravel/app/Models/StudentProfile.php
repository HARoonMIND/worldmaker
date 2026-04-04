<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    use HasFactory;

    protected $table = 'student_profiles';

    protected $fillable = [
        'user_id',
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
        'terms_accepted',
    ];

    protected $casts = [
        'dob' => 'date',
        'terms_accepted' => 'boolean',
    ];

    /**
     * Get the user that owns the student profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
