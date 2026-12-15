<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsNotBanned;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 3;

    private const LOGIN_LOCKOUT_SECONDS = 21600;

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $email = Str::lower(trim($credentials['email']));
        $attemptKey = 'login-attempts:' . hash('sha256', $email);
        $lockKey = 'login-lockout:' . hash('sha256', $email);
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (
            $user?->is_banned
            && Hash::check($credentials['password'], $user->getAuthPassword())
        ) {
            return back()
                ->with('banned_notice', EnsureUserIsNotBanned::MESSAGE)
                ->withErrors(['email' => EnsureUserIsNotBanned::MESSAGE])
                ->onlyInput('email');
        }

        if (Cache::has($lockKey)) {
            return back()
                ->withErrors([
                    'email' => $this->lockoutMessage((int) Cache::get($lockKey)),
                ])
                ->onlyInput('email');
        }

        $credentials['is_banned'] = false;

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($attemptKey);
            Cache::forget($lockKey);
            DB::table('login_lockouts')->where('email', $email)->delete();
            $request->session()->regenerate();

            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Login berhasil! Selamat datang di YJ Store.');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Login berhasil! Selamat datang di YJ Store.');
        }

        RateLimiter::hit($attemptKey, self::LOGIN_LOCKOUT_SECONDS);

        if (RateLimiter::attempts($attemptKey) >= self::MAX_LOGIN_ATTEMPTS) {
            RateLimiter::clear($attemptKey);
            $lockedUntil = now()->addSeconds(self::LOGIN_LOCKOUT_SECONDS);
            Cache::put($lockKey, $lockedUntil->timestamp, $lockedUntil);
            DB::table('login_lockouts')->updateOrInsert(
                ['email' => $email],
                [
                    'failed_attempts' => self::MAX_LOGIN_ATTEMPTS,
                    'locked_until' => $lockedUntil,
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            return back()
                ->withErrors([
                    'email' => $this->lockoutMessage($lockedUntil->timestamp),
                ])
                ->onlyInput('email');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah. Akun akan dikunci sementara setelah 3 percobaan gagal.',
            ])
            ->onlyInput('email');
    }

    private function lockoutMessage(int $lockedUntil): string
    {
        $remainingSeconds = max(1, $lockedUntil - now()->timestamp);
        $remainingMinutes = (int) ceil($remainingSeconds / 60);
        $hours = intdiv($remainingMinutes, 60);
        $minutes = $remainingMinutes % 60;
        $remaining = $hours > 0
            ? "{$hours} jam" . ($minutes > 0 ? " {$minutes} menit" : '')
            : "{$minutes} menit";

        return "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$remaining}.";
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
