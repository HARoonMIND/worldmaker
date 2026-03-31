<?php

namespace App\Http\Controllers\Maker;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;

class StudentLogin extends Controller
{
    use AuthenticatesUsers;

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
        if (isset($_COOKIE['snapshot_redirect_url']) && $_COOKIE['snapshot_redirect_url']) {
            $redirectUrl = $_COOKIE['snapshot_redirect_url'];
            setcookie('snapshot_redirect_url');
            $this->redirectTo = $redirectUrl;
        }
        $this->middleware('guest:student', ['except' => 'logout']);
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

        // Attempt to log the user in
        if (Auth::guard('student')->attempt([
            $loginField => $request->input('emp_code'),
            'password' => $request->input('password'),
            'is_active' => true
        ], $request->has('remember'))) {

            // Regenerate session
            $request->session()->regenerate();

            // Redirect all user types to dashboard
            return redirect()->intended('dashboard');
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
        return redirect('/');
    }
}
