<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'plan_name',
        'job_applications_used',
        'job_applications_limit',
        'job_postings_used',
        'job_postings_limit',
        'points_balance',
        'started_at',
        'expires_at',
        'is_active',
        'status',
        'metadata',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function subscriptionLogs()
    {
        return $this->hasMany(SubscriptionLog::class, 'user_id', 'user_id');
    }

    public function canApplyForJob()
    {
        return $this->job_applications_used < $this->job_applications_limit;
    }

    public function canPostJob()
    {
        return $this->job_postings_used < $this->job_postings_limit;
    }

    public function useJobApplication()
    {
        if ($this->canApplyForJob()) {
            $this->increment('job_applications_used');
            return true;
        }
        return false;
    }

    public function useJobPosting()
    {
        if ($this->canPostJob()) {
            $this->increment('job_postings_used');
            return true;
        }
        return false;
    }

    public function addPoints($points, $description = null, $referenceType = null, $referenceId = null)
    {
        $before = $this->points_balance;
        $this->increment('points_balance', $points);
        
        // Log the change
        SubscriptionLog::create([
            'user_id' => $this->user_id,
            'subscription_plan_id' => $this->subscription_plan_id,
            'action' => 'points_added',
            'description' => $description,
            'points_before' => $before,
            'points_after' => $this->points_balance,
            'points_change' => $points,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
        
        return $this->points_balance;
    }

    public function usePoints($points, $description = null, $referenceType = null, $referenceId = null)
    {
        if ($this->points_balance >= $points) {
            $before = $this->points_balance;
            $this->decrement('points_balance', $points);
            
            // Log the change
            SubscriptionLog::create([
                'user_id' => $this->user_id,
                'subscription_plan_id' => $this->subscription_plan_id,
                'action' => 'points_used',
                'description' => $description,
                'points_before' => $before,
                'points_after' => $this->points_balance,
                'points_change' => -$points,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
            ]);
            
            return true;
        }
        return false;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }
}
