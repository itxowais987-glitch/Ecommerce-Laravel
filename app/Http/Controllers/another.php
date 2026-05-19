<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Mail\Auth\NewDeviceAlert;
use App\Models\LoginHistory;
use App\Models\User;
use App\Models\UserSession;
use App\Services\User\Auth\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function index()
    {
        return view('user.auth.login');
    }

    public function requestOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = $request->email;
        Log::info('[OTP Request] Email received', ['email' => $email]);

        $rateLimit = $this->otpService->checkRateLimit($email, $request->ip());
        if (! $rateLimit['allowed']) {
            return response()->json([
                'success' => false,
                'message' => $rateLimit['message'],
            ], 429);
        }

        $user = User::where('email', $email)->first();
        if ($user && $user->isSuspended()) {
            return response()->json([
                'success' => false,
                'message' => 'Account is suspended. Please contact support.',
            ], 403);
        }

        try {
            $this->otpService->generateAndSendOtp($email);

            return response()->json([
                'success' => true,
                'message' => 'Access code sent to your email.',
            ]);
        } catch (\Exception $e) {
            \Log::error('OTP send failed: '.$e->getMessage());

            return response()->json([
                'success' => true,
                'message' => 'Access code sent to your email.',
            ]);
        }
    }

    public function verifyOtp(Request $request)
    {
        Log::info('[OTP Verification] Attempt started', ['email' => $request->email, 'otp_received' => $request->otp]);

        $request->validate([
            'email' => 'required|email|max:255',
            'otp' => 'required|string|size:6',
            'device_fingerprint' => 'nullable|string',
        ]);

        $email = $request->email;
        $otp = $request->otp;

        $validation = $this->otpService->validateOtp($email, $otp);

        Log::debug('[OTP Service] Raw Result:', $validation);

        if (! $validation['valid']) {
            $isLocked = $validation['locked'] ?? false;

            Log::warning('[OTP Verification] Invalid OTP', [
                'email' => $email,
                'locked' => $isLocked,
                'message' => $validation['message'] ?? 'No message provided',
            ]);

            return response()->json([
                'success' => false,
                'message' => $validation['message'] ?? 'Invalid verification code.',
                'locked' => $isLocked,
            ], $isLocked ? 423 : 422);
        }

        $user = User::where('email', $email)->first();
        $isNewUser = false;

        if (! $user) {
            Log::info('[OTP Verification] Creating new user', ['email' => $email]);
            $user = User::create([
                'email' => $email,
                'password' => null,
                'status' => 'active',
                'is_active' => true,
                'name' => null,
            ]);
            $isNewUser = true;

            event(new \App\Events\UserRegistered($user));
        }

        if (! $user->is_active) {
            Log::error('[OTP Verification] Inactive user blocked', ['email' => $email]);

            return response()->json([
                'success' => false,
                'message' => 'Account is not active. Please contact support.',
            ], 403);
        }

        Auth::login($user, true);
        Log::info('[OTP Verification] User logged in', ['user_id' => $user->id]);

        session(['device_fingerprint' => $request->device_fingerprint]);

        UserSession::createForUser($user, $request->device_fingerprint);

        $isNewDevice = $this->isNewDevice($user, $request);

        if ($isNewDevice && ! $isNewUser) {
            $this->sendNewDeviceAlert($user, $request);
            Log::info('[DEVICE_ALERT] New device detected, alert sent', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
            ]);
        }

        $this->recordLoginHistory($user, $request);

        $user->resetOtpAttempts();

        $user->update([
            'last_login_at' => now(),
        ]);

        Log::info('[OTP Verification] Login successful', [
            'is_new_user' => $isNewUser,
            'is_new_device' => $isNewDevice,
        ]);

        $deviceInfo = null;
        if ($isNewDevice) {
            $deviceInfo = LoginHistory::parseUserAgent($request->userAgent());
            $deviceInfo['ip'] = $request->ip();
            $deviceInfo['location'] = $this->getLocationFromIp($request->ip());
            $deviceInfo['login_at'] = now()->format('Y-m-d H:i:s');
        }

        return response()->json([
            'success' => true,
            'message' => 'Authentication successful.',
            'is_new_user' => $isNewUser,
            'is_new_device' => $isNewDevice,
            'new_device_info' => $deviceInfo,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                'has_name' => ! empty($user->name),
            ],
        ]);
    }

    public function completeOnboarding(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please login again.',
            ], 401);
        }

        $user->update(['name' => $request->name]);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => [
                'name' => $user->name,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $currentSessionId = session()->getId();

        if ($user) {
            UserSession::invalidateSession($currentSessionId);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function checkAuthStatus(Request $request)
    {
        if (Auth::check()) {
            $sessionId = session()->getId();
            $isActive = UserSession::where('session_id', $sessionId)
                ->where('user_id', Auth::id())
                ->where('is_active', true)
                ->exists();

            if (! $isActive) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return response()->json(['authenticated' => false]);
            }

            UserSession::where('session_id', $sessionId)
                ->where('user_id', Auth::id())
                ->update(['last_activity' => now()]);

            return response()->json([
                'authenticated' => true,
                'user' => [
                    'id' => Auth::id(),
                    'email' => Auth::user()->email,
                    'name' => Auth::user()->name,
                    'has_name' => ! empty(Auth::user()->name),
                ],
            ]);
        }

        return response()->json(['authenticated' => false]);
    }

    private function recordLoginHistory($user, $request)
    {
        $deviceInfo = LoginHistory::parseUserAgent($request->userAgent());
        $deviceFingerprint = $request->device_fingerprint;

        $isNewDevice = LoginHistory::isNewDeviceForUser(
            $user->id,
            $request->ip(),
            $request->userAgent(),
            $deviceFingerprint
        );

        $existingHistory = LoginHistory::where('user_id', $user->id)
            ->where(function ($q) use ($request, $deviceFingerprint) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('ip_address', $request->ip())
                        ->where('user_agent', $request->userAgent());
                });
                if ($deviceFingerprint) {
                    $q->orWhere('device_fingerprint', $deviceFingerprint);
                }
            })
            ->whereDate('login_at', now()->toDateString())
            ->first();

        if (! $existingHistory) {
            $loginHistory = LoginHistory::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_fingerprint' => $deviceFingerprint,
                'device_type' => $deviceInfo['device_type'],
                'browser' => $deviceInfo['browser'],
                'platform' => $deviceInfo['platform'],
                'location' => $this->getLocationFromIp($request->ip()),
                'is_new_device' => $isNewDevice,
                'alert_sent' => false,
                'login_at' => now(),
            ]);

            Log::info('[Login History] Record created', [
                'history_id' => $loginHistory->id,
                'is_new_device' => $isNewDevice,
            ]);

            return $loginHistory;
        }

        return $existingHistory;
    }

    private function isNewDevice($user, $request)
    {
        return LoginHistory::isNewDeviceForUser(
            $user->id,
            $request->ip(),
            $request->userAgent(),
            $request->device_fingerprint
        );
    }

    private function sendNewDeviceAlert($user, $request)
    {
        Log::info('🔐 [DEVICE_ALERT] New device alert process started', [
            'user_id' => $user->id,
            'ip' => $request->ip(),
        ]);

        $userAgent = $request->userAgent();
        $deviceInfo = LoginHistory::parseUserAgent($userAgent);

        Log::debug('📱 [DEVICE_ALERT] Parsed device info', [
            'user_id' => $user->id,
            'device_info' => $deviceInfo,
        ]);

        try {
            Log::info('📤 [DEVICE_ALERT] Queuing new device alert email', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            Mail::to($user->email)->queue(new NewDeviceAlert([
                'user' => $user,
                'ip' => $request->ip(),
                'deviceInfo' => $deviceInfo,
                'location' => $this->getLocationFromIp($request->ip()),
                'time' => now()->format('Y-m-d H:i:s'),
            ]));

            Log::info('✅ [DEVICE_ALERT] New device alert queued successfully', [
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('❌ [DEVICE_ALERT] Failed to send new device alert', [
                'user_id' => $user->id,
                'exception' => $e->getMessage(),
            ]);
        }
    }

    private function getLocationFromIp($ip)
    {
        // In production, use a service like ipinfo.io or maxmind
        // For now, return simplified location
        return 'Unknown Location';

        // Example with ipinfo.io (requires API key):
        // try {
        //     $response = Http::get("https://ipinfo.io/{$ip}/json?token=YOUR_TOKEN");
        //     $data = $response->json();
        //     return $data['city'] . ', ' . $data['country'] ?? 'Unknown';
        // } catch (\Exception $e) {
        //     return 'Unknown Location';
        // }
    }
}