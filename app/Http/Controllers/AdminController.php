<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\TopUp;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $this->syncLegacyLoginLockouts();

        $totalPesanan = Order::count();

        $pesananPending = Order::where('status', 'pending')->count();

        $pesananBerhasil = Order::where('status', 'success')->count();

        $totalTopUp = TopUp::count();

        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(10)
            ->get();

        $users = User::where('role', 'user')
            ->orWhere('id', auth()->id())
            ->orderBy('username')
            ->get(['id', 'username', 'email', 'balance']);

        $loginLockouts = DB::table('login_lockouts')
            ->where('locked_until', '>', now())
            ->latest('locked_until')
            ->get()
            ->map(function (object $lockout): object {
                $lockout->device = $this->deviceFromUserAgent($lockout->user_agent);
                $lockout->browser = $this->browserFromUserAgent($lockout->user_agent);

                return $lockout;
            });

        return view('admin.dashboard', compact(
            'totalPesanan',
            'pesananPending',
            'pesananBerhasil',
            'totalTopUp',
            'pesananTerbaru',
            'users',
            'loginLockouts'
        ));
    }

    private function syncLegacyLoginLockouts(): void
    {
        $cacheKeys = [];

        foreach (User::query()->pluck('email') as $email) {
            $normalizedEmail = strtolower(trim($email));
            $cacheKeys['login-lockout:' . hash('sha256', $normalizedEmail)] = $normalizedEmail;
        }

        if ($cacheKeys === []) {
            return;
        }

        $cachedLockouts = Cache::many(array_keys($cacheKeys));

        foreach ($cacheKeys as $cacheKey => $email) {
            $lockedUntil = $cachedLockouts[$cacheKey] ?? null;

            if (! is_numeric($lockedUntil) || (int) $lockedUntil <= now()->timestamp) {
                continue;
            }

            DB::table('login_lockouts')->insertOrIgnore([
                'email' => $email,
                    'failed_attempts' => 3,
                    'locked_until' => \Illuminate\Support\Carbon::createFromTimestamp((int) $lockedUntil),
                    'ip_address' => null,
                    'user_agent' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
            ]);
        }
    }

    private function deviceFromUserAgent(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'Tidak diketahui';
        }

        return match (true) {
            preg_match('/iPad/i', $userAgent) === 1 => 'iPad',
            preg_match('/iPhone|iPod/i', $userAgent) === 1 => 'iPhone',
            preg_match('/Android/i', $userAgent) === 1 => 'Android',
            preg_match('/Windows NT|Macintosh|Mac OS X|X11|Linux/i', $userAgent) === 1 => 'Desktop',
            default => 'Tidak diketahui',
        };
    }

    private function browserFromUserAgent(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'Tidak diketahui';
        }

        return match (true) {
            preg_match('/Edg(?:e|A|iOS)?\//i', $userAgent) === 1 => 'Microsoft Edge',
            preg_match('/OPR\//i', $userAgent) === 1 => 'Opera',
            preg_match('/Firefox\/|FxiOS\//i', $userAgent) === 1 => 'Firefox',
            preg_match('/Chrome\/|CriOS\//i', $userAgent) === 1 => 'Google Chrome',
            preg_match('/Safari\//i', $userAgent) === 1 => 'Safari',
            preg_match('/MSIE|Trident\//i', $userAgent) === 1 => 'Internet Explorer',
            default => 'Tidak diketahui',
        };
    }
}