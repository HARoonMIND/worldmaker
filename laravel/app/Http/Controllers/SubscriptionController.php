<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Show user's current subscription plan
     */
    public function myPlan()
    {
        // Get user from appropriate guard
        $user = null;
        $guardName = 'web';
        
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $guardName = 'student';
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your subscription.');
        }

        $userType = $user->type ?? 'student';
        
        // Get subscription info
        $latestOrder = \App\Models\Order::where('email', $user->email)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->first();

        // Job limits based on plan
        $jobLimits = [
            'FREE' => 2,
            'SILVER' => 10,
            'GOLD' => 25,
            'DIAMOND' => 50
        ];
        
        $currentPlan = $latestOrder ? $latestOrder->plan_name : 'FREE';
        $jobLimit = $jobLimits[$currentPlan] ?? 2;
        
        // Count jobs posted by user (for supplier/company)
        $jobsPosted = 0;
        if (in_array($userType, ['supplier', 'company'])) {
            $jobsPosted = \App\Models\Job::where('user_id', $user->id)->count();
        }
        
        $jobsRemaining = max(0, $jobLimit - $jobsPosted);

        // Get all orders for this user
        $orders = \App\Models\Order::where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('subscription.my-plan', compact('user', 'userType', 'latestOrder', 'currentPlan', 'jobLimit', 'jobsPosted', 'jobsRemaining', 'orders'));
    }

    /**
     * Show billing history
     */
    public function billing()
    {
        // Get user from appropriate guard
        $user = null;
        $guardName = 'web';
        
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $guardName = 'student';
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your billing history.');
        }

        $userType = $user->type ?? 'student';
        
        // Get all orders for this user
        $orders = \App\Models\Order::where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate totals
        $totalSpent = $orders->sum('amount');
        $completedOrders = $orders->where('status', 'completed')->count();
        $pendingOrders = $orders->where('status', 'pending')->count();

        return view('subscription.billing', compact('user', 'userType', 'orders', 'totalSpent', 'completedOrders', 'pendingOrders'));
    }
}
