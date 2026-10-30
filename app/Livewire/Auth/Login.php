<?php

namespace App\Livewire\Auth;

use Livewire\Component;

use App\Models\User;
use App\Models\Business;
use App\Models\AdminLoginOtp;

use App\Mail\AdminLoginOtpMail;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $otp = '';

    public $otpStep = false;
    public $maskedEmail = '';

    /*
    |--------------------------------------------------------------------------
    | Login Validation
    |--------------------------------------------------------------------------
    */

    protected function rules()
    {
        if ($this->otpStep) {
            return [
                'otp' => 'required|digits:6',
            ];
        }

        return [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ];
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['email', 'password', 'otp'])) {
            $this->validateOnly($propertyName);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Login Step 1: Verify Password and Send OTP
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $email = Str::lower(trim($this->email));

        $key = 'admin-login:' . sha1($email . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($this->password, $user->password)) {
            RateLimiter::hit($key, 300);

            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }

        RateLimiter::clear($key);

        $this->sendOtpForUser($user);

        $this->password = '';
        $this->otp = '';
        $this->otpStep = true;

        $this->maskedEmail = $this->maskEmail($user->email);
    }

    /*
    |--------------------------------------------------------------------------
    | Generate and Send OTP
    |--------------------------------------------------------------------------
    */

    private function sendOtpForUser(User $user): void
    {
        $otp = (string) random_int(100000, 999999);

        $otpHash = Hash::make($otp);

        /*
         * Send the email before replacing the active OTP.
         * If SMTP fails, the existing OTP remains usable.
         */
        Mail::to($user->email)
            ->send(new AdminLoginOtpMail($otp));

        AdminLoginOtp::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->update([
                'verified_at' => now(),
            ]);

        $record = AdminLoginOtp::create([
            'user_id' => $user->id,
            'otp_hash' => $otpHash,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        /*
         * Store only the pending OTP record ID in the session.
         * Do not authenticate the user yet.
         */
        session([
            'admin_pending_otp_id' => $record->id,
            'admin_pending_user_id' => $user->id,
            'admin_otp_sent_at' => now()->timestamp,
        ]);

        session()->flash(
            'success',
            'A verification code has been sent to your registered email.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Login Step 2: Verify OTP
    |--------------------------------------------------------------------------
    */

    public function verifyOtp()
    {
        $this->validate([
            'otp' => 'required|digits:6',
        ]);

        $otpId = session('admin_pending_otp_id');
        $userId = session('admin_pending_user_id');

        if (!$otpId || !$userId) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Your login session has expired. Please sign in again.',
            ]);
        }

        $attemptKey = 'admin-otp:' . sha1($otpId . '|' . request()->ip());

        if (RateLimiter::tooManyAttempts($attemptKey, 5)) {
            throw ValidationException::withMessages([
                'otp' => 'Too many verification attempts. Please sign in again later.',
            ]);
        }

        $record = AdminLoginOtp::whereKey($otpId)
            ->where('user_id', $userId)
            ->whereNull('verified_at')
            ->first();

        if (!$record) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Verification code not found. Please sign in again.',
            ]);
        }

        if ($record->expires_at->isPast()) {
            $record->update([
                'verified_at' => now(),
            ]);

            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Verification code has expired. Please sign in again.',
            ]);
        }

        if ($record->attempts >= 5) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Maximum OTP attempts reached. Please sign in again.',
            ]);
        }

        if (!Hash::check($this->otp, $record->otp_hash)) {
            $record->increment('attempts');

            RateLimiter::hit($attemptKey, 300);

            throw ValidationException::withMessages([
                'otp' => 'Invalid verification code.',
            ]);
        }

        $user = User::find($userId);

        if (!$user) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Admin account not found.',
            ]);
        }

        /*
         * Mark OTP as used.
         */
        $record->update([
            'verified_at' => now(),
        ]);

        RateLimiter::clear($attemptKey);

        /*
         * Complete authentication only after OTP verification.
         */
        Auth::login($user);

        session()->regenerate();

        $business = Business::find($user->business_id);

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_image' => $user->image,
            'business_name' => $business?->name,
            'business_logo' => $business?->logo,
        ]);

        session()->forget([
            'admin_pending_otp_id',
            'admin_pending_user_id',
            'admin_otp_sent_at',
        ]);

        $this->reset([
            'password',
            'otp',
            'otpStep',
            'maskedEmail',
        ]);

        return redirect()->route('dashboard');
    }

    /*
    |--------------------------------------------------------------------------
    | Resend OTP
    |--------------------------------------------------------------------------
    */

    public function resendOtp()
    {
        $userId = session('admin_pending_user_id');

        if (!$this->otpStep || !$userId) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Please sign in again.',
            ]);
        }

        $sentAt = (int) session('admin_otp_sent_at', 0);

        if ($sentAt && now()->timestamp - $sentAt < 60) {
            throw ValidationException::withMessages([
                'otp' => 'Please wait 60 seconds before requesting another code.',
            ]);
        }

        $key = 'admin-otp-resend:' . $userId . ':' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'otp' => 'Too many OTP requests. Please try again later.',
            ]);
        }

        $user = User::find($userId);

        if (!$user) {
            $this->resetOtpState();

            throw ValidationException::withMessages([
                'otp' => 'Admin account not found.',
            ]);
        }

        RateLimiter::hit($key, 600);

        $this->sendOtpForUser($user);

        $this->otp = '';

        session()->flash('success', 'A new verification code has been sent.');
    }

    /*
    |--------------------------------------------------------------------------
    | Return to Login
    |--------------------------------------------------------------------------
    */

    public function backToLogin()
    {
        $this->resetOtpState();

        $this->reset([
            'email',
            'password',
            'otp',
        ]);
    }

    private function resetOtpState(): void
    {
        session()->forget([
            'admin_pending_otp_id',
            'admin_pending_user_id',
            'admin_otp_sent_at',
        ]);

        $this->otpStep = false;
        $this->otp = '';
        $this->maskedEmail = '';
    }

    /*
    |--------------------------------------------------------------------------
    | Mask Email
    |--------------------------------------------------------------------------
    */

    private function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return '';
        }

        [$name, $domain] = explode('@', $email, 2);

        return substr($name, 0, 2)
            . str_repeat('*', max(1, strlen($name) - 2))
            . '@'
            . $domain;
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.auth');
    }
}