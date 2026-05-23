<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Show available subscription plans
     */
    public function plans()
    {
        $user = $this->getAuthenticatedUser();
        $userType = $user->type ?? 'student';
        
        // Get available plans for user type
        $plans = $this->subscriptionService->getAvailablePlans($userType);
        
        // Get current subscription if user is logged in
        $currentSubscription = null;
        if ($user) {
            $currentSubscription = $this->subscriptionService->getCurrentSubscription($user);
        }

        return view('subscription.plans', compact('user', 'userType', 'plans', 'currentSubscription'));
    }

    /**
     * Show user's current subscription plan
     */
    public function myPlan()
    {
        // Get user from appropriate guard
        $user = $this->getAuthenticatedUser();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your subscription.');
        }

        $userType = $user->type ?? 'student';
        
        // Get subscription stats using the service
        $stats = $this->subscriptionService->getSubscriptionStats($user);
        $subscription = $this->subscriptionService->getCurrentSubscription($user);
        
        // Get subscription logs
        $logs = $subscription->subscriptionLogs()
                           ->orderBy('created_at', 'desc')
                           ->limit(50)
                           ->get();

        // Get available plans for upgrade
        $availablePlans = $this->subscriptionService->getAvailablePlans($userType);

        return view('subscription.my-plan', compact('user', 'userType', 'stats', 'subscription', 'logs', 'availablePlans'));
    }

    /**
     * Show billing history
     */
    public function billing()
    {
        $user = $this->getAuthenticatedUser();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your billing history.');
        }

        $userType = $user->type ?? 'student';
        
        // Get subscription logs for billing history
        $subscription = $this->subscriptionService->getCurrentSubscription($user);
        $logs = $subscription->subscriptionLogs()
                           ->whereIn('action', ['subscribed', 'upgraded', 'renewed'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(20);

        // Get all orders for this user (legacy)
        $orders = \App\Models\Order::where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Calculate totals
        $totalSpent = $orders->sum('amount');
        $completedOrders = $orders->where('status', 'completed')->count();
        $pendingOrders = $orders->where('status', 'pending')->count();

        return view('subscription.billing', compact('user', 'userType', 'logs', 'orders', 'totalSpent', 'completedOrders', 'pendingOrders'));
    }

    /**
     * Process subscription upgrade
     */
    public function upgrade(Request $request)
    {
        $user = $this->getAuthenticatedUser();
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Please login to upgrade your subscription.']);
        }

        $planName = $request->input('plan_name');
        $price = $request->input('price');

        if (!$planName) {
            return response()->json(['success' => false, 'message' => 'Invalid plan selected.']);
        }

        $success = $this->subscriptionService->changeSubscription($user, $planName, $price);

        if ($success) {
            return response()->json([
                'success' => true, 
                'message' => 'Subscription upgraded successfully!',
                'redirect' => route('subscription.my-plan')
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to upgrade subscription. Please try again.']);
        }
    }

    /**
     * Get authenticated user from any guard
     */
    private function getAuthenticatedUser()
    {
        if (Auth::guard('student')->check()) {
            return Auth::guard('student')->user();
        } elseif (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        } elseif (Auth::guard('main')->check()) {
            return Auth::guard('main')->user();
        } elseif (Auth::guard('supplier')->check()) {
            return Auth::guard('supplier')->user();
        } elseif (Auth::check()) {
            return Auth::user();
        }
        
        return null;
    }
}
