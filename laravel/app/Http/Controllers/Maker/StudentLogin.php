<?php

namespace App\Http\Controllers\Maker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Hash;

class StudentLogin extends Controller
{

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    //   protected $username = 'emp_code';   // 👈 important

    protected $guard = 'student';

    public function __construct()
    {
        // Allow guests to access login
        $this->middleware('guest', ['except' => 'logout']);
    }

    public function showLoginForm()
    {
        return view('maker.login');
    }

    protected function guard()
    {
        return Auth::guard('student');
    }

    // 👇 This handles email OR username
    protected function credentials(Request $request)
    {
        $login = $request->get('emp_code');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return [
            $field => $login,
            'password' => $request->password,
            'is_active' => true
        ];
    }

    public function login(Request $request)
    {
        // Validate the login input
        $this->validate($request, [
            'emp_code' => 'required|string',
            'password' => 'required|string',
        ]);

        // Determine if login is email or emp_code
        $loginField = filter_var($request->input('emp_code'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Try student guard first
        if (Auth::guard('student')->attempt([
            $loginField => $request->input('emp_code'),
            'password' => $request->input('password'),
            'is_active' => true
        ], $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        // Try web guard (for company and other users)
        if (Auth::guard('web')->attempt([
            $loginField => $request->input('emp_code'),
            'password' => $request->input('password'),
        ], $request->has('remember'))) {
            $request->session()->regenerate();

            // Check user type and redirect accordingly
            $user = Auth::guard('web')->user();
            if ($user && $user->type === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($user && $user->type === 'company') {
                return redirect()->route('company.dashboard');
            }
            if ($user && $user->type === 'supplier') {
                return redirect()->route('supplier.dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        // If login fails, check if password is not bcrypt hashed and try with manual verification
        $user = \App\User::where($loginField, $request->input('emp_code'))->first();
        if ($user && !Hash::needsRehash($user->password) && $user->password === $request->input('password')) {
            // Password is plain text, hash it and update
            $user->password = Hash::make($request->input('password'));
            $user->save();

            // Try login again with hashed password
            if (Auth::guard('web')->attempt([
                $loginField => $request->input('emp_code'),
                'password' => $request->input('password'),
            ], $request->has('remember'))) {
                $request->session()->regenerate();

                // Check user type and redirect accordingly
                $user = Auth::guard('web')->user();
                if ($user && $user->type === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                if ($user && $user->type === 'company') {
                    return redirect()->route('company.dashboard');
                }
                if ($user && $user->type === 'supplier') {
                    return redirect()->route('supplier.dashboard');
                }

                return redirect()->intended('/dashboard');
            }
        }

        // If login fails, redirect back with error
        return redirect()->back()
            ->withInput($request->only('emp_code', 'remember'))
            ->withErrors([
                'login' => 'These credentials do not match our records.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
