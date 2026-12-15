<?php

use App\Http\Controllers\AdminBalanceController;
use App\Http\Controllers\AdminAppearanceController;
use App\Http\Controllers\AdminCategoryIconController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminGameController;
use App\Http\Controllers\AdminHomeSlideController;
use App\Http\Controllers\AdminLoginLockoutController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminRoleController;
use App\Http\Controllers\AdminTopUpController;
use App\Http\Middleware\EnsureUserIsNotBanned;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordOtpController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EwalletTopUpController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PointVoucherController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\TransaksiController;
use App\Models\Game;
use App\Models\HomeSlide;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    $games = Game::where('is_active', true)
        ->orderBy('name')
        ->limit(5)
        ->get();
    $categoryIcons = StoreSetting::whereIn('key', [
        'home_category_icon_games',
        'home_category_icon_ewallet',
        'home_category_icon_limited',
    ])->pluck('value', 'key');

    $slides = HomeSlide::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
    $pageAppearance = StoreSetting::whereIn('key', [
        'home_balance_card_background_color',
        'ewallet_dana_logo',
        'ewallet_gopay_logo',
        'ewallet_ovo_logo',
        'ewallet_shopeepay_logo',
    ])
        ->pluck('value', 'key');

    return view('home', compact('categoryIcons', 'games', 'slides', 'pageAppearance'));
})->name('home');

// ==========================================
// AUTENTIKASI: LOGIN, REGISTER, LOGOUT
// ==========================================

// Halaman login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::get('/account/status', function (Request $request) {
    $isBanned = (bool) User::whereKey($request->user()->getKey())->value('is_banned');

    if ($isBanned) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return response()
        ->json([
            'banned' => $isBanned,
            'message' => $isBanned ? EnsureUserIsNotBanned::MESSAGE : null,
        ], $isBanned ? 403 : 200)
        ->header('Cache-Control', 'no-store, private');
})->middleware('auth')->name('account.status');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
    ->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('google.callback');

Route::get('/password/forgot', [PasswordOtpController::class, 'show'])
    ->name('password.otp.show');
