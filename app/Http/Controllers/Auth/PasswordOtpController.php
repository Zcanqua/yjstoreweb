<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PasswordOtpController extends Controller
{
    public function show(): \Illuminate\View\View
    {
        $verifiedEmail = session('password_reset_verified_email');
        $verifiedUntil = session('password_reset_verified_until');

        if ($verifiedEmail && $verifiedUntil && now()->lessThan(now()->parse($verifiedUntil))) {
            return view('auth.password-otp', [
                'stage' => 'password',
                'email' => $verifiedEmail,
            ]);
        }

        if ($verifiedEmail || $verifiedUntil) {
            session()->forget(['password_reset_verified_email', 'password_reset_verified_until']);
        }

        $email = session('password_reset_email');

        return view('auth.password-otp', [
            'stage' => $email ? 'verify' : 'request',
            'email' => $email,
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($data['email']));
        session()->forget(['password_reset_verified_email', 'password_reset_verified_until']);
        session(['password_reset_email' => $email]);
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user) {
            $challenge = DB::transaction(function () use ($email) {
                $existing = DB::table('password_reset_otps')
                    ->where('email', $email)
                    ->lockForUpdate()
                    ->first();

                if (
                    $existing
                    && $existing->last_sent_at
                    && now()->parse($existing->last_sent_at)->isAfter(now()->subMinute())
                ) {
                    return null;
                }

                $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                DB::table('password_reset_otps')->updateOrInsert(
                    ['email' => $email],
                    [
                        'otp_hash' => Hash::make($otp),
                        'expires_at' => now()->addMinutes(10),
                        'attempts' => 0,
                        'last_sent_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                return $otp;
            });

            if ($challenge !== null) {
                try {
                    Mail::to($user->email)->send(new PasswordResetOtpMail($challenge));
                } catch (TransportExceptionInterface $exception) {
                    DB::table('password_reset_otps')->where('email', $email)->delete();
                    Log::error('Password reset OTP email could not be sent.', [
                        'email' => $email,
                        'error' => $exception->getMessage(),
                    ]);

                    throw ValidationException::withMessages([
                        'email' => 'Email OTP tidak dapat dikirim saat ini. Periksa konfigurasi email lalu coba lagi.',
                    ]);
                }
            }
        }

        return redirect()
            ->route('password.otp.show')
            ->withInput(['email' => $email])
            ->with('status', 'Jika email terdaftar, kode OTP akan dikirim. Periksa inbox atau folder spam.');
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = strtolower(trim($data['email']));
        $result = DB::transaction(function () use ($data, $email): string {
            $challenge = DB::table('password_reset_otps')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (! $challenge) {
                return 'invalid';
            }

            if (now()->greaterThan(now()->parse($challenge->expires_at)) || $challenge->attempts >= 5) {
                DB::table('password_reset_otps')->where('email', $email)->delete();

                return 'expired';
            }

            if (! Hash::check($data['otp'], $challenge->otp_hash)) {
                $attempts = $challenge->attempts + 1;
                if ($attempts >= 5) {
                    DB::table('password_reset_otps')->where('email', $email)->delete();
                } else {
                    DB::table('password_reset_otps')
                        ->where('email', $email)
                        ->update(['attempts' => $attempts, 'updated_at' => now()]);
                }

                return 'invalid';
            }

            $user = User::whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->first();
            if (! $user) {
                DB::table('password_reset_otps')->where('email', $email)->delete();

                return 'invalid';
            }

            DB::table('password_reset_otps')->where('email', $email)->delete();

            return 'success';
        }, 3);

        if ($result !== 'success') {
            throw ValidationException::withMessages([
                'otp' => $result === 'expired'
                    ? 'Kode OTP sudah kedaluwarsa. Minta kode baru.'
                    : 'Email atau kode OTP tidak valid.',
            ]);
        }

        session()->forget('password_reset_email');
        session([
            'password_reset_verified_email' => $email,
            'password_reset_verified_until' => now()->addMinutes(10)->toIso8601String(),
        ]);

        return redirect()
            ->route('password.otp.show')
            ->with('status', 'Email berhasil diverifikasi. Sekarang buat password baru.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $email = session('password_reset_verified_email');
        $verifiedUntil = session('password_reset_verified_until');

        if (! $email || ! $verifiedUntil || now()->greaterThanOrEqualTo(now()->parse($verifiedUntil))) {
            session()->forget(['password_reset_verified_email', 'password_reset_verified_until']);

            throw ValidationException::withMessages([
                'otp' => 'Verifikasi OTP diperlukan sebelum membuat password baru.',
            ]);
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if (! $user) {
            session()->forget(['password_reset_verified_email', 'password_reset_verified_until']);

            throw ValidationException::withMessages([
                'email' => 'Akun tidak ditemukan. Silakan mulai ulang proses reset password.',
            ]);
        }

        DB::transaction(function () use ($data, $email): void {
            $user = User::whereRaw('LOWER(email) = ?', [$email])->lockForUpdate()->firstOrFail();
            $user->forceFill([
                'password' => Hash::make($data['password']),
                'remember_token' => Str::random(60),
            ])->save();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('login_lockouts')->where('email', strtolower(trim($email)))->delete();
        }, 3);

        $attemptKey = 'login-attempts:' . hash('sha256', $email);
        $lockKey = 'login-lockout:' . hash('sha256', $email);
        RateLimiter::clear($attemptKey);
        Cache::forget($lockKey);

        session()->forget([
            'password_reset_email',
            'password_reset_verified_email',
            'password_reset_verified_until',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
