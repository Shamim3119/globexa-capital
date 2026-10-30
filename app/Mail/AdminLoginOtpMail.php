<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminLoginOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp
    ) {
    }

    public function build()
    {
        return $this->subject('Globexa Capital - Admin Login Verification')
            ->view('emails.admin-login-otp');
    }
}