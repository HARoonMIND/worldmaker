<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'student_profile_id',
        'job_post_user_id',
        'full_name',
        'email',
        'cover_letter',
        'resume_path',
        'answers',
        'status',
        'admin_notes',
        'applied_at',
        'reviewed_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'applied_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function jobPostUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'job_post_user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'reviewing' => 'Under Review',
            'shortlisted' => 'Shortlisted',
            'rejected' => 'Rejected',
            'hired' => 'Hired',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'pending' => 'badge-warning',
            'reviewing' => 'badge-info',
            'shortlisted' => 'badge-primary',
            'rejected' => 'badge-danger',
            'hired' => 'badge-success',
            default => 'badge-default',
        };
    }
}
