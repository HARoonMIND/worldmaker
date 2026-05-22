<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Student Plans
        SubscriptionPlan::create([
            'name' => 'FREE',
            'display_name' => 'FREE Plan',
            'price' => 0,
            'duration' => 'monthly',
            'job_applications_limit' => 5,
            'job_posting_limit' => 0,
            'features' => [
                'Max 5 Job Applications',
                'Technical / Non-technical Jobs',
                'Basic Profile Access',
                'Email Notifications'
            ],
            'target_user_type' => 'student',
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'PAID',
            'display_name' => 'PAID Plan',
            'price' => 10,
            'duration' => 'monthly',
            'job_applications_limit' => 50,
            'job_posting_limit' => 0,
            'features' => [
                'Unlimited Job Applications',
                'Technical / Non-technical Jobs',
                'Priority Profile Visibility',
                'Email & SMS Notifications',
                'Resume Download',
                'Direct Employer Contact'
            ],
            'target_user_type' => 'student',
            'is_active' => true,
        ]);

        // Supplier/Company Plans
        SubscriptionPlan::create([
            'name' => 'FREE',
            'display_name' => 'FREE Plan',
            'price' => 0,
            'duration' => 'monthly',
            'job_applications_limit' => 0,
            'job_posting_limit' => 2,
            'features' => [
                'Max 2 Job Postings',
                'Basic Company Profile',
                'Applicant Management',
                '30 Days Job Visibility'
            ],
            'target_user_type' => 'supplier',
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'SILVER',
            'display_name' => 'SILVER Plan',
            'price' => 29,
            'duration' => 'monthly',
            'job_applications_limit' => 0,
            'job_posting_limit' => 10,
            'features' => [
                'Max 10 Job Postings',
                'Enhanced Company Profile',
                'Applicant Management',
                '60 Days Job Visibility',
                'Featured Jobs',
                'Basic Analytics'
            ],
            'target_user_type' => 'supplier',
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'GOLD',
            'display_name' => 'GOLD Plan',
            'price' => 49,
            'duration' => 'monthly',
            'job_applications_limit' => 0,
            'job_posting_limit' => 25,
            'features' => [
                'Max 25 Job Postings',
                'Premium Company Profile',
                'Advanced Applicant Management',
                '90 Days Job Visibility',
                'Featured Jobs',
                'Advanced Analytics',
                'Resume Database Access',
                'Priority Support'
            ],
            'target_user_type' => 'supplier',
            'is_active' => true,
        ]);

        SubscriptionPlan::create([
            'name' => 'DIAMOND',
            'display_name' => 'DIAMOND Plan',
            'price' => 99,
            'duration' => 'monthly',
            'job_applications_limit' => 0,
            'job_posting_limit' => 50,
            'features' => [
                'Unlimited Job Postings',
                'Premium Company Profile',
                'Advanced Applicant Management',
                'Unlimited Job Visibility',
                'Featured Jobs',
                'Advanced Analytics',
                'Full Resume Database Access',
                'Priority Support',
                'Dedicated Account Manager',
                'Custom Branding'
            ],
            'target_user_type' => 'supplier',
            'is_active' => true,
        ]);
    }
}
