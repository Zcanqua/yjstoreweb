<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_bearer_token_for_protected_endpoint(): void
    {
        $this->getJson('/api/me')
            ->assertUnauthorized()
            ->assertJson([
                'status' => 'error',
                'message' => 'Autentikasi diperlukan.',
            ]);
    }

    public function test_api_login_returns_sanctum_token_and_me_returns_user(): void
    {
        $user = User::factory()->create([
            'email' => 'api-user@example.com',
            'password' => 'password',
            'role' => 'user',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'api-user@example.com',
            'password' => 'password',
        ]);

        $login->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['user', 'token'],
            ]);

        $token = $login->json('data.token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'api-user@example.com');
    }

    public function test_api_login_validation_uses_standard_error_format(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJson([
                'status' => 'error',
                'message' => 'Validasi input gagal.',
            ])
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_api_registration_creates_user_and_token_atomically(): void
    {
        $response = $this->postJson('/api/register', [
            'username' => 'transaction_user',
            'email' => 'transaction@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['user', 'token'],
            ]);

        $this->assertDatabaseHas('users', [
            'username' => 'transaction_user',
            'email' => 'transaction@example.com',
            'role' => 'user',
        ]);
        $this->assertDatabaseCount('personal_access_tokens', 1);
    }
}
