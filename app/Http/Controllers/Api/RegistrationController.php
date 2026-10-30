<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationOtp;
use App\Mail\RegistrationSuccessMail;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;


class RegistrationController extends Controller
{
    private const OTP_EXPIRY_MINUTES = 5;
    private const MAX_OTP_ATTEMPTS = 5;
    private const IP_COOLDOWN_MINUTES = 60;

    public function index()
    {
        //
    }

    public function checkRef(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ref' => ['required', 'string', 'max:2048'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid referral link.',
            ], 422);
        }

        $url = $request->input('ref');

        $query = parse_url($url, PHP_URL_QUERY);

        if (!is_string($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid referral link.',
            ], 400);
        }

        parse_str($query, $params);

        $ref = $params['ref'] ?? null;

        $referrer = $this->findReferrer($ref);

        if (!$referrer) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid referral code.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Referral code is valid.',
            'ref' => $referrer->id . '|' .
                     $referrer->level . '|' .
                     strtoupper(substr($ref, -1)),
        ]);
    }

    private function findReferrer(?string $code): ?Client
    {
        if (
            !$code ||
            !preg_match('/^[0-9a-z]+[LR]$/i', $code)
        ) {
            return null;
        }

        $side = strtoupper(substr($code, -1));

        $encodedId = substr($code, 0, -1);

        $id = base_convert(strtolower($encodedId), 36, 10);

        if (!ctype_digit((string) $id)) {
            return null;
        }

        $referrer = Client::find($id);

        if (!$referrer) {
            return null;
        }

        $expectedCode = $side === 'L'
            ? $referrer->left_side
            : $referrer->right_side;

        if (
            !is_string($expectedCode) ||
            !hash_equals(
                strtolower($expectedCode),
                strtolower($code)
            )
        ) {
            return null;
        }

        return $referrer;
    }
