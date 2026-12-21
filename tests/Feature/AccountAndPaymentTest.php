<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\BalanceAdjustment;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\TopUp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AccountAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_cookie_consent_options_are_available_across_storefront_and_admin_pages(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="cookie-consent"', false)
            ->assertSee('Tolak cookies')
            ->assertSee('Terima cookies')
            ->assertSee(route('privacy'), false);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('id="cookie-consent"', false)
            ->assertSee('Tolak cookies')
            ->assertSee('Terima cookies');
    }

    public function test_storefront_header_shows_login_or_the_signed_in_users_photo(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="storefront-header"', false)
            ->assertSee('class="storefront-main-nav"', false)
            ->assertSee('Masuk / Daftar');

        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/header-user.jpg', 'fake image content');
        $user = User::factory()->create([
            'username' => 'header_user',
            'profile_photo_path' => 'profile-photos/header-user.jpg',
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('header_user')
            ->assertSee(
                'src="'.Storage::disk('public')->url('profile-photos/header-user.jpg').'" alt=""',
                false
            );
    }

    public function test_storefront_theme_toggle_is_accessible_and_persists_a_theme_preference(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('aria-label="Aktifkan tema gelap"', false)
            ->assertSee("localStorage.setItem(key, nextTheme)", false)
            ->assertSee('yj-store-theme', false)
            ->assertSee('html[data-theme="dark"]', false);
    }

    public function test_auth_pages_use_one_optimized_background_without_admin_controls(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.appearance.show', 'login'))
            ->assertNotFound();

        foreach ([
            route('login') => 'LOGIN',
            route('register') => 'Buat akun baru',
            route('password.otp.show') => 'Lupa password?',
        ] as $url => $content) {
            $this->get($url)
                ->assertOk()
                ->assertSee('class="auth-page"', false)
                ->assertSee($content)
                ->assertDontSee('login_background_image')
                ->assertDontSee('login_hero_image');
        }

        $backgroundPath = public_path('asset/site-background.jpg');
        $this->assertFileExists($backgroundPath);
        $this->assertLessThan(200 * 1024, filesize($backgroundPath));
        $this->assertStringContainsString(
            'site-background.jpg',
            file_get_contents(public_path('asset/style.css'))
        );
    }

    public function test_registration_sets_a_hashed_six_digit_transaction_pin(): void
    {
        $this->post(route('register.store'), [
            'username' => 'NEW_PLAYER',
            'email' => 'new-player@example.com',
            'phone' => '08123456789',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'transaction_pin' => '123456',
            'transaction_pin_confirmation' => '123456',
        ])->assertRedirect('/');

        $user = User::where('email', 'new-player@example.com')->firstOrFail();
        $this->assertSame('new_player', $user->username);
        $this->assertTrue(Hash::check('123456', $user->transaction_pin_hash));
        $this->assertNotSame('123456', $user->transaction_pin_hash);
    }

    public function test_registration_rejects_a_username_already_used_with_different_case(): void
    {
        User::factory()->create(['username' => 'taken_name']);

        $this->from(route('register'))->post(route('register.store'), [
            'username' => 'TAKEN_NAME',
            'email' => 'new-player@example.com',
            'phone' => '08123456789',
            'password' => 'StrongPassword123!',
            'password_confirmation' => 'StrongPassword123!',
            'transaction_pin' => '123456',
            'transaction_pin_confirmation' => '123456',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('username');

        $this->assertDatabaseMissing('users', ['email' => 'new-player@example.com']);
    }

    public function test_profile_favorite_password_and_pin_settings_are_saved(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('akun'))
            ->assertOk()
            ->assertSee('--home-balance-card-color: #5f6569;', false)
            ->assertSee('Game Favorit')
            ->assertSee('PIN Transaksi')
            ->assertSee(route('points.vouchers'), false)
            ->assertSee('Tukar Poin')
            ->assertSee('class="menu-icon-icon"', false)
            ->assertSee('<circle cx="12" cy="8" r="3.5"', false)
            ->assertSee('<path d="M12 3 19 6v5', false)
            ->assertDontSee('name="transaction_pin"', false)
            ->assertDontSee('name="username"', false)
            ->assertDontSee('name="favorite_game"', false)
            ->assertDontSee('name="password_confirmation"', false);

        StoreSetting::create([
            'key' => 'home_balance_card_background_color',
            'value' => '#384651',
        ]);

        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('--home-balance-card-color: #384651;', false)
            ->assertSee('Informasi Profil')
            ->assertSee('name="username"', false);

        $this->get(route('profile.favorite'))
            ->assertOk()
            ->assertSee('Game Favorit')
            ->assertSee('name="favorite_game"', false);

        $this->get(route('profile.password.edit'))
            ->assertOk()
            ->assertSee('Ubah Password')
            ->assertSee('name="password_confirmation"', false);

        $this->get(route('profile.pin.edit'))
            ->assertOk()
            ->assertSee('PIN Transaksi')
            ->assertSee('name="transaction_pin"', false);

        $this->put(route('profile.update'), [
            'username' => 'PLAYER_ONE',
            'email' => $user->email,
            'phone' => '08123456789',
        ])->assertRedirect(route('profile.edit'));

        $this->put(route('profile.favorite.update'), [
            'favorite_game' => 'genshin-impact',
        ])->assertRedirect(route('profile.favorite'));

        $this->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('profile.password.edit'));

        $this->put(route('profile.pin'), [
            'current_password' => 'NewPassword123!',
            'transaction_pin' => '654321',
            'transaction_pin_confirmation' => '654321',
        ])->assertRedirect(route('profile.pin.edit'));

        $user->refresh();
        $this->assertSame('player_one', $user->username);
        $this->assertSame('genshin-impact', $user->favorite_game);
        $this->assertSame('08123456789', $user->phone);
        $this->assertTrue(Hash::check('654321', $user->transaction_pin_hash));
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
    }

    public function test_profile_rejects_another_users_username(): void
    {
        User::factory()->create(['username' => 'reserved_name']);
        $user = User::factory()->create(['username' => 'another_player']);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), [
                'username' => 'RESERVED_NAME',
                'email' => $user->email,
                'phone' => $user->phone,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('username');
    }

    public function test_floating_points_link_is_shown_to_customers_but_not_guests_or_admins(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('floating-points-link');

        $customer = User::factory()->create(['points' => 75]);
        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('points.vouchers'), false)
            ->assertSee('75 poin tersedia')
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('Tampilkan tautan tukar poin')
            ->assertSee('class="profile-button-initial"', false);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee('floating-points-link');
    }

    public function test_transaction_history_does_not_render_bottom_navigation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('transaksi'))
            ->assertOk()
            ->assertSee('class="history-actions"', false)
            ->assertSee('class="back">← Kembali ke Beranda</a>', false)
            ->assertDontSee('bottom-nav');
    }

    public function test_users_can_download_pdf_receipts_only_for_their_own_transactions(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'YJ-RECEIPT-001',
            'game_name' => 'Mobile Legends',
            'product_name' => '200 Diamonds',
            'product_detail' => 'User ID: 12345 | Zone ID: 6789',
            'price' => 40000,
            'payment_method' => 'Saldo YJ Store',
            'status' => 'success',
        ]);
        $topUp = TopUp::create([
            'user_id' => $user->id,
            'amount' => 100000,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-RECEIPT-TOPUP-001',
            'status' => 'success',
        ]);
        $adjustment = BalanceAdjustment::create([
            'user_id' => $user->id,
            'direction' => 'credit',
            'amount' => 50000,
            'reference' => 'YJ-RECEIPT-ADJUSTMENT-001',
        ]);

        foreach ([
            ['pesanan', $order->id],
            ['saldo', $topUp->id],
            ['penyesuaian', $adjustment->id],
        ] as [$type, $id]) {
            $response = $this->actingAs($user)
                ->get(route('transaksi.receipt', ['type' => $type, 'id' => $id]));

            $response->assertDownload("struk-{$type}-{$id}.pdf");
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }

        $otherOrder = Order::create([
            'user_id' => $otherUser->id,
            'order_number' => 'YJ-RECEIPT-002',
            'game_name' => 'Roblox',
            'product_name' => '100 Robux',
            'price' => 15000,
            'payment_method' => 'Saldo YJ Store',
            'status' => 'success',
        ]);
        $otherTopUp = TopUp::create([
            'user_id' => $otherUser->id,
            'amount' => 25000,
            'payment_method' => 'Midtrans',
            'status' => 'success',
        ]);
        $otherAdjustment = BalanceAdjustment::create([
            'user_id' => $otherUser->id,
            'direction' => 'debit',
            'amount' => 5000,
            'reference' => 'YJ-RECEIPT-ADJUSTMENT-002',
        ]);

        foreach ([
            ['pesanan', $otherOrder->id],
            ['saldo', $otherTopUp->id],
            ['penyesuaian', $otherAdjustment->id],
        ] as [$type, $id]) {
            $this->get(route('transaksi.receipt', ['type' => $type, 'id' => $id]))
                ->assertNotFound();
        }
    }

    public function test_user_can_upload_and_remove_a_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('name="profile_photo"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->put(route('profile.update'), [
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'profile_photo' => UploadedFile::fake()->createWithContent(
                'avatar.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lM8AAAAASUVORK5CYII=')
            ),
        ])->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $photoPath = $user->fresh()->profile_photo_path;
        $this->assertNotNull($photoPath);
        $this->assertStringStartsWith('profile-photos/', $photoPath);
        $this->assertSame(Storage::disk('public')->url($photoPath), $user->fresh()->profile_photo_url);
        Storage::disk('public')->assertExists($photoPath);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath), false)
            ->assertSee('alt="Foto profil ' . $user->username . '"', false);

        $this->get(route('akun'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath), false);

        $this->get(route('chat'))
            ->assertOk()
            ->assertSee('data-user-photo-url="'.Storage::disk('public')->url($photoPath).'"', false);

        $this->postJson(route('chat.messages.store'), [
            'message' => 'Tes foto profil di obrolan.',
        ])->assertCreated()
            ->assertJsonPath('message.photo_url', Storage::disk('public')->url($photoPath));

        $this->put(route('profile.update'), [
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'profile_photo' => UploadedFile::fake()->createWithContent(
                'avatar-replacement.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/lM8AAAAASUVORK5CYII=')
            ),
        ])->assertRedirect(route('profile.edit'));

        $replacementPhotoPath = $user->fresh()->profile_photo_path;
        $this->assertNotSame($photoPath, $replacementPhotoPath);
        Storage::disk('public')->assertExists($replacementPhotoPath);
        Storage::disk('public')->assertMissing($photoPath);

        $this->put(route('profile.update'), [
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'remove_profile_photo' => '1',
        ])->assertRedirect(route('profile.edit'));

        $this->assertNull($user->fresh()->profile_photo_path);
        Storage::disk('public')->assertMissing($replacementPhotoPath);
    }

    public function test_profile_photo_upload_rejects_non_image_files(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'username' => $user->username,
            'email' => $user->email,
            'profile_photo' => UploadedFile::fake()->create('avatar.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('profile_photo');

        $this->assertNull($user->fresh()->profile_photo_path);
    }

    public function test_payment_gateway_failure_is_explicit_when_credentials_are_missing(): void
    {
        config(['services.midtrans.server_key' => null]);
        $user = User::factory()->create();
        $product = Product::create([
            'game_name' => 'PUBG Mobile',
            'product_type' => 'topup',
            'product_name' => '60 UC',
            'price' => 15000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('games.topup', 'pubg-mobile'))
            ->post(route('checkout.store'), [
                'game_slug' => 'pubg-mobile',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '10000001',
                'payment_method' => 'Midtrans',
                'payment_channel' => 'ewallet',
            ])
            ->assertRedirect(route('games.topup', 'pubg-mobile'))
            ->assertSessionHasErrors('payment_method');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_wallet_topup_is_credited_once_after_a_verified_midtrans_callback(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            ], 201),
        ]);
        $user = User::factory()->create(['balance' => 1000]);

        $this->actingAs($user)
            ->post(route('saldo.store'), [
                'amount' => 50000,
                'payment_method' => 'Midtrans',
                'payment_channel' => 'qris',
            ])
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token');

        $topUp = TopUp::firstOrFail();
        $payload = [
            'order_id' => $topUp->payment_reference,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'sandbox-test-key'
        );

        $this->postJson(route('midtrans.notifications'), array_merge($payload, [
            'signature_key' => str_repeat('0', 128),
        ]))->assertForbidden();
        $this->assertSame(1000, (int) $user->fresh()->balance);

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

        $this->assertSame(51000, (int) $user->fresh()->balance);
        $this->assertSame('success', $topUp->fresh()->status);
        $this->assertSame('qris', $topUp->fresh()->payment_channel);
        Http::assertSent(fn ($request) => $request['enabled_payments'] === ['qris']);
    }

    public function test_wallet_topup_has_a_checkout_review_before_creating_payment(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('saldo.checkout'), ['amount' => 50000])
            ->assertOk()
            ->assertViewIs('checkout')
            ->assertSee('Konfirmasi Isi Saldo')
            ->assertSee('Rp50.000');

        $this->assertDatabaseCount('top_ups', 0);
    }

    public function test_wallet_checkout_failure_returns_to_a_valid_topup_page(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'message' => 'Gateway unavailable',
            ], 500),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('saldo.checkout'), ['amount' => 50000])
            ->assertOk()
            ->assertViewIs('checkout');

        $this->from(route('saldo.checkout'))
            ->post(route('saldo.store'), [
                'amount' => 50000,
                'payment_method' => 'Midtrans',
                'payment_channel' => 'qris',
            ])
            ->assertRedirect(route('saldo.checkout.form'));

        $this->get(route('saldo.checkout.form'))
            ->assertOk()
            ->assertViewIs('saldo')
            ->assertSee('Pembayaran isi saldo gagal dibuat.');

        $this->assertDatabaseHas('top_ups', [
            'user_id' => $user->id,
            'status' => 'failed',
        ]);
    }

    public function test_ewallet_topup_requires_payment_and_admin_fulfillment(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            ], 201),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('ewallet'))
            ->assertOk()
            ->assertSee('Top Up E-Wallet')
            ->assertDontSee('ye-number', false)
            ->assertSee('Lanjut ke Checkout');

        $this->post(route('ewallet.checkout.preview'), [
            'wallet_name' => 'DANA',
            'phone' => '08123456789',
            'amount' => 20000,
        ])
            ->assertOk()
            ->assertViewIs('checkout')
            ->assertSee('Konfirmasi Top Up E-Wallet')
            ->assertSee('Rp21.000');

        $this->post(route('ewallet.checkout.store'), [
            'wallet_name' => 'DANA',
            'phone' => '08123456789',
            'amount' => 20000,
            'payment_method' => 'Midtrans',
            'payment_channel' => 'qris',
        ])->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token');

        $order = Order::firstOrFail();
        $this->assertSame(21000, (int) $order->price);
        $this->assertSame('pending', $order->fulfillment_status);
        $this->assertStringContainsString('Nomor HP: 08123456789', $order->product_detail);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->post(route('admin.orders.fulfill-ewallet', $order))
            ->assertSessionHasErrors('fulfillment');

        $payload = [
            'order_id' => $order->payment_reference,
            'status_code' => '200',
            'gross_amount' => '21000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'sandbox-test-key'
        );
        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertSame('success', $order->fresh()->status);
        $this->assertSame('pending', $order->fresh()->fulfillment_status);
        $this->assertSame(0, (int) $user->fresh()->points);

        $this->actingAs($admin)
            ->post(route('admin.orders.fulfill-ewallet', $order))
            ->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame('completed', $order->fresh()->fulfillment_status);
        $this->assertNotNull($order->fresh()->fulfilled_at);
    }

    public function test_game_catalog_contains_game_specific_topup_pages_and_limited_roblox_items(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'game_name' => 'Roblox',
            'product_type' => 'limited',
            'product_name' => 'Limited Hat',
            'product_detail' => 'Limited Roblox item',
            'price' => 50000,
            'is_active' => true,
        ]);

        $this->get(route('game'))
            ->assertOk()
            ->assertSee('id="storefront-game-search"', false)
            ->assertSee('class="storefront-search-toggle"', false)
            ->assertDontSee('class="game-search-area"', false)
            ->assertSee('Mobile Legends')
            ->assertSee('Free Fire')
            ->assertSee('PUBG Mobile')
            ->assertSee('Genshin Impact');

        $this->get(route('game', ['q' => 'Mobile']))
            ->assertOk()
            ->assertSee('name="q"', false)
            ->assertSee('value="Mobile"', false);

        $this->actingAs($user);
        foreach ([
            'mobile-legends' => 'Zone ID',
            'free-fire' => 'Player ID',
            'roblox' => 'Username Roblox',
            'pubg-mobile' => 'Character ID',
            'genshin-impact' => 'Server',
        ] as $slug => $fieldLabel) {
            $this->get(route('games.topup', $slug))
                ->assertOk()
                ->assertSee($fieldLabel);
        }

        $this->get(route('limited'))
            ->assertOk()
            ->assertSee('Item Limited Roblox')
            ->assertSee($product->product_name)
            ->assertDontSee('Limited Item Game');
    }

    public function test_privacy_policy_page_is_available(): void
    {
        $this->get(route('privacy'))->assertOk()->assertSee('Kebijakan Privasi YJ Store');
    }
}
