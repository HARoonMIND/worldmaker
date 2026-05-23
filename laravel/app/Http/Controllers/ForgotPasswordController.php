<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\Helpers\Mailer;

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

        $token = Str::random(64);

        \DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => now()
            ]
        );

        try {
            $resetUrl = url(route('password.reset', ['token' => $token, 'email' => $request->email], false));

            $emailContent = view('emails.password-reset', [
                'user'     => $user,
                'token'    => $token,
                'resetUrl' => $resetUrl,
            ])->render();

            Mailer::send(
                $request->email,
                $user->name ?? 'User',
                'Reset Your WorldMakers.in Password',
                $emailContent
            );

            return back()->with('status', 'We have emailed your password reset link!');
        } catch (\Exception $e) {
            \Log::error('PHPMailer Error: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Failed to send password reset email: ' . $e->getMessage()]);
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
            'email' => 'required|email|exists:users,email',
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

        // Find the user and update password
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();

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
