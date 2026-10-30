<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Referral Link Rate Limiter
        |--------------------------------------------------------------------------
        | Maximum 20 requests per minute per IP.
        */
        RateLimiter::for('check-ref', function (Request $request) {

            return Limit::perMinute(20)
                ->by('check-ref:' . $request->ip());

        });

        /*
        |--------------------------------------------------------------------------
        | Registration OTP Rate Limiter
        |--------------------------------------------------------------------------
        | Maximum 3 OTP requests per 10 minutes per IP.
        | Maximum 5 OTP requests per hour per email.
        */
        RateLimiter::for('registration-otp', function (Request $request) {

            $email = strtolower(trim((string) $request->input('email')));

            return [
                Limit::perMinutes(10, 3)
                    ->by('registration-otp-ip:' . $request->ip()),

                Limit::perHour(5)
                    ->by('registration-otp-email:' . hash('sha256', $email)),
            ];

        });

        /*
        |--------------------------------------------------------------------------
        | Final Registration Rate Limiter
        |--------------------------------------------------------------------------
        | Maximum 5 attempts per minute per IP.
        */
        RateLimiter::for('registration-submit', function (Request $request) {

            return Limit::perMinute(5)
                ->by('registration-submit:' . $request->ip());

        });
    }
}