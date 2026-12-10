<?php

namespace App\Services;

use Illuminate\Cache\RateLimiter;

class LoginAttemptRateLimiterService
{
    protected $limiter;

    /**
     * Create a new instance of the service.
     *
     * @param RateLimiter $limiter
     */
    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    /**
     * Checks if the login attempts limit has been reached.
     *
     * @return bool
     */
    public function isLimitReached(): bool
    {
        $key = $this->throttleKey();
        return $this->limiter->tooManyAttempts($key, 5, 30);
    }

    /**
     * Records a login attempt.
     *
     * @return void
     */
    public function recordAttempt(): void
    {
        $key = $this->throttleKey();
        $this->limiter->hit($key, env('THROTTLE_DECAY_SECONDS', 1800));
    }

    /**
     * Generates the throttle key based on the user's IP.
     *
     * @return string
     */
    protected function throttleKey(): string
    {
        return request()->ip();
    }


    /**
     * Get the number of minutes until the key is accessible again.
     *
     * @return int
     */
    public function minutesUntilAccessible(): int
    {
        $key = $this->throttleKey();
        $seconds = $this->limiter->availableIn($key);
        return ceil($seconds / 60);
    }

    /**
     * Get the count of remaining attempts until the key is being blocked.
     *
     * @return int
     */
    public function countOfRemainingAttempts(): int
    {
        $key = $this->throttleKey();
        return $this->limiter->retriesLeft($key, 5);
    }

    /**
     * Get the formatted throttle message with minutes.
     *
     * @return string
     */
    public function formattedThrottleMessage(): string
    {
        return __('auth.throttle_minutes', ['minutes' => $this->minutesUntilAccessible()]);
    }

    /**
     * Get the formatted remaning attempts message.
     *
     * @return string
     */
    public function formattedRemainingAttemptsMessage(): string
    {
        return __('auth.remainig_attempts', ['count' => $this->countOfRemainingAttempts()]);
    }
}
