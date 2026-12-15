<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AdminLoginLockoutController extends Controller
{
    public function unlock(int $lockout): RedirectResponse
    {
        $entry = DB::table('login_lockouts')->where('id', $lockout)->firstOrFail();
        $email = Str::lower(trim($entry->email));
        $attemptKey = 'login-attempts:' . hash('sha256', $email);
        $lockKey = 'login-lockout:' . hash('sha256', $email);

        Cache::forget($lockKey);
        RateLimiter::clear($attemptKey);
        DB::table('login_lockouts')->where('id', $entry->id)->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Penguncian login untuk {$email} berhasil dibuka.");
    }
}
