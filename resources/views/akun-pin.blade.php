<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIN Transaksi - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body class="account-page" style="--home-balance-card-color: {{ $pageAppearance->get('home_balance_card_background_color', '#5f6569') }};">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
    <header class="account-header">
        <div>
            <p class="account-greeting"><a href="{{ route('akun') }}">← Akun Saya</a></p>
            <h1>PIN Transaksi</h1>
        </div>
        <div class="account-header-icon" aria-hidden="true">▣</div>
    </header>

    <main class="account-container account-settings-page">
        @if (session('success'))
            <div class="home-flash" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="catalog-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="account-menu-section account-settings-card">
            <div class="account-settings-intro">
                <span class="account-settings-icon" aria-hidden="true">🔐</span>
                <div>
                    <h2>Lindungi pembayaranmu</h2>
                    <p>PIN 6 digit diminta saat mengonfirmasi pembayaran dengan saldo YJ Store. PIN disimpan secara terenkripsi.</p>
                </div>
            </div>
            <form action="{{ route('profile.pin') }}" method="POST" class="account-settings-form">
                @csrf
                @method('PUT')
                <label for="pin-current-password">Password akun untuk konfirmasi
                    <input id="pin-current-password" type="password" name="current_password" autocomplete="current-password" required>
                </label>
                <label for="transaction-pin">PIN transaksi baru (6 digit)
                    <input id="transaction-pin" type="password" name="transaction_pin" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" required>
                </label>
                <label for="transaction-pin-confirmation">Konfirmasi PIN transaksi
                    <input id="transaction-pin-confirmation" type="password" name="transaction_pin_confirmation" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" required>
                </label>
                <button type="submit" class="balance-button">Simpan PIN</button>
            </form>
        </section>
    </main>

    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">⌂</span><small class="text-[10px] max-[360px]:text-[9px]">Home</small></a>
        <a href="{{ route('transaksi') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">▤</span><small class="text-[10px] max-[360px]:text-[9px]">Transaksi</small></a>
        <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">💬</span><small class="text-[10px] max-[360px]:text-[9px]">Forum</small></a>
        <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♧</span><small class="text-[10px] max-[360px]:text-[9px]">Live Chat</small></a>
        <a href="{{ route('akun') }}" class="nav-item active flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1" aria-current="page"><span class="nav-icon text-[23px] leading-[1.2]">♙</span><small class="text-[10px] max-[360px]:text-[9px]">Akun</small></a>
    </nav>
    @include('partials.cookie-consent')

</body>
</html>
