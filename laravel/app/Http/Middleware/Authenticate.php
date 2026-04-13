<?php

	namespace App\Http\Middleware;

	use Closure;
	use Illuminate\Support\Facades\Auth;

	class Authenticate
	{
		/**
		 * Handle an incoming request.
		 *
		 * @param \Illuminate\Http\Request $request
		 * @param \Closure                 $next
		 * @param string|null              $guard
		 *
		 * @return mixed
		 */
        public function handle($request, Closure $next, $guard = null)
        {
            // Check if authenticated in the specified guard
            if (!Auth::guard($guard)->guest()) {
                return $next($request);
            }

            // If not authenticated and guard is not web, try web guard as fallback
            if ($guard !== 'web' && !Auth::guard('web')->guest()) {
                return $next($request);
            }

            // Try student, supplier, and main guards as fallback
            if ($guard !== 'student' && !Auth::guard('student')->guest()) {
                return $next($request);
            }
            if ($guard !== 'supplier' && !Auth::guard('supplier')->guest()) {
                return $next($request);
            }
            if ($guard !== 'main' && !Auth::guard('main')->guest()) {
                return $next($request);
            }

            // Not authenticated in any guard, redirect to login
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            }
            return redirect()->guest('/login');
        }
	}
