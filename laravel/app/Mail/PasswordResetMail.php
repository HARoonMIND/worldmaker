<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Student;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $student;

    /**
     * Create a new message instance.
     */
    public function __construct($token, Student $student)
    {
        $this->token = $token;
        $this->student = $student;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $resetUrl = url('/reset-password/' . $this->token . '?email=' . urlencode($this->student->email));
        
        return $this->subject('Reset Your WorldMakers.in Password')
                    ->view('emails.password-reset')
                    ->with([
                        'resetUrl' => $resetUrl,
                        'student' => $this->student,
                        'token' => $this->token
                    ]);
    }
}
