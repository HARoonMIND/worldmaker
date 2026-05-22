<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'price',
        'duration',
        'job_applications_limit',
        'job_posting_limit',
        'features',
        'is_active',
        'target_user_type',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function currentSubscriptions()
    {
        return $this->hasMany(CurrentSubscription::class);
    }

    public function subscriptionLogs()
    {
        return $this->hasMany(SubscriptionLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUserType($query, $userType)
    {
        return $query->where(function($q) use ($userType) {
            $q->where('target_user_type', $userType)
              ->orWhere('target_user_type', 'all');
        });
    }
}
