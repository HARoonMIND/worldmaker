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
        
        // Prefer web guard first so admin/company/supplier sessions are not shadowed by a stale student session
        $user = Auth::guard('web')->user();
        $foundGuard = 'web';

        if (!$user) {
            $user = Auth::guard('student')->user();
            $foundGuard = 'student';
        }
        
        if (!$user) {
            $logMessage = "No user found in student or web guard, redirecting to login at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/login');
        }

        $userType = $user->type;
        $currentPath = $request->path();
        
        // Debug logging to file
        $logMessage = "User ID: {$user->id}, Type: {$userType}, Path: {$currentPath}, Guard: {$foundGuard} at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        
        // Redirect to correct dashboard if on generic /dashboard
        if ($currentPath === 'dashboard') {
            if ($userType === 'admin') {
                $logMessage = "Redirecting admin to admin-dashboard at " . date('Y-m-d H:i:s') . "\n";
                file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
                return redirect('/admin-dashboard');
            }
            
            if ($userType === 'supplier') {
                $logMessage = "Redirecting supplier to supplier-dashboard at " . date('Y-m-d H:i:s') . "\n";
                file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
                return redirect('/supplier-dashboard');
            }
            
            if ($userType === 'company') {
                $logMessage = "Redirecting company to company-dashboard at " . date('Y-m-d H:i:s') . "\n";
                file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
                return redirect('/company-dashboard');
            }
        }
        
        $logMessage = "No redirect needed at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        return $next($request);
    }
}
