<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsNotBanned;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect');

        if (! (is_string($clientId) && $clientId !== ''
            && is_string($redirectUri) && $redirectUri !== ''
            && filled(config('services.google.client_secret')))) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Atur GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, dan GOOGLE_REDIRECT_URI di environment aplikasi.',
            ]);
        }

        $state = Str::random(64);
        $verifier = Str::random(96);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $request->session()->put([
            'google_oauth_state' => $state,
            'google_oauth_verifier' => $verifier,
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        $verifier = $request->session()->pull('google_oauth_verifier');
        $state = $request->query('state');
        $code = $request->query('code');

        if (
            ! is_string($expectedState)
            || ! is_string($verifier)
            || ! is_string($state)
            || ! hash_equals($expectedState, $state)
            || ! is_string($code)
            || $code === ''
        ) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google dibatalkan atau sesi tidak valid. Silakan coba lagi.',
            ]);
        }

        try {
            $tokenResponse = Http::asForm()
                ->acceptJson()
                ->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'redirect_uri' => config('services.google.redirect'),
                    'grant_type' => 'authorization_code',
                    'code_verifier' => $verifier,
                ]);
            $tokenResponse->throw();

            $accessToken = $tokenResponse->json('access_token');
            if (! is_string($accessToken) || $accessToken === '') {
                Log::warning('Google OAuth token response did not contain an access token.');

                return redirect()->route('login')->withErrors([
                    'google' => 'Google tidak dapat menyelesaikan login. Silakan coba lagi.',
                ]);
            }

            $profileResponse = Http::withToken($accessToken)
                ->acceptJson()
                ->timeout(10)
                ->get('https://www.googleapis.com/oauth2/v2/userinfo');
            $profileResponse->throw();
            $profile = $profileResponse->json();
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Google OAuth request failed.', [
                'error' => $exception->getMessage(),
            ]);

            return redirect()->route('login')->withErrors([
                'google' => 'Tidak dapat terhubung ke Google. Silakan coba lagi.',
            ]);
        }

        if (! is_array($profile)) {
            Log::warning('Google OAuth returned a malformed user profile.');

            return redirect()->route('login')->withErrors([
                'google' => 'Google tidak mengembalikan data akun yang valid. Silakan coba lagi.',
            ]);
        }

        $subject = $profile['id'] ?? null;
        $email = $profile['email'] ?? null;
        $name = $profile['name'] ?? null;
        $emailVerified = filter_var($profile['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if (
            ! is_string($subject) || $subject === ''
            || ! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($name) || trim($name) === ''
            || ! $emailVerified
        ) {
            Log::warning('Google OAuth returned an invalid or unverified user profile.');

            return redirect()->route('login')->withErrors([
                'google' => 'Akun Google tidak memiliki email terverifikasi yang valid.',
            ]);
        }

        $user = DB::transaction(function () use ($subject, $email, $name): User {
            $user = User::where('google_id', $subject)
                ->lockForUpdate()
                ->first();

            if ($user) {
                return $user;
            }

            $user = User::whereRaw('LOWER(email) = ?', [strtolower($email)])
                ->lockForUpdate()
                ->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $subject,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();

                return $user;
            }

            $user = User::create([
                'username' => User::generateUniqueUsername($name),
                'email' => $email,
                'password' => Str::random(64),
            ]);

            $user->forceFill([
                'google_id' => $subject,
                'email_verified_at' => now(),
            ])->save();

            return $user;
        }, 3);

        if ($user->is_banned) {
            return redirect()->route('login')
                ->with('banned_notice', EnsureUserIsNotBanned::MESSAGE)
                ->withErrors(['google' => EnsureUserIsNotBanned::MESSAGE]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')->with('success', 'Login Google berhasil.')
            : redirect()->intended(route('home'))->with('success', 'Login Google berhasil.');
    }
}