Route::post('/password/otp', [PasswordOtpController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('password.otp.send');
Route::post('/password/otp/verify', [PasswordOtpController::class, 'verify'])
    ->middleware('throttle:10,1')
    ->name('password.otp.verify');
Route::post('/password/reset', [PasswordOtpController::class, 'reset'])
    ->middleware('throttle:10,1')
    ->name('password.otp.reset');

// Proses logout
Route::post('/logout', [LoginController::class, 'destroy'])
    ->name('logout');

// Halaman register
Route::get('/register', function () {
    return view('register');
})->name('register');

// Proses register
Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

// ==========================================
// HALAMAN GAME DAN TOP UP
// ==========================================

Route::get('/game', [GameController::class, 'index'])->name('game');

Route::get('/topup/{game}', [GameController::class, 'topup'])
    ->middleware(['auth', 'not-banned'])
    ->name('games.topup');

Route::get('/topup-ml', fn () => redirect()->route('games.topup', 'mobile-legends'))
    ->middleware(['auth', 'not-banned'])->name('topup.ml');
Route::get('/topup-ff', fn () => redirect()->route('games.topup', 'free-fire'))
    ->middleware(['auth', 'not-banned'])->name('topup.ff');
Route::get('/topup-roblox', fn () => redirect()->route('games.topup', 'roblox'))
    ->middleware(['auth', 'not-banned'])->name('topup.roblox');
Route::get('/topup/pubg-mobile', fn () => redirect()->route('games.topup', 'pubg-mobile'))
    ->middleware(['auth', 'not-banned']);
Route::get('/topup/genshin-impact', fn () => redirect()->route('games.topup', 'genshin-impact'))
    ->middleware(['auth', 'not-banned']);
Route::get('/limited', [GameController::class, 'limitedItems'])->name('limited');
Route::get('/privacy-policy', PrivacyPolicyController::class)->name('privacy');
Route::post('/midtrans/notifications', MidtransNotificationController::class)
    ->name('midtrans.notifications');

// ==========================================
// HALAMAN TRANSAKSI DAN SALDO
// ==========================================

Route::get('/transaksi', [TransaksiController::class, 'index'])
    ->middleware(['auth', 'not-banned'])
    ->name('transaksi');

Route::get('/transaksi/{type}/{id}/struk', [TransaksiController::class, 'receipt'])
    ->where([
        'type' => 'pesanan|saldo|penyesuaian',
        'id' => '[0-9]+',
    ])
    ->middleware(['auth', 'not-banned'])
    ->name('transaksi.receipt');

Route::get('/saldo', [TopUpController::class, 'index'])
    ->middleware(['auth', 'not-banned'])
    ->name('saldo');

Route::post('/saldo', [TopUpController::class, 'store'])
    ->middleware(['auth', 'not-banned'])
    ->name('saldo.store');
Route::post('/saldo/checkout', [TopUpController::class, 'preview'])
    ->middleware(['auth', 'not-banned'])
    ->name('saldo.checkout');
Route::get('/saldo/checkout', [TopUpController::class, 'index'])
    ->middleware(['auth', 'not-banned'])
    ->name('saldo.checkout.form');

// ==========================================
// HALAMAN PENGGUNA
// ==========================================

Route::middleware(['auth', 'not-banned'])->group(function () {
    Route::get('/ewallet', [EwalletTopUpController::class, 'index'])->name('ewallet');
    Route::post('/ewallet/checkout', [EwalletTopUpController::class, 'preview'])
        ->name('ewallet.checkout.preview');
    Route::post('/ewallet/checkout/pay', [EwalletTopUpController::class, 'store'])
        ->name('ewallet.checkout.store');
    Route::get('/akun', [ProfileController::class, 'index'])->name('akun');
    Route::get('/akun/tukar-poin', [PointVoucherController::class, 'index'])->name('points.vouchers');
    Route::post('/akun/tukar-poin', [PointVoucherController::class, 'redeem'])
        ->middleware('throttle:10,1')
        ->name('points.vouchers.redeem');
    Route::get('/akun/profil', [ProfileController::class, 'profile'])->name('profile.edit');
    Route::get('/akun/game-favorit', [ProfileController::class, 'favoriteGame'])->name('profile.favorite');
    Route::put('/akun/game-favorit', [ProfileController::class, 'updateFavoriteGame'])->name('profile.favorite.update');
    Route::get('/akun/password', [ProfileController::class, 'password'])->name('profile.password.edit');
    Route::get('/akun/pin-transaksi', [ProfileController::class, 'transactionPin'])->name('profile.pin.edit');
    Route::put('/akun/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/akun/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/akun/pin-transaksi', [ProfileController::class, 'updateTransactionPin'])->name('profile.pin');
    Route::get('/obrolan', [ChatController::class, 'index'])->name('chat');
    Route::get('/obrolan/messages', [ChatController::class, 'messages'])
        ->name('chat.messages');
    Route::post('/obrolan/messages', [ChatController::class, 'store'])
        ->name('chat.messages.store');
    Route::get('/forum', [ForumController::class, 'index'])->name('forum');
    Route::get('/forum/messages', [ForumController::class, 'messages'])
        ->name('forum.messages');
    Route::post('/forum/messages', [ForumController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('forum.messages.store');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])
        ->name('pesanan.show');
    Route::post('/checkout', [OrderController::class, 'store'])
        ->name('checkout.store');
    Route::get('/checkout/preview', [OrderController::class, 'preview'])
        ->name('checkout.preview.show');
    Route::post('/checkout/preview', [OrderController::class, 'preview'])
        ->name('checkout.preview');
});

Route::prefix('admin')
    ->middleware(['auth', 'not-banned', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');
        Route::post('/login-lockouts/{lockout}/unlock', [AdminLoginLockoutController::class, 'unlock'])
            ->whereNumber('lockout')
            ->name('login-lockouts.unlock');
        Route::get('/tampilan/{page}', [AdminAppearanceController::class, 'show'])
            ->whereIn('page', ['brand', 'home', 'forum', 'ewallet'])
            ->name('appearance.show');
        Route::post('/tampilan/{page}', [AdminAppearanceController::class, 'update'])
            ->whereIn('page', ['brand', 'home', 'forum', 'ewallet'])
            ->name('appearance.update');
        Route::put('/saldo-pengguna', [AdminBalanceController::class, 'update'])
            ->name('balance.update');

        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::get('/games', [AdminGameController::class, 'index'])->name('games.index');
        Route::put('/games/{game}', [AdminGameController::class, 'update'])->name('games.update');
        Route::put('/forum-icon/global', [AdminGameController::class, 'updateGlobalForumIcon'])
            ->name('forum-icon.global.update');
        Route::delete('/forum-icon/global', [AdminGameController::class, 'removeGlobalForumIcon'])
            ->name('forum-icon.global.destroy');
        Route::get('/home-slides', [AdminHomeSlideController::class, 'index'])
            ->name('home-slides.index');
        Route::post('/home-slides', [AdminHomeSlideController::class, 'store'])
            ->name('home-slides.store');
        Route::put('/home-slides/{homeSlide}', [AdminHomeSlideController::class, 'update'])
            ->name('home-slides.update');
        Route::delete('/home-slides/{homeSlide}', [AdminHomeSlideController::class, 'destroy'])
            ->name('home-slides.destroy');
        Route::get('/category-icons', [AdminCategoryIconController::class, 'index'])
            ->name('category-icons.index');
        Route::delete('/category-icons/{category}', [AdminCategoryIconController::class, 'destroy'])
            ->whereIn('category', ['games', 'ewallet', 'limited'])
            ->name('category-icons.destroy');
        Route::put('/category-icons/{category}', [AdminCategoryIconController::class, 'update'])
            ->whereIn('category', ['games', 'ewallet', 'limited'])
            ->name('category-icons.update');
        Route::get('/roles', [AdminRoleController::class, 'index'])
            ->name('roles.index');
        Route::put('/roles/{user}', [AdminRoleController::class, 'update'])
            ->name('roles.update');
        Route::post('/users/{user}/ban', [AdminRoleController::class, 'ban'])
            ->name('users.ban');
        Route::delete('/users/{user}/ban', [AdminRoleController::class, 'unban'])
            ->name('users.unban');
        Route::resource('orders', AdminOrderController::class);
        Route::get('/top-ups', [AdminTopUpController::class, 'index'])
            ->name('top-ups.index');
        Route::post('/top-ups/{topUp}/approve', [AdminTopUpController::class, 'approve'])
            ->name('top-ups.approve');
        Route::get('/top-ups/updates', [AdminTopUpController::class, 'updates'])
            ->name('top-ups.updates');
        Route::post('/orders/{order}/fulfill-ewallet', [AdminOrderController::class, 'fulfillEwallet'])
            ->name('orders.fulfill-ewallet');
        Route::get('/obrolan', [AdminChatController::class, 'index'])
            ->name('chats.index');
        Route::get('/obrolan/updates', [AdminChatController::class, 'updates'])
            ->name('chats.updates');
        Route::get('/obrolan/{conversation}', [AdminChatController::class, 'show'])
            ->name('chats.show');
        Route::get('/obrolan/{conversation}/messages', [AdminChatController::class, 'messages'])
            ->name('chats.messages');
        Route::post('/obrolan/{conversation}/messages', [AdminChatController::class, 'reply'])
            ->name('chats.reply');
        Route::post('/obrolan/{conversation}/close', [AdminChatController::class, 'close'])
            ->name('chats.close');
    });
