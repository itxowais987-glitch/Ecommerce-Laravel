<?php

namespace App\Services\User\Auth;

use App\Mail\Auth\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    const OTP_LENGTH = 6;

    const OTP_EXPIRY_MINUTES = 5;

    const OTP_CACHE_PREFIX = 'auth_otp:';

    const MAX_ATTEMPTS = 5;

    const LOCKOUT_DURATION = 30;

    public function generateAndSendOtp($email)
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $cacheKey = self::OTP_CACHE_PREFIX.$email;
        Cache::put($cacheKey, [
            'otp' => $otp,
            'attempts' => 0,
            'created_at' => now(),
            'email' => $email,
        ], now()->addMinutes(self::OTP_EXPIRY_MINUTES));

        try {
            Mail::to($email)->queue(new OtpMail($otp));
            Log::info('[OTP] Email queued successfully', ['email' => $email]);
        } catch (\Exception $e) {
            Log::error('[OTP] Failed to queue email: '.$e->getMessage());
        }

        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update(['last_otp_request_at' => now()]);
        }

        return true;
    }

    public function validateOtp($email, $otp)
    {
        $cacheKey = self::OTP_CACHE_PREFIX.$email;
        $otpData = Cache::get($cacheKey);

        if (! $otpData) {
            return [
                'valid' => false,
                'message' => 'OTP expired or not requested',
                'attempts_remaining' => 0,
            ];
        }

        if ($otpData['attempts'] >= self::MAX_ATTEMPTS) {
            Cache::forget($cacheKey);

            return [
                'valid' => false,
                'message' => 'Too many attempts. Please request a new OTP.',
                'attempts_remaining' => 0,
                'locked' => true,
            ];
        }

        if ($otpData['otp'] === $otp) {
            Cache::forget($cacheKey);

            return [
                'valid' => true,
                'message' => 'OTP validated successfully',
                'user_exists' => User::where('email', $email)->exists(),
            ];
        } else {
            $otpData['attempts']++;
            $attemptsRemaining = self::MAX_ATTEMPTS - $otpData['attempts'];

            if ($attemptsRemaining > 0) {
                Cache::put($cacheKey, $otpData, now()->addMinutes(self::OTP_EXPIRY_MINUTES));
            } else {
                Cache::forget($cacheKey);
            }

            return [
                'valid' => false,
                'message' => $attemptsRemaining > 0
                    ? "Invalid OTP. {$attemptsRemaining} attempts remaining."
                    : 'Too many attempts. Please request a new OTP.',
                'attempts_remaining' => $attemptsRemaining,
                'locked' => $attemptsRemaining <= 0,
            ];
        }
    }

    public function checkRateLimit($email, $ipAddress)
    {
        $ipKey = 'auth_rate_limit:ip:'.$ipAddress;
        $ipRequests = Cache::get($ipKey, 0);

        if ($ipRequests >= 10) {
            return [
                'allowed' => false,
                'message' => 'Too many requests from this IP. Please try again later.',
            ];
        }

        $emailKey = 'auth_rate_limit:email:'.$email;
        $emailRequests = Cache::get($emailKey, 0);

        if ($emailRequests >= 3) {
            return [
                'allowed' => false,
                'message' => 'Please wait before requesting another OTP.',
            ];
        }

        Cache::put($ipKey, $ipRequests + 1, now()->addMinute());
        Cache::put($emailKey, $emailRequests + 1, now()->addMinutes(5));

        return ['allowed' => true];
    }
}