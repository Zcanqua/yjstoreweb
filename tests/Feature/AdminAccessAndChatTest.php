<?php

namespace Tests\Feature;

use App\Models\ChatConversation;
use App\Models\ForumMessage;
use App\Models\Game;
use App\Models\HomeSlide;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\TopUp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessAndChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_inspect_and_unlock_login_attempts_with_device_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['email' => 'locked-browser@example.com']);
        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0';

        foreach (range(1, 3) as $attempt) {
            $this->withHeader('User-Agent', $userAgent)
                ->post(route('login.store'), [
                    'email' => $user->email,
                    'password' => 'IncorrectPassword123!',
                ]);
        }

        $this->assertDatabaseHas('login_lockouts', [
            'email' => $user->email,
            'failed_attempts' => 3,
            'ip_address' => '127.0.0.1',
            'user_agent' => $userAgent,
        ]);

        $lockoutId = \DB::table('login_lockouts')->where('email', $user->email)->value('id');
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Penguncian Login Aktif')
            ->assertSee($user->email)
            ->assertSee('Desktop')
            ->assertSee('Microsoft Edge')
            ->assertSee('127.0.0.1')
            ->assertSee($userAgent);

        $this->post(route('admin.login-lockouts.unlock', $lockoutId))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('login_lockouts', ['id' => $lockoutId]);
        $this->assertFalse(Cache::has('login-lockout:' . hash('sha256', $user->email)));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));
    }

    public function test_admin_dashboard_discovers_existing_cached_login_lockout(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['email' => 'legacy-lock@example.com']);
        $lockKey = 'login-lockout:' . hash('sha256', $user->email);
        Cache::put($lockKey, now()->addHours(6)->timestamp, now()->addHours(6));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertSee('Tidak diketahui');

        $this->assertDatabaseHas('login_lockouts', [
            'email' => $user->email,
            'failed_attempts' => 3,
        ]);
    }

    public function test_admin_can_view_wallet_topups_and_poll_for_live_status_updates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create([
            'username' => 'topup_customer',
            'email' => 'topup-customer@example.com',
        ]);
        $topUp = TopUp::create([
            'user_id' => $customer->id,
            'amount' => 50000,
            'payment_method' => 'Midtrans',
            'payment_channel' => 'qris',
            'payment_reference' => 'YJ-SALDO-ADMIN-001',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.top-ups.index'))
            ->assertOk()
            ->assertSee('Top-up Saldo')
            ->assertSee('topup_customer')
            ->assertSee('YJ-SALDO-ADMIN-001')
            ->assertSee('Rp50.000')
            ->assertSee('Status diperbarui otomatis');

        $this->getJson(route('admin.top-ups.updates'))
            ->assertOk()
            ->assertJsonPath('top_ups.0.id', $topUp->id)
            ->assertJsonPath('top_ups.0.status', 'pending')
            ->assertJsonPath('top_ups.0.payment_channel', 'qris');

        $topUp->update([
            'status' => 'success',
            'paid_at' => now(),
        ]);

        $this->getJson(route('admin.top-ups.updates'))
            ->assertOk()
            ->assertJsonPath('top_ups.0.status', 'success')
            ->assertJsonPath('top_ups.0.paid_at', now()->format('d/m/Y H:i'));

        $this->actingAs(User::factory()->create())
            ->get(route('admin.top-ups.index'))
            ->assertForbidden();
    }

    public function test_admin_approval_credits_a_pending_midtrans_topup_once_and_is_audited(): void
    {
        config(['services.midtrans.server_key' => 'sandbox-test-key']);
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['balance' => 1000]);
        $topUp = TopUp::create([
            'user_id' => $customer->id,
            'amount' => 50000,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-SALDO-APPROVAL-001',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.top-ups.approve', $topUp))
            ->assertRedirect(route('admin.top-ups.index'))
            ->assertSessionHas('success');

        $this->assertSame(51000, (int) $customer->fresh()->balance);
        $this->assertDatabaseHas('top_ups', [
            'id' => $topUp->id,
            'status' => 'success',
            'credited_by_user_id' => $admin->id,
        ]);
        $this->assertNotNull($topUp->fresh()->paid_at);

        $this->from(route('admin.top-ups.index'))
            ->post(route('admin.top-ups.approve', $topUp))
            ->assertRedirect(route('admin.top-ups.index'))
            ->assertSessionHasErrors('approval');
        $this->assertSame(51000, (int) $customer->fresh()->balance);

        $payload = [
            'order_id' => $topUp->payment_reference,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'sandbox-test-key'
        );

        $this->postJson(route('midtrans.notifications'), $payload)->assertOk();
        $this->assertSame(51000, (int) $customer->fresh()->balance);
    }

    public function test_users_share_public_forum_messages_inside_game_categories(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/player-one.jpg', 'fake image content');
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $firstUser = User::factory()->create([
            'username' => 'pemain_pertama',
            'profile_photo_path' => 'profile-photos/player-one.jpg',
        ]);
        $secondUser = User::factory()->create(['username' => 'pemain_kedua']);

        $this->actingAs($firstUser)
            ->get(route('forum'))
            ->assertOk()
            ->assertSee('Forum Game')
            ->assertSee('Mobile Legends')
            ->assertSee('Semua Game')
            ->assertSee(route('forum', ['game' => 'global']), false)
            ->assertSee(route('forum', ['game' => $game->slug]), false)
            ->assertSee('<span class="forum-category-arrow" aria-hidden="true">→</span>', false)
            ->assertSee('Pilih game favoritmu untuk melihat obrolan dan masuk ke room komunitas.')
            ->assertSee('--forum-category-background: rgba(17, 19, 26, .92)', false)
            ->assertSee('class="forum-category-card theme-dark"', false)
            ->assertDontSee('id="forum-messages"', false)
            ->assertSee('class="nav-item active"', false);

        $this->get(route('forum', ['game' => $game->slug]))
            ->assertOk()
            ->assertSee('class="forum-chat"', false)
            ->assertSee('class="forum-back"', false);

        $sentMessage = $this->postJson(route('forum.messages.store'), [
            'game' => $game->slug,
            'message' => 'Ada tips build untuk pemula?',
        ])
            ->assertCreated()
            ->assertJsonPath('message.sender_name', $firstUser->username)
            ->assertJsonPath('message.photo_url', Storage::disk('public')->url('profile-photos/player-one.jpg'))
            ->assertJsonPath('message.body', 'Ada tips build untuk pemula?');

        $forumMessage = ForumMessage::firstOrFail();
        $this->assertSame($game->id, $forumMessage->game_id);
        $this->assertSame($firstUser->id, $forumMessage->user_id);

        $this->actingAs($secondUser)
            ->getJson(route('forum.messages', [
                'game' => $game->slug,
                'after' => 0,
            ]))
            ->assertOk()
            ->assertJsonPath('messages.0.id', $sentMessage->json('message.id'))
            ->assertJsonPath('messages.0.sender_name', $firstUser->username)
            ->assertJsonPath('messages.0.body', 'Ada tips build untuk pemula?');

        $this->get(route('forum', ['game' => $game->slug]))
            ->assertOk()
            ->assertSee('src="'.Storage::disk('public')->url('profile-photos/player-one.jpg').'"', false);

        $globalMessage = $this->actingAs($firstUser)
            ->postJson(route('forum.messages.store'), [
                'game' => 'global',
                'message' => 'Diskusi umum semua game dimulai di sini.',
            ])
            ->assertCreated()
            ->assertJsonPath('message.photo_url', Storage::disk('public')->url('profile-photos/player-one.jpg'));

        $this->assertDatabaseHas('forum_messages', [
            'id' => $globalMessage->json('message.id'),
            'game_id' => null,
            'body' => 'Diskusi umum semua game dimulai di sini.',
        ]);

        $this->actingAs($secondUser)
            ->getJson(route('forum.messages', ['game' => 'global', 'after' => 0]))
            ->assertOk()
            ->assertJsonPath('messages.0.sender_name', $firstUser->username)
            ->assertJsonPath('messages.0.photo_url', Storage::disk('public')->url('profile-photos/player-one.jpg'));
    }

    public function test_forum_is_restricted_to_signed_in_users_and_active_game_categories(): void
    {
        $game = Game::where('slug', 'free-fire')->firstOrFail();
        Game::where('slug', 'roblox')->update(['is_active' => false]);

        $this->get(route('forum'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('forum', ['game' => 'roblox']))
            ->assertNotFound();

        $this->get(route('forum', ['game' => 'unknown-game']))->assertNotFound();

        $this->postJson(route('forum.messages.store'), [
            'game' => $game->slug,
            'message' => str_repeat('x', 1001),
        ])->assertUnprocessable();
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        Storage::fake('public');
        $adminPhotoPath = 'profile-photos/admin.jpg';
        Storage::disk('public')->put($adminPhotoPath, 'fake image content');
        $admin = User::factory()->create([
            'role' => 'admin',
            'profile_photo_path' => $adminPhotoPath,
        ]);

        $this->withSession(['url.intended' => route('home')])
            ->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'password',
            ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('<body class="admin-page">', false)
            ->assertSee('Katalog', false)
            ->assertSee('Tampilan', false)
            ->assertSee('Pengguna & Dukungan', false)
            ->assertSee(route('admin.products.index'), false)
            ->assertSee(route('admin.category-icons.index'), false)
            ->assertSee(route('admin.roles.index'), false)
            ->assertSee(route('admin.appearance.show', 'brand'), false)
            ->assertSee(route('admin.appearance.show', 'forum'), false)
            ->assertSee(route('admin.appearance.show', 'ewallet'), false)
            ->assertDontSee(route('admin.appearance.show', 'transactions'), false)
            ->assertDontSee(route('admin.appearance.show', 'login'), false)
            ->assertSee('src="'.Storage::disk('public')->url($adminPhotoPath).'" alt=""', false)
            ->assertDontSee('Tampilan Halaman Login');
    }

    public function test_admin_can_change_and_remove_the_global_site_logo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $imageContent = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'
        );

        $this->actingAs($admin)
            ->get(route('admin.appearance.show', 'brand'))
            ->assertOk()
            ->assertSee('Logo Website')
            ->assertSee('Logo utama website');

        $this->post(route('admin.appearance.update', 'brand'), [
            'logo' => UploadedFile::fake()->createWithContent('site-logo.png', $imageContent),
        ])->assertRedirect(route('admin.appearance.show', 'brand'));

        $logoPath = StoreSetting::where('key', 'site_logo')->value('value');
        $this->assertNotNull($logoPath);
        Storage::disk('public')->assertExists($logoPath);

        $logoUrl = Storage::disk('public')->url($logoPath);
        $this->get(route('home'))->assertOk()->assertSee($logoUrl, false);
        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee($logoUrl, false)
            ->assertSee('account-mobile-brand', false)
            ->assertSee('Data diri')
            ->assertSee('Nama lengkap')
            ->assertSee('Email')
            ->assertSee('Nomor telepon')
            ->assertSee('Simpan Perubahan');
        $this->get(route('login'))->assertOk()->assertDontSee($logoUrl, false);
        $this->get(route('register'))->assertOk()->assertSee($logoUrl, false);

        $this->post(route('admin.appearance.update', 'brand'), [
            'remove_logo' => '1',
        ])->assertRedirect(route('admin.appearance.show', 'brand'));

        $this->assertDatabaseMissing('store_settings', ['key' => 'site_logo']);
        Storage::disk('public')->assertMissing($logoPath);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<span class="storefront-brand-mark" aria-hidden="true">', false)
            ->assertSee('YJ', false);
        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('<span class="account-mobile-brand-mark" aria-hidden="true">', false)
            ->assertSee('YJ', false);
    }

    public function test_admin_can_customize_card_appearance_without_page_backgrounds(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $imageContent = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'
        );

        $this->actingAs($admin);
        $this->get(route('admin.appearance.show', 'forum'))
            ->assertOk()
            ->assertSee('Warna header forum')
            ->assertSee('Warna latar card kategori')
            ->assertDontSee('Gambar latar halaman');
        $this->get(route('admin.appearance.show', 'home'))
            ->assertOk()
            ->assertSee('Warna latar kartu saldo')
            ->assertDontSee('Gambar latar belakang')
            ->assertDontSee('Gambar latar kartu saldo')
            ->assertSee('#5f6569');
        foreach (['game', 'chat', 'transactions', 'account', 'login'] as $page) {
            $this->get(route('admin.appearance.show', $page))->assertNotFound();
        }

        $this->post(route('admin.appearance.update', 'home'), [
            'balance_card_color' => '#384651',
        ])->assertRedirect(route('admin.appearance.show', 'home'));

        $this->assertDatabaseMissing('store_settings', ['key' => 'home_background_image']);
        $this->assertDatabaseMissing('store_settings', ['key' => 'home_balance_card_background_image']);
        $this->assertDatabaseHas('store_settings', [
            'key' => 'home_balance_card_background_color',
            'value' => '#384651',
        ]);

        $this->post(route('admin.appearance.update', 'forum'), [
            'header_color' => '#112233',
            'card_color' => '#ddeeff',
            'icon_color' => '#aabbcc',
        ])->assertRedirect(route('admin.appearance.show', 'forum'));

        $this->assertDatabaseMissing('store_settings', ['key' => 'forum_background_image']);
        $this->assertDatabaseMissing('store_settings', ['key' => 'forum_category_card_image']);
        $this->assertDatabaseHas('store_settings', ['key' => 'forum_header_color', 'value' => '#112233']);
        $this->assertDatabaseHas('store_settings', ['key' => 'forum_category_background_color', 'value' => '#ddeeff']);
        $this->assertDatabaseHas('store_settings', ['key' => 'forum_category_icon_background_color', 'value' => '#aabbcc']);

        $this->get(route('transaksi'))
            ->assertOk()
            ->assertDontSee('transactions_background_image')
            ->assertSee('aria-label="Navigasi utama"', false)
            ->assertSee('small>Transaksi</small>', false);

        $this->get(route('admin.appearance.show', 'ewallet'))
            ->assertOk()
            ->assertSee('Logo DANA')
            ->assertSee('Logo GoPay')
            ->assertSee('Logo OVO')
            ->assertSee('Logo ShopeePay');
        $this->post(route('admin.appearance.update', 'ewallet'), [
            'dana_logo' => UploadedFile::fake()->createWithContent('dana-logo.png', $imageContent),
            'gopay_logo' => UploadedFile::fake()->createWithContent('gopay-logo.png', $imageContent),
            'ovo_logo' => UploadedFile::fake()->createWithContent('ovo-logo.png', $imageContent),
            'shopeepay_logo' => UploadedFile::fake()->createWithContent('shopeepay-logo.png', $imageContent),
        ])->assertRedirect(route('admin.appearance.show', 'ewallet'));

        $ewalletSettings = StoreSetting::whereIn('key', [
            'ewallet_dana_logo',
            'ewallet_gopay_logo',
            'ewallet_ovo_logo',
            'ewallet_shopeepay_logo',
        ])->pluck('value', 'key');
        $this->assertCount(4, $ewalletSettings);
        Storage::disk('public')->assertExists($ewalletSettings->values()->all());
        $this->assertDatabaseMissing('store_settings', ['key' => 'ewallet_background_image']);

        $ewalletPage = $this->get(route('ewallet'))->assertOk();
        $ewalletPage
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_dana_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_gopay_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_ovo_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_shopeepay_logo')), false)
            ->assertSee('aria-label="Navigasi utama"', false);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_dana_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_gopay_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_ovo_logo')), false)
            ->assertSee(Storage::disk('public')->url($ewalletSettings->get('ewallet_shopeepay_logo')), false)
            ->assertSee('GAME POPULER')
            ->assertSee('Top Up Game')
            ->assertSee('class="game-grid home-ewallet-grid"', false)
            ->assertSee('DANA')
            ->assertSee('GoPay')
            ->assertSee('OVO')
            ->assertSee('ShopeePay')
            ->assertSee('--home-balance-card-color: #384651', false);
        $this->get(route('forum'))
            ->assertOk()
            ->assertSee('--forum-header-background: #112233', false)
            ->assertSee('--forum-category-background: #ddeeff', false);
    }

    public function test_user_can_request_admin_and_exchange_persisted_chat_messages(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $chatPage = $this->actingAs($user)
            ->get(route('chat'))
            ->assertOk()
            ->assertSee('Live Chat');
        $chatPage
            ->assertSee('data-messages-url="/obrolan/messages"', false)
            ->assertSee('data-send-url="/obrolan/messages"', false)
            ->assertSee('asset/style.css?v=', false)
            ->assertSee('class="yc-chat-panel"', false)
            ->assertSee('aria-label="Navigasi utama"', false)
            ->assertSee('small>CS</small>', false);
        $this->get('/chat')->assertNotFound();

        $userMessageResponse = $this->postJson(route('chat.messages.store'), [
            'message' => 'Tolong hubungkan saya dengan admin.',
        ])
            ->assertCreated()
            ->assertJsonPath('status', 'waiting');

        $conversation = ChatConversation::where('user_id', $user->id)->firstOrFail();
        $this->assertDatabaseHas('chat_messages', [
            'chat_conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'sender_type' => 'user',
            'body' => 'Tolong hubungkan saya dengan admin.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.chats.index'))
            ->assertOk()
            ->assertSee($user->username)
            ->assertSee('data-updates-url="/admin/obrolan/updates"', false);

        $this->getJson(route('admin.chats.updates'))
            ->assertOk()
            ->assertJsonPath('conversations.0.user_name', $user->username)
            ->assertJsonPath('conversations.0.last_message', 'Tolong hubungkan saya dengan admin.')
            ->assertJsonPath('conversations.0.url', '/admin/obrolan/'.$conversation->id);

        $adminChatPage = $this->get(route('admin.chats.show', $conversation))
            ->assertOk()
            ->assertSee('Tolong hubungkan saya dengan admin.');
        $adminChatPage
            ->assertSee('data-messages-url="/admin/obrolan/'.$conversation->id.'/messages"', false)
            ->assertSee('data-reply-url="/admin/obrolan/'.$conversation->id.'/messages"', false);

        $replyResponse = $this->postJson(route('admin.chats.reply', $conversation), [
            'message' => 'Halo, admin siap membantu.',
        ])->assertCreated();

        $this->actingAs($user)
            ->getJson(route('chat.messages', ['after' => $userMessageResponse->json('message.id')]))
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'Halo, admin siap membantu.')
            ->assertJsonPath('messages.0.sender_type', 'admin');

        $this->assertDatabaseHas('chat_messages', [
            'chat_conversation_id' => $conversation->id,
            'sender_id' => $admin->id,
            'sender_type' => 'admin',
            'body' => $replyResponse->json('message.body'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.chats.close', $conversation))
            ->assertRedirect(route('admin.chats.show', $conversation));

        $this->actingAs($user)
            ->postJson(route('chat.messages.store'), [
                'message' => 'Saya masih membutuhkan bantuan.',
            ])
            ->assertCreated()
            ->assertJsonPath('status', 'waiting');

        $otherUser = User::factory()->create();
        $this->actingAs($otherUser)
            ->getJson(route('chat.messages'))
            ->assertOk()
            ->assertJsonPath('messages', [])
            ->assertJsonPath('status', 'open');
    }

    public function test_admin_is_blocked_from_admin_routes_when_user_role_is_not_admin(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_public_registration_cannot_assign_admin_role(): void
    {
        $this->post(route('register.store'), [
            'username' => 'new_customer',
            'email' => 'new-customer@example.com',
            'phone' => '08123456789',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'transaction_pin' => '123456',
            'transaction_pin_confirmation' => '123456',
            'role' => 'admin',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'new-customer@example.com',
            'role' => 'user',
        ]);

        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_catalog_products(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'game_name' => 'Mobile Legends',
                'product_type' => 'topup',
                'product_name' => '86 Diamonds',
                'product_detail' => 'Paket 86 diamond',
                'price' => 20000,
                'image' => null,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'game_name' => 'Mobile Legends',
            'product_name' => '86 Diamonds',
            'price' => 20000,
            'is_active' => true,
        ]);

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('86 Diamonds');

        $this->get(route('admin.products.create'))->assertOk();
        $this->get(route('admin.games.index'))->assertOk()->assertSee('Logo Game');
        $product = Product::where('product_name', '86 Diamonds')->firstOrFail();
        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('Item Limited Roblox');
    }

    public function test_admin_product_photo_is_uploaded_to_public_storage(): void
    {
        $this->assertSame(public_path('asset'), config('filesystems.disks.public.root'));
        $this->assertSame('/asset', config('filesystems.disks.public.url'));
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->createWithContent(
            'product.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'game_name' => 'Free Fire',
                'product_type' => 'topup',
                'product_name' => '70 Diamonds',
                'product_detail' => '',
                'price' => 10000,
                'is_active' => '1',
                'image' => $image,
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHasNoErrors();

        $product = Product::where('product_name', '70 Diamonds')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        $game = Game::where('slug', 'free-fire')->firstOrFail();
        $logo = UploadedFile::fake()->createWithContent(
            'free-fire.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        $this->put(route('admin.games.update', $game), ['logo' => $logo])
            ->assertRedirect(route('admin.games.index'))
            ->assertSessionHasNoErrors();

        $game->refresh();
        $this->assertNotNull($game->logo_path);
        Storage::disk('public')->assertExists($game->logo_path);

        $this->get(route('game'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($game->logo_path), false);

        $this->actingAs(User::factory()->create())
            ->get(route('games.topup', $game->slug))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($game->logo_path), false)
            ->assertSee(Storage::disk('public')->url($product->image), false);

        $this->actingAs(User::factory()->create())
            ->get(route('forum'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($game->logo_path), false);
    }

    public function test_admin_can_customize_and_remove_the_forum_global_icon(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->createWithContent(
            'forum-global.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        $this->actingAs($admin)
            ->get(route('admin.games.index'))
            ->assertOk()
            ->assertSee('Ikon Forum Global')
            ->assertSee('logo/ikon Forum');

        $this->put(route('admin.forum-icon.global.update'), ['icon' => $image])
            ->assertRedirect(route('admin.games.index'))
            ->assertSessionHasNoErrors();

        $iconPath = StoreSetting::where('key', 'forum_global_icon')->value('value');
        $this->assertNotNull($iconPath);
        Storage::disk('public')->assertExists($iconPath);

        $this->actingAs(User::factory()->create())
            ->get(route('forum'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($iconPath), false);

        $this->actingAs($admin)
            ->delete(route('admin.forum-icon.global.destroy'))
            ->assertRedirect(route('admin.games.index'))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($iconPath);
        $this->assertDatabaseMissing('store_settings', ['key' => 'forum_global_icon']);
    }

    public function test_admin_can_remove_game_logo_and_product_photo_to_restore_defaults(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->createWithContent(
            'custom.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $gameLogoPath = $image->store('games', 'public');
        $game->update(['logo_path' => $gameLogoPath]);
        $productImage = UploadedFile::fake()->createWithContent(
            'product.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );
        $productImagePath = $productImage->store('products', 'public');
        $product = Product::create([
            'game_name' => 'Mobile Legends',
            'product_type' => 'topup',
            'product_name' => '86 Diamonds',
            'product_detail' => 'Paket test',
            'price' => 20000,
            'image' => $productImagePath,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.games.update', $game), ['remove_logo' => '1'])
            ->assertRedirect(route('admin.games.index'))
            ->assertSessionHasNoErrors();

        $this->put(route('admin.products.update', $product), [
            'game_name' => 'Mobile Legends',
            'product_type' => 'topup',
            'product_name' => '86 Diamonds',
            'product_detail' => 'Paket test',
            'price' => 20000,
            'is_active' => '1',
            'remove_image' => '1',
        ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHasNoErrors();

        $this->assertNull($game->fresh()->logo_path);
        $this->assertNull($product->fresh()->image);
        Storage::disk('public')->assertMissing($gameLogoPath);
        Storage::disk('public')->assertMissing($productImagePath);

        $this->get(route('games.topup', 'mobile-legends'))
            ->assertOk()
            ->assertSee('catalog-logo-fallback')
            ->assertSee('catalog-product-placeholder');
    }

    public function test_admin_can_upload_home_category_icons_without_changing_game_logos(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $icon = UploadedFile::fake()->createWithContent(
            'games-icon.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );
        $game = Game::where('slug', 'mobile-legends')->firstOrFail();
        $originalLogoPath = $game->logo_path;

        $this->actingAs($admin)
            ->get(route('admin.category-icons.index'))
            ->assertOk()
            ->assertSee('Top Up Game')
            ->assertSee('Top Up E-Wallet')
            ->assertSee('Item Limited Roblox');

        $this->put(route('admin.category-icons.update', 'games'), ['icon' => $icon])
            ->assertRedirect(route('admin.category-icons.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('store_settings', [
            'key' => 'home_category_icon_games',
        ]);
        $iconPath = StoreSetting::where('key', 'home_category_icon_games')->value('value');
        Storage::disk('public')->assertExists($iconPath);
        $this->assertSame($originalLogoPath, $game->fresh()->logo_path);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('class="game-grid home-popular-grid"', false)
            ->assertSee('Free Fire')
            ->assertSee('href="'.route('games.topup', $game->slug).'" class="game-card"', false)
            ->assertSee('class="game-grid home-ewallet-grid"', false)
            ->assertSee('Top Up E-Wallet')
            ->assertSee(Storage::disk('public')->url($iconPath), false);

        $this->delete(route('admin.category-icons.destroy', 'games'))
            ->assertRedirect(route('admin.category-icons.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('store_settings', [
            'key' => 'home_category_icon_games',
        ]);
        Storage::disk('public')->assertMissing($iconPath);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('🎮');
    }

    public function test_admin_can_manage_home_slides_while_customers_only_see_active_slides(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);
        $image = UploadedFile::fake()->createWithContent(
            'promo.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );

        $this->actingAs($admin)
            ->get(route('admin.home-slides.index'))
            ->assertOk()
            ->assertSee('Slide Halaman Home')
            ->assertSee('Tambah slide')
            ->assertDontSee('name="tag"', false)
            ->assertDontSee('name="title"', false)
            ->assertDontSee('name="description"', false)
            ->assertDontSee('name="art"', false);

        $this->post(route('admin.home-slides.store'), [
            'action_label' => 'Lihat promo',
            'action_url' => '/game',
            'image' => $image,
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.home-slides.index'))
            ->assertSessionHasNoErrors();

        $slide = HomeSlide::firstOrFail();
        $imagePath = $slide->image_path;
        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($imagePath), false)
            ->assertSee('Lihat promo')
            ->assertSee('class="promo-slide promo-one active"', false)
            ->assertDontSee('promo-tag')
            ->assertDontSee('<h2></h2>', false)
            ->assertDontSee('<p></p>', false)
            ->assertDontSee('promo-art')
            ->assertDontSee('class="slider-dots"', false)
            ->assertDontSee('Top Up Lebih Mudah!');

        $this->get(route('game'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($imagePath), false)
            ->assertSee('Lihat promo')
            ->assertSee('class="promo-slide promo-one active"', false)
            ->assertDontSee('feature-content');

        $this->actingAs($admin)->put(route('admin.home-slides.update', $slide), [
            'action_label' => '',
            'action_url' => '',
            'sort_order' => 0,
            'is_active' => 0,
        ])->assertRedirect(route('admin.home-slides.index'))
            ->assertSessionHasNoErrors();

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Top Up Lebih Mudah!');

        $this->get(route('game'))
            ->assertOk()
            ->assertSee('Top Up Lebih Mudah!')
            ->assertSee('class="slider-dots"', false);

        $this->actingAs($admin)->delete(route('admin.home-slides.destroy', $slide))
            ->assertRedirect(route('admin.home-slides.index'))
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertDatabaseMissing('home_slides', ['id' => $slide->id]);
    }

    public function test_admin_can_add_balance_to_a_selected_user_and_the_credit_is_recorded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'balance' => 12000]);

        $this->actingAs($admin)
            ->put(route('admin.balance.update'), [
                'user_id' => $user->id,
                'direction' => 'credit',
                'amount' => 50000,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertSame(62000, (int) $user->fresh()->balance);
        $this->assertDatabaseHas('top_ups', [
            'user_id' => $user->id,
            'amount' => 50000,
            'payment_method' => 'Penambahan oleh Admin',
            'status' => 'success',
            'credited_by_user_id' => $admin->id,
        ]);
    }

    public function test_admin_can_reduce_user_balance_and_the_debit_appears_in_transaction_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'balance' => 42000]);

        $this->actingAs($admin)
            ->put(route('admin.balance.update'), [
                'user_id' => $user->id,
                'direction' => 'debit',
                'amount' => 15000,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertSame(27000, (int) $user->fresh()->balance);
        $this->assertDatabaseHas('balance_adjustments', [
            'user_id' => $user->id,
            'admin_id' => $admin->id,
            'direction' => 'debit',
            'amount' => 15000,
        ]);

        $this->actingAs($user)
            ->get(route('transaksi'))
            ->assertOk()
            ->assertSee('Pengurangan Saldo oleh Admin')
            ->assertSee('−Rp15.000', false);
    }

    public function test_admin_cannot_reduce_more_than_the_user_balance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'balance' => 10000]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->put(route('admin.balance.update'), [
                'user_id' => $user->id,
                'direction' => 'debit',
                'amount' => 10001,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('amount');

        $this->assertSame(10000, (int) $user->fresh()->balance);
        $this->assertDatabaseCount('balance_adjustments', 0);
    }

    public function test_only_admins_can_adjust_balance_and_admins_cannot_credit_other_admin_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'balance' => 0]);

        $this->actingAs($user)
            ->put(route('admin.balance.update'), [
                'user_id' => $user->id,
                'direction' => 'credit',
                'amount' => 5000,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->put(route('admin.balance.update'), [
                'user_id' => $otherAdmin->id,
                'direction' => 'credit',
                'amount' => 5000,
            ])
            ->assertSessionHasErrors('user_id');

        $this->assertSame(0, (int) $user->fresh()->balance);
        $this->assertSame(0, (int) $admin->fresh()->balance);
        $this->assertSame(0, (int) $otherAdmin->fresh()->balance);
        $this->assertDatabaseCount('top_ups', 0);
    }

    public function test_admin_can_credit_their_own_balance_from_dashboard_feature(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'balance' => 0]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Akun admin saya')
            ->assertSee($admin->email);

        $this->put(route('admin.balance.update'), [
            'user_id' => $admin->id,
            'direction' => 'credit',
            'amount' => 5000,
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertSame(5000, (int) $admin->fresh()->balance);
        $this->assertDatabaseHas('top_ups', [
            'user_id' => $admin->id,
            'amount' => 5000,
            'payment_method' => 'Penambahan oleh Admin',
            'status' => 'success',
            'credited_by_user_id' => $admin->id,
        ]);

        $this->from(route('admin.dashboard'))
            ->put(route('admin.balance.update'), [
                'user_id' => $admin->id,
                'direction' => 'debit',
                'amount' => 1000,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('direction');

        $this->assertSame(5000, (int) $admin->fresh()->balance);
    }

    public function test_admin_can_promote_and_demote_a_user_but_cannot_demote_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Kelola Role Admin')
            ->assertSee('Jadikan Admin');

        $this->put(route('admin.roles.update', $user), ['role' => 'admin'])
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('admin', $user->fresh()->role);

        $this->put(route('admin.roles.update', $admin), ['role' => 'user'])
            ->assertSessionHasErrors('role');
        $this->put(route('admin.roles.update', $user), ['role' => 'user'])
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_non_admin_cannot_manage_roles(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.roles.index'))
            ->assertForbidden();

        $this->put(route('admin.roles.update', $otherUser), ['role' => 'admin'])
            ->assertForbidden();

        $this->assertSame('user', $otherUser->fresh()->role);
    }

    public function test_admin_can_ban_and_unban_selected_users_but_not_admins_or_themselves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.roles.index'))
            ->assertOk()
            ->assertSee('Kelola Role Admin')
            ->assertSee('Blokir');

        $this->post(route('admin.users.ban', $user))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHasNoErrors();

        $this->assertTrue($user->fresh()->is_banned);

        $this->delete(route('admin.users.unban', $user))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->is_banned);

        $this->post(route('admin.users.ban', $otherAdmin))
            ->assertSessionHasErrors('user');
        $this->post(route('admin.users.ban', $admin))
            ->assertSessionHasErrors('user');
        $this->delete(route('admin.users.unban', $otherAdmin))
            ->assertSessionHasErrors('user');
    }

    public function test_banned_users_cannot_login_or_continue_using_an_existing_session(): void
    {
        $user = User::factory()->create([
            'email' => 'banned@example.com',
            'password' => 'password',
            'is_banned' => true,
        ]);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionHas('banned_notice', 'Anda diblokir admin, silahkan hubungkan admin untuk membukanya.');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Anda diblokir admin, silahkan hubungkan admin untuk membukanya.')
            ->assertSee('class="account-blocked-modal"', false)
            ->assertSee('id="account-blocked-button"', false);

        $this->actingAs($user)
            ->get(route('forum'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email')
            ->assertSessionHas('banned_notice', 'Anda diblokir admin, silahkan hubungkan admin untuk membukanya.');

        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('account.status'))
            ->assertForbidden()
            ->assertJsonPath('banned', true)
            ->assertJsonPath('message', 'Anda diblokir admin, silahkan hubungkan admin untuk membukanya.');

        $this->assertGuest();
    }

    public function test_signed_in_user_pages_check_for_admin_bans_automatically(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('\/account\/status', false);
    }

    public function test_banned_user_cannot_be_promoted_to_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $bannedUser = User::factory()->create(['is_banned' => true]);

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $bannedUser), ['role' => 'admin'])
            ->assertSessionHasErrors('role');

        $this->assertSame('user', $bannedUser->fresh()->role);
    }

    public function test_admin_can_be_bootstrapped_from_the_command_after_user_registration(): void
    {
        $user = User::factory()->create(['email' => 'new-admin@example.com', 'role' => 'user']);

        $this->artisan('admin:promote', ['email' => $user->email])
            ->expectsConfirmation('Jadikan new-admin@example.com sebagai admin?', 'yes')
            ->expectsOutput('new-admin@example.com sekarang memiliki role admin.')
            ->assertExitCode(0);

        $this->assertSame('admin', $user->fresh()->role);
    }

    public function test_pending_midtrans_order_cannot_be_manually_changed_or_marked_paid(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'YJ-MIDTRANS01',
            'game_name' => 'Mobile Legends',
            'product_name' => '86 Diamonds',
            'product_detail' => 'User ID: 123456 | Zone ID: 1234',
            'price' => 20000,
            'payment_method' => 'Midtrans',
            'payment_reference' => 'YJ-MIDTRANS01',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.edit', $order))
            ->assertOk()
            ->assertSee('Midtrans');

        $this->put(route('admin.orders.update', $order), [
            'game_name' => $order->game_name,
            'product_name' => $order->product_name,
            'product_detail' => $order->product_detail,
            'price' => 25000,
            'payment_method' => 'Midtrans',
            'status' => 'pending',
        ])
            ->assertSessionHasErrors('payment_method');

        $this->assertSame(20000, (int) $order->fresh()->price);
        $this->assertSame('pending', $order->fresh()->status);
    }
}
