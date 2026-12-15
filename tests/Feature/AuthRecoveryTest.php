<?php

namespace Tests\Feature;

use App\Mail\PasswordResetOtpMail;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_offer_google_authentication_and_login_shows_password_recovery(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('action="/login"', false)
            ->assertSee(route('google.redirect'), false)
            ->assertSee(route('password.otp.show'), false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('google.redirect'), false);
    }

    public function test_login_is_locked_for_six_hours_after_three_failed_password_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'login-lock@example.com',
            'password' => 'CorrectPassword123!',
        ]);
        $loginData = [
            'email' => $user->email,
            'password' => 'IncorrectPassword123!',
        ];

        $this->from(route('login'))
            ->post(route('login.store'), $loginData)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->from(route('login'))
            ->post(route('login.store'), $loginData)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->from(route('login'))
            ->post(route('login.store'), $loginData)
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam 6 jam.',
            ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'CorrectPassword123!',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(6)->hours();
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'CorrectPassword123!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_successful_login_clears_failed_login_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'login-retry@example.com',
            'password' => 'CorrectPassword123!',
        ]);
        $wrongCredentials = [
            'email' => $user->email,
            'password' => 'IncorrectPassword123!',
        ];

        $this->from(route('login'))->post(route('login.store'), $wrongCredentials);
        $this->from(route('login'))->post(route('login.store'), $wrongCredentials);
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'CorrectPassword123!',
        ])->assertRedirect(route('home'));

        auth()->logout();
        $this->from(route('login'))
            ->post(route('login.store'), $wrongCredentials)
            ->assertSessionHasErrors('email');
    }

    public function test_google_login_fails_with_a_clear_message_when_oauth_is_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
            'services.google.redirect' => null,
        ]);

        $this->get(route('google.redirect'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');
    }

    public function test_google_oauth_creates_a_user_only_from_a_verified_google_profile(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'google-access-token',
                'token_type' => 'Bearer',
            ]),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'id' => 'google-subject-123',
                'email' => 'google-user@example.com',
                'verified_email' => true,
                'name' => 'Google User',
            ]),
        ]);

        $redirectResponse = $this->get(route('google.redirect'))->assertRedirect();
        parse_str((string) parse_url($redirectResponse->headers->get('Location'), PHP_URL_QUERY), $query);
        $this->assertSame('google-client-id', $query['client_id']);
        $this->assertSame('http://localhost/auth/google/callback', $query['redirect_uri']);
        $this->assertSame('code', $query['response_type']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertNotEmpty($query['state']);
        $this->assertNotEmpty($query['code_challenge']);
        $this->withSession([
            'google_oauth_state' => 'valid-oauth-state',
            'google_oauth_verifier' => 'a-secure-pkce-code-verifier',
        ])->get(route('google.callback', [
            'state' => 'valid-oauth-state',
            'code' => 'google-authorization-code',
        ]))->assertRedirect(route('home'));

        $user = User::where('email', 'google-user@example.com')->firstOrFail();
        $this->assertSame('google_user', $user->username);
        $this->assertSame('google-subject-123', $user->google_id);
        $this->assertSame('user', $user->role);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Auth::check());
        Http::assertSent(fn ($request) => $request->url() === 'https://oauth2.googleapis.com/token'
            && $request['code_verifier'] === 'a-secure-pkce-code-verifier');
    }

    public function test_google_oauth_rejects_an_invalid_state_and_unverified_email(): void
    {
        $this->withSession([
            'google_oauth_state' => 'expected-state',
            'google_oauth_verifier' => 'secure-code-verifier',
        ])->get(route('google.callback', [
            'state' => 'different-state',
            'code' => 'authorization-code',
        ]))->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'token']),
            'https://www.googleapis.com/oauth2/v2/userinfo' => Http::response([
                'id' => 'unverified-subject',
                'email' => 'unverified@example.com',
                'verified_email' => false,
                'name' => 'Unverified User',
            ]),
        ]);

        $this->withSession([
            'google_oauth_state' => 'verified-state',
            'google_oauth_verifier' => 'secure-code-verifier',
        ])->get(route('google.callback', [
            'state' => 'verified-state',
            'code' => 'authorization-code',
        ]))->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertDatabaseMissing('users', ['email' => 'unverified@example.com']);
    }

    public function test_password_reset_sends_an_otp_and_changes_password_once(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'reset-me@example.com']);
        StoreSetting::create([
            'key' => 'login_background_image',
            'value' => 'appearance/login-background.jpg',
        ]);

        $this->get(route('password.otp.show'))
            ->assertOk()
            ->assertSee('<body class="auth-page"', false)
            ->assertSee('Lupa password?')
            ->assertSee('class="otp-card"', false)
            ->assertSee('class="otp-progress"', false)
            ->assertSee('Kembali ke Login')
            ->assertSee('class="auth-page"', false)
            ->assertDontSee('login_background_image')
            ->assertDontSee('name="password_confirmation"', false);
        $this->post(route('password.otp.send'), ['email' => $user->email])
            ->assertRedirect(route('password.otp.show'))
            ->assertSessionHas('status');

        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use (&$otp): bool {
            $otp = $mail->otp;

            return preg_match('/^[0-9]{6}$/', $otp) === 1;
        });

        $challenge = \DB::table('password_reset_otps')->where('email', $user->email)->first();
        $this->assertNotNull($challenge);
        $this->assertTrue(Hash::check($otp, $challenge->otp_hash));
        $this->assertNotSame($otp, $challenge->otp_hash);

        $this->post(route('password.otp.reset'), [
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ])->assertSessionHasErrors('otp');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->post(route('password.otp.verify'), [
            'email' => $user->email,
            'otp' => $otp,
        ])->assertRedirect(route('password.otp.show'))
            ->assertSessionHas('status');
        $this->get(route('password.otp.show'))
            ->assertOk()
            ->assertSee('Buat password baru')
            ->assertSee('name="password_confirmation"', false)
            ->assertDontSee('name="otp"', false);

        $this->post(route('password.otp.reset'), [
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewSecurePassword123!', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_otps', ['email' => $user->email]);
    }

    public function test_password_reset_clears_the_login_lockout_and_allows_login_with_new_password(): void
    {
        Mail::fake();
        $email = 'locked-reset@example.com';
        $user = User::factory()->create(['email' => $email]);
        $attemptKey = 'login-attempts:' . hash('sha256', $email);
        $lockKey = 'login-lockout:' . hash('sha256', $email);

        foreach (range(1, 3) as $attempt) {
            $this->post(route('login.store'), [
                'email' => $email,
                'password' => 'IncorrectPassword123!',
            ]);
        }

        $this->assertTrue(Cache::has($lockKey));
        $this->assertSame(0, RateLimiter::attempts($attemptKey));

        $this->post(route('password.otp.send'), ['email' => $email]);
        Mail::assertSent(PasswordResetOtpMail::class, function (PasswordResetOtpMail $mail) use (&$otp): bool {
            $otp = $mail->otp;

            return preg_match('/^[0-9]{6}$/', $otp) === 1;
        });

        $this->post(route('password.otp.verify'), [
            'email' => $email,
            'otp' => $otp,
        ])->assertRedirect(route('password.otp.show'));

        $this->post(route('password.otp.reset'), [
            'password' => 'NewSecurePassword123!',
            'password_confirmation' => 'NewSecurePassword123!',
        ])->assertRedirect(route('login'));

        $this->assertFalse(Cache::has($lockKey));
        $this->assertSame(0, RateLimiter::attempts($attemptKey));

        $this->post(route('login.store'), [
            'email' => $email,
            'password' => 'NewSecurePassword123!',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_password_reset_otp_is_limited_and_expired_codes_are_rejected(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'otp-limit@example.com']);

        $this->post(route('password.otp.send'), ['email' => $user->email]);
        $challenge = \DB::table('password_reset_otps')->where('email', $user->email)->first();
        $this->assertNotNull($challenge);

        $this->travel(11)->minutes();
        $this->post(route('password.otp.verify'), [
            'email' => $user->email,
            'otp' => '123456',
        ])->assertSessionHasErrors('otp');

        $this->assertDatabaseMissing('password_reset_otps', ['email' => $user->email]);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
