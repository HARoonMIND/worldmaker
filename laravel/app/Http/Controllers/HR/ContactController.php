<?php

namespace App\Http\Controllers\HR;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Controller;
use App\Helpers\Mailer;

class ContactController extends Controller
{
    /**
     * Display the contact page
     */
    public function index()
    {
        return view('home.contact');
    }

    /**
     * Handle contact form submission
     */
    public function submit(Request $request)
    {
        // Validate the form data
        $rules = [
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|max:20',
            'subject' => 'required|max:255',
            'message' => 'required|max:5000',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get form data
        $data = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'subject' => $request->input('subject'),
            'message' => $request->input('message'),
        ];

        // Option 1: Save to database (create a Contact model first)
        // Contact::create($data);

        // Option 2: Send email notification
        try {
            $htmlBody = view('emails.contact', ['data' => $data])->render();
            Mailer::send(
                'support@worldmakers.in',
                'WorldMakers Support',
                'New Contact Form Submission: ' . $data['subject'],
                $htmlBody,
                $data['email']
            );

            return Redirect::back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
        } catch (\Exception $e) {
            \Log::error('PHPMailer contact form error: ' . $e->getMessage());
            return Redirect::back()->with('error', 'Sorry, there was an error sending your message. Please try again.');
        }
    }
}