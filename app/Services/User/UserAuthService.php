<?php
namespace App\Services\User;

use App\Events\PasswordResetRequested;
use App\Events\PasswordResetSuccess;
use App\Models\User;
use App\Models\EmailVerification;
use App\Services\Common\TokenService;
use App\Jobs\SendVerificationEmailJob;
use App\Models\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UserAuthService
{
    protected $tokenService;

    public function __construct(TokenService $tokenService)
    {
        $this->tokenService = $tokenService;
    }

    /**
     * Register
     */
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'password' => Hash::make($data['password'])
            ]);

            // 🔥 Send verification (no need separate event now)
            $this->sendVerification($user);

            return $this->tokenService->generateToken($user);
        });
    }

    /**
     * Login
     */
    public function login(array $data): array
    {
        $user = User::where('email', strtolower($data['email']))->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw new \Exception('Invalid credentials');
        }

        return $this->tokenService->generateToken($user);
    }

    /**
     * Send Verification Email
     */
    public function sendVerification(User $user): void
    {
        DB::transaction(function () use ($user) {

            // delete old tokens (rotation)
            EmailVerification::where('user_id', $user->id)->delete();

            $plainToken = Str::random(64);

            EmailVerification::create([
                'user_id' => $user->id,
                'token' => hash('sha256', $plainToken),
                'expires_at' => now()->addMinutes(60),
                'used' => false,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            SendVerificationEmailJob::dispatch($user, $plainToken);
        });
    }

    /**
     * Verify Email
     */
    public function verifyEmail(string $plainToken): bool
    {
        return DB::transaction(function () use ($plainToken) {

            $hashed = hash('sha256', $plainToken);

            $record = EmailVerification::where('token', $hashed)->first();

            if (!$record) {
                throw new \Exception('Invalid token');
            }

            // 🔥 FIX: get user directly
            $user = User::findOrFail($record->user_id);

            if ($user->email_verified_at) {
                $record->update(['used' => true]);
                return true;
            }

            if (!$record->isValid()) {
                EmailVerification::where('user_id', $record->user_id)
                    ->update(['used' => true]);

                throw new \Exception('Token expired or already used');
            }

            // ✅ FORCE UPDATE
            $user->email_verified_at = now();
            $user->save();

            // mark token used
            $record->update(['used' => true]);

            return true;
        });
    } 

    /**
     * Resend Verification
     */
    public function resendVerification(string $email): bool
    {
        $user = User::where('email', strtolower($email))->firstOrFail();

        if ($user->email_verified_at) {
            return true;
        }

        $this->sendVerification($user);

        return true;
    }

    public function forgotPassword(string $email): bool
{
    $user = User::where('email', strtolower($email))->first();

    // security → don't reveal if email exists
    if (!$user) {
        return true;
    }

    // delete old tokens
    PasswordReset::where('user_id', $user->id)->delete();

    $plainToken = \Str::random(64);

    PasswordReset::create([
        'user_id' => $user->id,
        'token' => hash('sha256', $plainToken),
        'expires_at' => now()->addMinutes(30),
        'used' => false,
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent()
    ]);

    // ✅ Event trigger
    event(new PasswordResetRequested($user, $plainToken));

    return true;
    }

    public function resetPassword(string $plainToken, string $password): bool
    {
    return DB::transaction(function () use ($plainToken, $password) {

        $hashed = hash('sha256', $plainToken);

        $record = PasswordReset::where('token', $hashed)->first();

        if (!$record) {
            throw new \Exception('Invalid token');
        }

        if (!$record->isValid()) {
            throw new \Exception('Token expired or used');
        }

        // 🔥 get user directly (no relation risk)
        $user = User::findOrFail($record->user_id);

        // update password
        $user->password = Hash::make($password);
        $user->save();

        // mark used
        $record->update(['used' => true]);
        
        // fire event to send password change notification
        event(new PasswordResetSuccess($user));

        // 🔐 logout all sessions
        $user->tokens()->delete();

        Log::info('User action', [
            'user_id' => $user->id,
            'action' => 'password_changed',
            'ip' => request()->ip()
        ]);


        return true;
    });
    }
}