<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserTypeDashboard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Test file write instead of logging
        $logMessage = "Middleware executed at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        
        // Use student guard since that's where users are authenticated
        $user = Auth::guard('student')->user();
        $foundGuard = 'student';
        
        if (!$user) {
            $logMessage = "No user found in student guard, redirecting to login at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/login');
        }

        $userType = $user->type;
        $currentPath = $request->path();
        
        // Debug logging to file
        $logMessage = "User ID: {$user->id}, Type: {$userType}, Path: {$currentPath}, Guard: {$foundGuard} at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        
        // Always redirect to correct dashboard based on user type
        if ($userType === 'supplier' && $currentPath !== 'supplier-dashboard') {
            $logMessage = "Redirecting supplier to supplier-dashboard at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/supplier-dashboard');
        }
        
        if ($userType === 'company' && $currentPath !== 'company-dashboard') {
            $logMessage = "Redirecting company to company-dashboard at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/company-dashboard');
        }
        
        if ($userType === 'student' && $currentPath !== 'dashboard') {
            $logMessage = "Redirecting student to dashboard at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/dashboard');
        }
        
        $logMessage = "No redirect needed at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        return $next($request);
    }
}
