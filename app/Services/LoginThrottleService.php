<?php

namespace App\Services;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginThrottleService
{
    /** Sisa detik penguncian login untuk IP ini (0 = tidak terkunci). */
    public function lockedSeconds(string $ip): int
    {
        $key = $this->lockKey($ip);

        return RateLimiter::tooManyAttempts($key, 1) ? RateLimiter::availableIn($key) : 0;
    }

    /** Catat satu kegagalan login. Mengembalikan lama kunci (detik) jika batas tercapai, selain itu 0. */
    public function recordFailure(string $email, string $ip): int
    {
        $key = $this->failureKey($email, $ip);

        RateLimiter::hit($key, config('admin.login.attempt_window'));

        if (RateLimiter::attempts($key) < config('admin.login.max_attempts')) {
            return 0;
        }

        // Hitungan direset agar setelah kunci habis admin mendapat percobaan penuh lagi
        RateLimiter::clear($key);
        $seconds = (int) config('admin.login.lockout_seconds');
        RateLimiter::hit($this->lockKey($ip), $seconds);

        return $seconds;
    }

    public function clear(string $email, string $ip): void
    {
        RateLimiter::clear($this->failureKey($email, $ip));
    }

    private function failureKey(string $email, string $ip): string
    {
        return 'login-failure|'.Str::transliterate(Str::lower($email).'|'.$ip);
    }

    private function lockKey(string $ip): string
    {
        return 'login-lock|'.$ip;
    }
}
