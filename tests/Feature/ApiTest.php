<?php

namespace Tests\Feature;

use App\Models\Order;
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

    public function test_games_api_uses_cursor_pagination_with_stable_ordering(): void
    {
        $firstPage = $this->getJson('/api/games?per_page=2')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => ['data', 'next_cursor', 'next_page_url', 'per_page'],
            ]);

        $firstGames = $firstPage->json('data.data');
        $nextCursor = $firstPage->json('data.next_cursor');

        $this->assertCount(2, $firstGames);
        $this->assertNotEmpty($nextCursor);

        $secondPage = $this->getJson('/api/games?per_page=2&cursor='.urlencode($nextCursor))
            ->assertOk();
        $secondGames = $secondPage->json('data.data');
        $this->assertNotEmpty($secondGames);
        $this->assertSame(
            [],
            array_intersect(
                array_column($firstGames, 'id'),
                array_column($secondGames, 'id')
            )
        );
    }

    public function test_orders_api_uses_cursor_pagination_and_only_returns_the_users_orders(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        foreach ([
            [$user, 'YJ-CURSOR-001'],
            [$user, 'YJ-CURSOR-002'],
            [$user, 'YJ-CURSOR-003'],
            [$otherUser, 'YJ-CURSOR-OTHER'],
        ] as [$owner, $orderNumber]) {
            Order::create([
                'user_id' => $owner->id,
                'order_number' => $orderNumber,
                'game_name' => 'Mobile Legends',
                'product_name' => '86 Diamonds',
                'price' => 20000,
                'payment_method' => 'Saldo YJ Store',
                'status' => 'success',
            ]);
        }

        $token = $user->createToken('test-token')->plainTextToken;
        $firstPage = $this->withToken($token)
            ->getJson('/api/orders?per_page=2')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => ['data', 'next_cursor', 'next_page_url', 'per_page'],
            ]);

        $firstOrders = $firstPage->json('data.data');
        $nextCursor = $firstPage->json('data.next_cursor');
        $this->assertCount(2, $firstOrders);
        $this->assertNotEmpty($nextCursor);

        $secondPage = $this->withToken($token)
            ->getJson('/api/orders?per_page=2&cursor='.urlencode($nextCursor))
            ->assertOk();
        $secondOrders = $secondPage->json('data.data');

        $this->assertCount(1, $secondOrders);
        $this->assertSame(
            [],
            array_intersect(
                array_column($firstOrders, 'id'),
                array_column($secondOrders, 'id')
            )
        );
        $this->assertSame(
            [$user->id],
            array_unique(array_column(array_merge($firstOrders, $secondOrders), 'user_id'))
        );
    }

    public function test_cursor_page_size_is_validated(): void
    {
        $this->getJson('/api/games?per_page=101')
            ->assertUnprocessable()
            ->assertJson([
                'status' => 'error',
                'message' => 'Validasi input gagal.',
            ])
            ->assertJsonValidationErrors('per_page');
    }
}
