<?php

namespace App\Services;

use App\Models\CurrentSubscription;
use App\Models\SubscriptionLog;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * Get or create current subscription for user
     */
    public function getCurrentSubscription(User $user): CurrentSubscription
    {
        $subscription = CurrentSubscription::firstOrCreate(
            ['user_id' => $user->id],
            [
                'plan_name' => 'FREE',
                'job_applications_used' => 0,
                'job_applications_limit' => 5,
                'job_postings_used' => 0,
                'job_postings_limit' => 0,
                'points_balance' => 0,
                'started_at' => now(),
                'expires_at' => null,
                'is_active' => true,
                'status' => 'active',
            ]
        );

        // Update limits based on current plan
        $this->updateSubscriptionLimits($subscription, $user);

        return $subscription;
    }

    /**
     * Update subscription limits based on plan
     */
    private function updateSubscriptionLimits(CurrentSubscription $subscription, User $user): void
    {
        $plan = SubscriptionPlan::where('name', $subscription->plan_name)
                                ->forUserType($user->type ?? 'student')
                                ->active()
                                ->first();

        if ($plan) {
            $subscription->update([
                'subscription_plan_id' => $plan->id,
                'job_applications_limit' => $plan->job_applications_limit,
                'job_posting_limit' => $plan->job_posting_limit,
            ]);
        }
    }

    /**
     * Upgrade or change subscription plan
     */
    public function changeSubscription(User $user, string $planName, ?float $price = null): bool
    {
        try {
            DB::beginTransaction();

            $currentSubscription = $this->getCurrentSubscription($user);
            $newPlan = SubscriptionPlan::where('name', $planName)
                                      ->forUserType($user->type ?? 'student')
                                      ->active()
                                      ->first();

            if (!$newPlan) {
                throw new \Exception("Invalid subscription plan: {$planName}");
            }

            $oldPlanName = $currentSubscription->plan_name;

            // Update subscription
            $currentSubscription->update([
                'subscription_plan_id' => $newPlan->id,
                'plan_name' => $newPlan->name,
                'job_applications_limit' => $newPlan->job_applications_limit,
                'job_posting_limit' => $newPlan->job_posting_limit,
                'started_at' => now(),
                'expires_at' => $this->calculateExpiryDate($newPlan->duration),
                'status' => 'active',
                'is_active' => true,
            ]);

            // Log the change
            SubscriptionLog::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $newPlan->id,
                'action' => $oldPlanName === 'FREE' ? 'subscribed' : 'upgraded',
                'description' => "Changed from {$oldPlanName} to {$newPlan->name}",
                'points_before' => $currentSubscription->points_balance,
                'points_after' => $currentSubscription->points_balance,
                'points_change' => 0,
                'metadata' => [
                    'old_plan' => $oldPlanName,
                    'new_plan' => $newPlan->name,
                    'price' => $price ?? $newPlan->price,
                ],
                'expires_at' => $currentSubscription->expires_at,
            ]);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Subscription change failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user can apply for job
     */
    public function canApplyForJob(User $user): bool
    {
        $subscription = $this->getCurrentSubscription($user);
        return $subscription->canApplyForJob();
    }

    /**
     * Use job application quota
     */
    public function useJobApplication(User $user, int $jobId): bool
    {
        try {
            DB::beginTransaction();

            $subscription = $this->getCurrentSubscription($user);

            if (!$subscription->canApplyForJob()) {
                return false;
            }

            $before = $subscription->job_applications_used;
            $subscription->increment('job_applications_used');

            // Log the usage
            SubscriptionLog::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $subscription->subscription_plan_id,
                'action' => 'job_application_used',
                'description' => "Applied for job #{$jobId}",
                'points_before' => $subscription->points_balance,
                'points_after' => $subscription->points_balance,
                'points_change' => 0,
                'reference_type' => 'job_application',
                'reference_id' => $jobId,
                'metadata' => [
                    'applications_before' => $before,
                    'applications_after' => $subscription->job_applications_used,
                    'limit' => $subscription->job_applications_limit,
                ],
            ]);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Job application usage failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user can post job
     */
    public function canPostJob(User $user): bool
    {
        $subscription = $this->getCurrentSubscription($user);
        return $subscription->canPostJob();
    }

    /**
     * Use job posting quota
     */
    public function useJobPosting(User $user, int $jobId): bool
    {
        try {
            DB::beginTransaction();

            $subscription = $this->getCurrentSubscription($user);

            if (!$subscription->canPostJob()) {
                return false;
            }

            $before = $subscription->job_postings_used;
            $subscription->increment('job_postings_used');

            // Log the usage
            SubscriptionLog::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $subscription->subscription_plan_id,
                'action' => 'job_posting_used',
                'description' => "Posted job #{$jobId}",
                'points_before' => $subscription->points_balance,
                'points_after' => $subscription->points_balance,
                'points_change' => 0,
                'reference_type' => 'job_posting',
                'reference_id' => $jobId,
                'metadata' => [
                    'postings_before' => $before,
                    'postings_after' => $subscription->job_postings_used,
                    'limit' => $subscription->job_posting_limit,
                ],
            ]);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Job posting usage failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get subscription statistics for user
     */
    public function getSubscriptionStats(User $user): array
    {
        $subscription = $this->getCurrentSubscription($user);
        $plan = $subscription->subscriptionPlan;

        return [
            'current_plan' => $subscription->plan_name,
            'plan_display_name' => $plan->display_name ?? $subscription->plan_name,
            'job_applications_used' => $subscription->job_applications_used,
            'job_applications_limit' => $subscription->job_applications_limit,
            'job_applications_remaining' => max(0, $subscription->job_applications_limit - $subscription->job_applications_used),
            'job_postings_used' => $subscription->job_postings_used,
            'job_postings_limit' => $subscription->job_posting_limit,
            'job_postings_remaining' => max(0, $subscription->job_posting_limit - $subscription->job_postings_used),
            'points_balance' => $subscription->points_balance,
            'started_at' => $subscription->started_at,
            'expires_at' => $subscription->expires_at,
            'is_active' => $subscription->is_active,
            'status' => $subscription->status,
            'features' => $plan->features ?? [],
        ];
    }

    /**
     * Calculate expiry date based on duration
     */
    private function calculateExpiryDate(string $duration): ?\DateTime
    {
        if ($duration === 'monthly') {
            return now()->addMonth();
        } elseif ($duration === 'yearly') {
            return now()->addYear();
        }
        
        return null; // No expiry for free plans
    }

    /**
     * Get available plans for user type
     */
    public function getAvailablePlans(string $userType): \Illuminate\Database\Eloquent\Collection
    {
        return SubscriptionPlan::where('is_active', true)
                              ->forUserType($userType)
                              ->orderBy('price')
                              ->get();
    }
}
