<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotBanned
{
    public const MESSAGE = 'Anda diblokir admin, silahkan hubungkan admin untuk membukanya.';

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_banned) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => self::MESSAGE,
                ], 403);
            }

            return redirect()->route('login')
                ->with('banned_notice', self::MESSAGE)
                ->withErrors(['email' => self::MESSAGE]);
        }

        return $next($request);
    }
}