/*
    private function ipFingerprint(Request $request): string
    {
        return hash_hmac('sha256', $request->ip(), config('app.key'));
    }
*/


    private function ipFingerprint(Request $request): string
    {
        $ip = $request->ip();

        $ipHash = hash_hmac(
            'sha256',
            $ip,
            config('app.key')
        );

        \Illuminate\Support\Facades\Log::info(
            'Registration IP diagnostic',
            [
                'path' => $request->path(),
                'ip_hash_prefix' => substr($ipHash, 0, 12),
            ]
        );

        return $ipHash;
    }


    private function registrationRestrictionResponse(string $email, string $ipHash): ?\Illuminate\Http\JsonResponse
    {
        // Case-insensitive lookup also handles legacy duplicate emails.
        if (Client::whereRaw('LOWER(email) = ?', [mb_strtolower($email)])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This email is already registered. Please sign in or recover your account.',
            ], 409);
        }

        $last = DB::table('registration_ip_cooldowns')
            ->where('ip_hash', $ipHash)
            ->where('expires_at', '>', now())
            ->first();

        if ($last) {
            $seconds = max(1, now()->diffInSeconds(\Carbon\Carbon::parse($last->expires_at), false));
            return response()->json([
                'success' => false,
                'message' => 'An account was recently registered from this network. Please try again later.',
                'retry_after' => (int) ceil($seconds),
            ], 429)->header('Retry-After', (string) ceil($seconds));
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Step 1: Validate details and send OTP
    |--------------------------------------------------------------------------
    */
    public function varifiy(Request $request)
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'turnstile_token' => [
                'required',
                'string',
                'max:2048',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'phone' => ['required', 'string', 'max:30'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'referral_id' => [
                'required',
                'integer',
                'exists:clients,id',
            ],
            'referral_side' => [
                'required',
                Rule::in(['L', 'R']),
            ],
            'referral_code' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $referrer = $this->findReferrer($data['referral_code']);

        if (!$referrer ||
            (int) $referrer->id !== (int) $data['referral_id'] ||
            strtoupper(substr($data['referral_code'], -1)) !== $data['referral_side']) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or mismatched referral code.',
            ], 422);
        }

        $ipHash = $this->ipFingerprint($request);
        if ($restriction = $this->registrationRestrictionResponse($data['email'], $ipHash)) {
            return $restriction;
        }

        $turnstileSecret = config('services.turnstile.secret_key');

        if (empty($turnstileSecret)) {
            \Illuminate\Support\Facades\Log::error(
                'Cloudflare Turnstile secret key is missing.'
            );

            return response()->json([
                'success' => false,
                'message' => 'Security verification is temporarily unavailable.',
            ], 503);
        }


        try {
            $response = Http::timeout(10)
                ->asForm()
                ->post(
                    'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                    [
                        'secret' => $turnstileSecret,
                        'response' => $request->input('turnstile_token'),
                        'remoteip' => $request->ip(),
                    ]
                );

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Security verification service unavailable. Please try again.',
                ], 503);
            }

            $verification = $response->json();

            if (
                !is_array($verification) ||
                ($verification['success'] ?? false) !== true
            ) {
                \Illuminate\Support\Facades\Log::warning(
                    'Cloudflare Turnstile verification failed',
                    [
                        'error_codes' => is_array($verification)
                            ? ($verification['error-codes'] ?? [])
                            : [],
                        'hostname' => is_array($verification)
                            ? ($verification['hostname'] ?? null)
                            : null,
                    ]
                );
            }

            $allowedHostnames = [
                'globexacapital.com',
                'www.globexacapital.com',
            ];

            if (
                !is_array($verification) ||
                ($verification['success'] ?? false) !== true ||
                !in_array(
                    $verification['hostname'] ?? '',
                    $allowedHostnames,
                    true
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Security verification failed. Please try again.',
             
                ], 422);
            }

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Security verification service unavailable. Please try again.',
            ], 503);
        }

        $otp = (string) random_int(100000, 999999);

        $registrationToken = Str::random(64);

        $cacheKey = 'registration:' .
            hash('sha256', $registrationToken);

        $expiresAt = now()->addMinutes(self::OTP_EXPIRY_MINUTES);

        $pending = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password_hash' => Hash::make($data['password']),
            'referral_id' => $referrer->id,
            'referral_side' => $data['referral_side'],
            'referral_code' => $data['referral_code'],
            'ip_hash' => $ipHash,
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => $expiresAt->timestamp,
        ];

        Cache::put(
            $cacheKey,
            $pending,
            $expiresAt
        );

        try {
            Mail::to($data['email'])->send(
                new EmailVerificationOtp($otp)
            );
        } catch (Throwable $e) {
            Cache::forget($cacheKey);

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to send verification email.',
            ], 503);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully.',
            'registration_token' => $registrationToken,
            'expires_in' => self::OTP_EXPIRY_MINUTES * 60,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Step 2: Verify OTP and create client
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'registration_token' => [
                'required',
                'string',
                'size:64',
            ],
            'otp' => [
                'required',
                'digits:6',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $request->input('registration_token');

        $cacheKey = 'registration:' .
            hash('sha256', $token);

        // Atomic lock prevents concurrent reuse of the same OTP.
        $lock = Cache::lock(
            'registration-lock:' . hash('sha256', $token),
            15
        );

        if (!$lock->get()) {
            return response()->json([
                'success' => false,
                'message' => 'Registration is being processed.',
            ], 429);
        }

        try {
            $pending = Cache::get($cacheKey);

            if (!$pending) {
                return response()->json([
                    'success' => false,
                    'message' => 'OTP expired or invalid.',
                ], 422);
            }

            if (
                !isset($pending['expires_at']) ||
                now()->timestamp >= (int) $pending['expires_at']
            ) {
                Cache::forget($cacheKey);

                return response()->json([
                    'success' => false,
                    'message' => 'OTP expired. Please register again.',
                ], 422);
            }

            if (
                ($pending['attempts'] ?? 0) >=
                self::MAX_OTP_ATTEMPTS
            ) {
                Cache::forget($cacheKey);

                return response()->json([
                    'success' => false,
                    'message' => 'Too many incorrect OTP attempts.',
                ], 429);
            }

            if (!Hash::check(
                $request->input('otp'),
                $pending['otp_hash']
            )) {
                $pending['attempts']++;

                if (
                    $pending['attempts'] >=
                    self::MAX_OTP_ATTEMPTS
                ) {
                    Cache::forget($cacheKey);
                } else {
                    Cache::put(
                        $cacheKey,
                        $pending,
                        max(1, (int) $pending['expires_at'] - now()->timestamp)
                    );
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid OTP.',
                ], 422);
            }

            // Atomic lock serializes registrations sharing an IP, including different OTP tokens.
            $ipHash = $this->ipFingerprint($request);
            if (!hash_equals($pending['ip_hash'] ?? '', $ipHash)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your network changed. Please restart registration.',
                ], 422);
            }

            $ipLock = Cache::lock('registration-ip:' . $ipHash, 60);
            if (!$ipLock->get()) {
                return response()->json([
                    'success' => false,
                    'message' => 'A registration from this network is already being processed.',
                ], 429);
            }

            $emailLock = Cache::lock('registration-email:' . hash('sha256', mb_strtolower($pending['email'])), 60);
            $emailLockAcquired = false;
            try {
                if (!($emailLockAcquired = $emailLock->get())) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Registration for this email is already being processed.',
                    ], 429);
                }

                if ($restriction = $this->registrationRestrictionResponse($pending['email'], $ipHash)) {
                    return $restriction;
                }

                $client = DB::transaction(function () use ($pending, $ipHash) {
                    $referrer = $this->findReferrer($pending['referral_code']);
                    if (!$referrer || (int) $referrer->id !== (int) $pending['referral_id'] ||
                        strtoupper(substr($pending['referral_code'], -1)) !== $pending['referral_side']) {
                        throw new \RuntimeException('Referral validation failed.');
                    }

                    // Recheck within the transaction to avoid stale email decisions.
                    if (Client::whereRaw('LOWER(email) = ?', [mb_strtolower($pending['email'])])->exists()) {
                        throw new \RuntimeException('Email already registered.');
                    }

                    $side = $pending['referral_side'] === 'R' ? 1 : 0;
                    $client = Client::create([
                        'ref_id' => $referrer->id,
                        'site' => $side,
                        'name' => $pending['name'],
                        'email' => $pending['email'],
                        'phone' => $pending['phone'],
                        'password' => $pending['password_hash'],
                        'level' => $referrer->level + 1,
                    ]);

                    $client->update([
                        'left_side' => base_convert($client->id, 10, 36) . 'L',
                        'right_side' => base_convert($client->id, 10, 36) . 'R',
                    ]);

                    DB::table('registration_ip_cooldowns')->updateOrInsert(
                        ['ip_hash' => $ipHash],
                        [
                            'registered_at' => now(),
                            'expires_at' => now()->addMinutes(self::IP_COOLDOWN_MINUTES),
                        ]
                    );

                    return $client;
                });
            } finally {
                if ($emailLockAcquired) {
                    $emailLock->release();
                }
                $ipLock->release();
            }

            Cache::forget($cacheKey);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Registration could not be completed.',
            ], 500);

        } finally {
            $lock->release();
        }

        try {
            Mail::to($client->email)->send(
                new RegistrationSuccessMail($client)
            );
        } catch (Throwable $e) {
            // Registration already succeeded.
            report($e);
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration successful. Please check your email.',
        ]);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}