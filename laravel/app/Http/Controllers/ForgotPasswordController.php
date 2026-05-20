<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\PasswordResetMail;
use App\User;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset link to the given user.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'We can\'t find a user with that email address.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        $newPassword = Str::password(10);
        $user->password = $newPassword;
        $user->save();

        try {
            Mail::to($request->email)->send(new PasswordResetMail($user, $newPassword));
            
            return back()->with('status', 'We have emailed your new password!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send new password email. Please try again.']);
        }
    }

    /**
     * Display the password reset view.
     */
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Reset the given user's password.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:students,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        // Check if token exists and is valid (within 60 minutes)
        $resetRecord = \DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->where('created_at', '>', now()->subMinutes(60))
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['email' => 'This password reset link is invalid or has expired.']);
        }

        // Find the student and update password
        $student = Student::where('email', $request->email)->first();
        
        if ($student) {
            $student->password = Hash::make($request->password);
            $student->save();

            // Delete the reset record
            \DB::table('password_resets')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->delete();

            return redirect('/login')->with('status', 'Your password has been reset successfully! Please login with your new password.');
        }

        return back()->withErrors(['email' => 'Unable to reset password. Please try again.']);
    }
}
