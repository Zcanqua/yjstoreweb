<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserVoucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_redeem_points_for_a_voucher(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['points' => 100])->save();

        $this->actingAs($user)
            ->get(route('points.vouchers'))
            ->assertOk()
            ->assertSee('Voucher Hemat')
            ->assertSee('Voucher Eksklusif')
            ->assertSee(route('home'), false)
            ->assertSee(route('transaksi'), false)
            ->assertSee(route('chat'), false)
            ->assertSee(route('akun'), false)
            ->assertSee('<small>Akun</small>', false)
            ->assertSee('class="nav-item active" aria-current="page"', false)
            ->assertSee('bottom-nav', false);

        $this->post(route('points.vouchers.redeem'), ['voucher' => 1])
            ->assertRedirect(route('points.vouchers'))
            ->assertSessionHas('success');

        $this->assertSame(0, (int) $user->fresh()->points);
        $this->assertDatabaseHas('user_vouchers', [
            'user_id' => $user->id,
            'name' => 'Voucher Silver',
            'points_cost' => 100,
            'discount_amount' => 5000,
            'minimum_purchase' => 50000,
            'redeemed_at' => null,
            'order_id' => null,
        ]);
    }

    public function test_user_cannot_redeem_a_voucher_without_enough_points(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['points' => 49])->save();

        $this->actingAs($user)
            ->post(route('points.vouchers.redeem'), ['voucher' => 0])
            ->assertSessionHasErrors('voucher');

        $this->assertSame(49, (int) $user->fresh()->points);
        $this->assertDatabaseCount('user_vouchers', 0);
    }

    public function test_checkout_applies_owned_voucher_and_awards_points_from_subtotal(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 30000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();
        $voucher = UserVoucher::create([
            'user_id' => $user->id,
            'code' => 'YJ-HEMAT12345',
            'name' => 'Voucher Hemat',
            'points_cost' => 50,
            'discount_amount' => 2000,
            'minimum_purchase' => 20000,
        ]);
        $product = Product::create([
            'game_name' => 'Free Fire',
            'product_type' => 'topup',
            'product_name' => 'Paket Diskon',
            'price' => 20000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('checkout.preview'), [
                'game_slug' => 'free-fire',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'payment_method' => 'Saldo YJ Store',
            ])
            ->assertOk()
            ->assertSee('Voucher Hemat')
            ->assertSee('YJ-HEMAT12345')
            ->assertSee('Potongan voucher');

        $this->post(route('checkout.store'), [
            'game_slug' => 'free-fire',
            'product_type' => 'topup',
            'product_id' => $product->id,
            'player_id' => '123456',
            'payment_method' => 'Saldo YJ Store',
            'transaction_pin' => '123456',
            'voucher_code' => $voucher->code,
        ])->assertRedirect(route('pesanan.show', 1))
            ->assertSessionHas('order_points_earned', 50);

        $order = Order::firstOrFail();
        $this->assertSame(20000, (int) $order->subtotal);
        $this->assertSame(2000, (int) $order->discount_amount);
        $this->assertSame(18000, (int) $order->price);
        $this->assertSame($voucher->code, $order->voucher_code);
        $this->assertSame(12000, (int) $user->fresh()->balance);
        $this->assertSame(50, (int) $user->fresh()->points);
        $this->assertNotNull($voucher->fresh()->redeemed_at);
        $this->assertSame($order->id, $voucher->fresh()->order_id);
    }

    public function test_checkout_rejects_another_users_or_ineligible_voucher(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 50000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();
        $owner = User::factory()->create();
        $voucher = UserVoucher::create([
            'user_id' => $owner->id,
            'code' => 'YJ-PRIVATE123',
            'name' => 'Voucher Silver',
            'points_cost' => 100,
            'discount_amount' => 5000,
            'minimum_purchase' => 50000,
        ]);
        $product = Product::create([
            'game_name' => 'Free Fire',
            'product_type' => 'topup',
            'product_name' => 'Paket Pribadi',
            'price' => 20000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('games.topup', 'free-fire'))
            ->post(route('checkout.store'), [
                'game_slug' => 'free-fire',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'payment_method' => 'Saldo YJ Store',
                'transaction_pin' => '123456',
                'voucher_code' => $voucher->code,
            ])
            ->assertRedirect(route('games.topup', 'free-fire'))
            ->assertSessionHasErrors('voucher_code');

        $this->assertDatabaseCount('orders', 0);
        $this->assertNull($voucher->fresh()->order_id);
    }

    public function test_mobile_legends_checkout_uses_the_selected_catalog_product(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 40000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();

        $product = Product::create([
            'game_name' => 'Mobile Legends',
            'product_type' => 'topup',
            'product_name' => '86 Diamonds',
            'product_detail' => null,
            'price' => 20000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('games.topup', 'mobile-legends'))
            ->assertOk()
            ->assertSee('User ID')
            ->assertDontSee('name="transaction_pin"', false)
            ->assertViewHas('products', fn ($products) => $products->contains('id', $product->id));

        $this->actingAs($user)
            ->post(route('checkout.preview'), [
                'game_slug' => 'mobile-legends',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'secondary_id' => '1234',
                'payment_method' => 'Saldo YJ Store',
            ])
            ->assertOk()
            ->assertViewIs('checkout')
            ->assertSee('Konfirmasi Pesanan')
            ->assertSee('Mobile Legends')
            ->assertSee('name="transaction_pin"', false);

        $this->get(route('checkout.preview.show'))
            ->assertOk()
            ->assertViewIs('checkout')
            ->assertSee('Mobile Legends')
            ->assertSee('123456');

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'game_slug' => 'mobile-legends',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'secondary_id' => '1234',
                'payment_method' => 'Saldo YJ Store',
                'transaction_pin' => '123456',
            ])
            ->assertRedirect(route('pesanan.show', 1))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('order_points_earned', 50);

        $this->get(route('pesanan.show', 1))
            ->assertOk()
            ->assertSee('Pesanan berhasil!')
            ->assertSee('+50')
            ->assertSee('points-confetti');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'product_name' => '86 Diamonds',
            'price' => 20000,
            'payment_method' => 'Saldo YJ Store',
            'status' => 'success',
        ]);
        $this->assertSame(20000, (int) $user->fresh()->balance);
        $this->assertSame(50, (int) $user->fresh()->points);
    }

    public function test_successful_purchases_award_points_at_the_exact_price_thresholds(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 1000000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();

        $purchases = [
            [10000, 0],
            [10001, 50],
            [50000, 50],
            [50001, 100],
            [100000, 100],
            [100001, 200],
        ];
        $expectedTotal = 0;

        foreach ($purchases as $index => [$price, $reward]) {
            $product = Product::create([
                'game_name' => 'Free Fire',
                'product_type' => 'topup',
                'product_name' => 'Paket Tes '.$index,
                'price' => $price,
                'is_active' => true,
            ]);

            $this->actingAs($user)
                ->post(route('checkout.store'), [
                    'game_slug' => 'free-fire',
                    'product_type' => 'topup',
                    'product_id' => $product->id,
                    'player_id' => '123456',
                    'payment_method' => 'Saldo YJ Store',
                    'transaction_pin' => '123456',
                ])
                ->assertSessionHasNoErrors();

            $expectedTotal += $reward;
            $this->assertSame($expectedTotal, (int) $user->fresh()->points);
        }
    }

    public function test_invalid_checkout_can_return_to_preview_without_flashing_transaction_pin(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 40000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();
        $product = Product::create([
            'game_name' => 'Free Fire',
            'product_type' => 'topup',
            'product_name' => '70 Diamonds',
            'price' => 10000,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('checkout.preview'), [
            'game_slug' => 'free-fire',
            'product_type' => 'topup',
            'product_id' => $product->id,
            'player_id' => '123456',
            'payment_method' => 'Saldo YJ Store',
        ])->assertOk();

        $this->from(route('checkout.preview.show'))->post(route('checkout.store'), [
            'game_slug' => 'free-fire',
            'product_type' => 'topup',
            'product_id' => $product->id,
            'player_id' => '123456',
            'payment_method' => 'Saldo YJ Store',
            'transaction_pin' => '000000',
        ])->assertRedirect(route('checkout.preview.show'))
            ->assertSessionHasErrors('transaction_pin');

        $this->assertArrayNotHasKey('transaction_pin', session()->get('_old_input', []));

        $this->get(route('checkout.preview.show'))
            ->assertOk()
            ->assertViewIs('checkout')
            ->assertSee('PIN transaksi salah.');
    }

    public function test_wrong_transaction_pin_does_not_create_order_or_debit_balance(): void
    {
        $user = User::factory()->create();
        $user->forceFill([
            'balance' => 40000,
            'transaction_pin_hash' => Hash::make('123456'),
        ])->save();
        $product = Product::create([
            'game_name' => 'Free Fire',
            'product_type' => 'topup',
            'product_name' => '70 Diamonds',
            'price' => 10000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->from(route('games.topup', 'free-fire'))
            ->post(route('checkout.store'), [
                'game_slug' => 'free-fire',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'payment_method' => 'Saldo YJ Store',
                'transaction_pin' => '000000',
            ])
            ->assertRedirect(route('games.topup', 'free-fire'))
            ->assertSessionHasErrors('transaction_pin');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(40000, (int) $user->fresh()->balance);
    }

    public function test_midtrans_checkout_creates_pending_order_and_redirects_to_gateway(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'sandbox-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            ], 201),
        ]);

        $user = User::factory()->create();
        $product = Product::create([
            'game_name' => 'Genshin Impact',
            'product_type' => 'topup',
            'product_name' => 'Blessing of the Welkin Moon',
            'price' => 79000,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'game_slug' => 'genshin-impact',
            'product_type' => 'topup',
            'product_id' => $product->id,
            'player_id' => '123456789',
            'secondary_id' => 'Asia',
            'payment_method' => 'Midtrans',
            'payment_channel' => 'ewallet',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token');
        $this->assertSame('pending', $order->status);
        $this->assertSame('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token', $order->payment_url);
        $this->assertSame($order->order_number, $order->payment_reference);
        Http::assertSent(fn ($request) => $request['transaction_details']['order_id'] === $order->order_number);
        Http::assertSent(fn ($request) => $request['enabled_payments'] === ['gopay', 'shopeepay']);
        Http::assertSent(fn ($request) => $request['callbacks']['finish']
            === route('pesanan.show', ['order' => $order->id, 'payment_return' => 1]));
    }

    public function test_mobile_legends_checkout_review_offers_online_payment_channels(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $product = Product::create([
            'game_name' => 'Mobile Legends',
            'product_type' => 'topup',
            'product_name' => '86 Diamonds',
            'price' => 20000,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('checkout.preview'), [
                'game_slug' => 'mobile-legends',
                'product_type' => 'topup',
                'product_id' => $product->id,
                'player_id' => '123456',
                'secondary_id' => '1234',
                'payment_method' => 'Midtrans',
            ])
            ->assertOk()
            ->assertSee('E-Wallet')
            ->assertSee('QRIS')
            ->assertSee('M-Banking / Transfer Bank');
    }

    public function test_midtrans_checkout_accepts_qris_and_mobile_banking_channels(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token',
            ], 201),
        ]);
        $user = User::factory()->create();
        $product = Product::create([
            'game_name' => 'Mobile Legends',
            'product_type' => 'topup',
            'product_name' => '86 Diamonds',
            'price' => 20000,
            'is_active' => true,
        ]);

        foreach (['qris' => ['qris'], 'mbanking' => ['bank_transfer']] as $channel => $enabledPayments) {
            $this->actingAs($user)
                ->post(route('checkout.store'), [
                    'game_slug' => 'mobile-legends',
                    'product_type' => 'topup',
                    'product_id' => $product->id,
                    'player_id' => '123456',
                    'secondary_id' => '1234',
                    'payment_method' => 'Midtrans',
                    'payment_channel' => $channel,
                ])
                ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/sandbox-token');

            Http::assertSent(fn ($request) => $request['enabled_payments'] === $enabledPayments);
        }
    }

    public function test_midtrans_webhook_validates_signature_and_updates_order(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'YJ-TESTORDER01',
            'game_name' => 'Roblox',
            'product_name' => '100 Robux',
            'product_detail' => 'Username Roblox: player',
            'price' => 12990,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-TESTORDER01',
            'status' => 'pending',
        ]);
        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '12990.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'sandbox-test-key'
        );

        $this->postJson(route('midtrans.notifications'), $payload)
            ->assertOk()
            ->assertJsonPath('message', 'Notification processed.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'success',
        ]);
        $this->assertSame(50, (int) $user->fresh()->points);

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertSame(50, (int) $user->fresh()->points);
    }

    public function test_midtrans_voucher_is_redeemed_only_after_success_and_released_after_failure(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $voucher = UserVoucher::create([
            'user_id' => $user->id,
            'code' => 'YJ-MIDTRANS01',
            'name' => 'Voucher Hemat',
            'points_cost' => 50,
            'discount_amount' => 2000,
            'minimum_purchase' => 20000,
        ]);
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'YJ-VOUCHER001',
            'game_name' => 'Free Fire',
            'product_name' => 'Paket Diskon',
            'price' => 18000,
            'subtotal' => 20000,
            'discount_amount' => 2000,
            'voucher_code' => $voucher->code,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-VOUCHER001',
            'status' => 'pending',
        ]);
        $voucher->update(['order_id' => $order->id]);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '201',
            'gross_amount' => '18000.00',
            'transaction_status' => 'deny',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'sandbox-test-key'
        );

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertNull($voucher->fresh()->order_id);
        $this->assertNull($voucher->fresh()->redeemed_at);

        $payload['transaction_status'] = 'settlement';
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'sandbox-test-key'
        );
        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

        $this->assertSame('failed', $order->fresh()->status);
        $this->assertNull($voucher->fresh()->order_id);
        $this->assertNull($voucher->fresh()->redeemed_at);
        $this->assertSame(0, (int) $user->fresh()->points);
    }

    public function test_midtrans_settlement_consumes_voucher_and_awards_points_from_subtotal(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $user = User::factory()->create();
        $voucher = UserVoucher::create([
            'user_id' => $user->id,
            'code' => 'YJ-SETTLEMENT01',
            'name' => 'Voucher Hemat',
            'points_cost' => 50,
            'discount_amount' => 2000,
            'minimum_purchase' => 20000,
        ]);
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'YJ-SETTLEMENT1',
            'game_name' => 'Free Fire',
            'product_name' => 'Paket Diskon',
            'price' => 18000,
            'subtotal' => 20000,
            'discount_amount' => 2000,
            'voucher_code' => $voucher->code,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-SETTLEMENT1',
            'status' => 'pending',
        ]);
        $voucher->update(['order_id' => $order->id]);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '18000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'sandbox-test-key'
        );

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();

        $this->assertSame('success', $order->fresh()->status);
        $this->assertSame($order->id, $voucher->fresh()->order_id);
        $this->assertNotNull($voucher->fresh()->redeemed_at);
        $this->assertSame(50, (int) $user->fresh()->points);
    }
}
