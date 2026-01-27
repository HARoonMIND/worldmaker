<?php

namespace App\Http\Controllers\Maker;

	use App\Http\Controllers\Controller;
	use Illuminate\Foundation\Auth\AuthenticatesUsers;
	use Auth;
	use Illuminate\Http\Request;

    class StudentLogin extends Controller
	{
		/*
		|--------------------------------------------------------------------------
		| Login Controller
		|--------------------------------------------------------------------------
		|
		| This controller handles authenticating users for the application and
		| redirecting them to your home screen. The controller uses a trait
		| to conveniently provide its functionality to your applications.
		|
		*/


		use AuthenticatesUsers;

		/**
		 * Where to redirect users after login.
		 *
		 * @var string
		 */
		protected $redirectTo = 'maker/student/dashboard';

		protected $username = 'emp_code';

		protected $guard = 'employee';

		/**
		 * Create a new controller instance.
		 *
		 * @return void
		 */
		public function __construct()
		{
			if (isset($_COOKIE['snapshot_redirect_url']) && $_COOKIE['snapshot_redirect_url']) {
				$redirectUrl = $_COOKIE['snapshot_redirect_url'];
				setcookie('snapshot_redirect_url');
				$this->redirectTo = $redirectUrl;
			}
			$this->middleware('guest:employee', ['except' => 'logout']);
		}

		public function showLoginForm()
		{
			return $this->view('maker.login');
		}

		public function logout(Request $request)
		{
			Auth::guard('employee')->logout();
			return redirect('/');
		}
	}