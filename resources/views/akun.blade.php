<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body
    class="account-page"
    style="--home-balance-card-color: {{ $pageAppearance->get('home_balance_card_background_color', '#5f6569') }};"
>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
    <header class="account-header">
        <div>
            <p class="account-greeting">Pusat pengaturan</p>
            <h1>Akun Saya</h1>
        </div>
        <div class="account-header-icon" aria-hidden="true">⚙</div>
    </header>

    <main class="account-container account-hub">
        @if (session('success'))
            <div class="home-flash" role="status">{{ session('success') }}</div>
        @endif

        <section class="account-profile account-profile-polished">
            <div class="profile-avatar">
                @if (auth()->user()->profile_photo_url)
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil {{ auth()->user()->username }}">
                @else
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                @endif
            </div>
            <div class="profile-info">
                <h2>{{ auth()->user()->username }}</h2>
                <p>{{ auth()->user()->email }}</p>
                <span class="account-badge">● Akun Terdaftar</span>
            </div>
            <a href="{{ route('profile.edit') }}" class="profile-edit" aria-label="Ubah profil">›</a>
        </section>

        <section class="account-menu-section account-hub-section">
            <div class="account-section-heading">
                <div><span class="account-section-eyebrow">PERSONAL</span><h2>Kelola Akun</h2></div>
                <span aria-hidden="true">01</span>
            </div>
            <div class="account-hub-grid">
                <a href="{{ route('profile.edit') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M5 20a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>Informasi Profil</strong><small>Nama, email, dan nomor telepon</small></span>
                    <span class="menu-arrow">›</span>
                </a>
                <a href="{{ route('profile.favorite') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M20.3 5.8a5 5 0 0 0-7.1 0L12 7l-1.2-1.2a5 5 0 0 0-7.1 7.1l1.2 1.2L12 21l7.1-6.9 1.2-1.2a5 5 0 0 0 0-7.1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>
                    <span class="menu-text"><strong>Game Favorit</strong><small>Atur game yang sering dimainkan</small></span>
                    <span class="menu-arrow">›</span>
                </a>
                <a href="{{ route('transaksi') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M7 3.5h8l4 4V20a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5.5a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14.5 4v4h4M8.5 12h7M8.5 16h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>Riwayat Transaksi</strong><small>Pesanan, isi saldo, dan status</small></span>
                    <span class="menu-arrow">›</span>
                </a>
                <a href="{{ route('points.vouchers') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M3 10h18v10H3zM2 7h20v3H2zM12 7v13M12 7H7.5a2.5 2.5 0 1 1 2.5-2.5C10 6 12 7 12 7Zm0 0h4.5A2.5 2.5 0 1 0 14 4.5C14 6 12 7 12 7Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>Tukar Poin</strong><small>Tukar poin menjadi voucher belanja</small></span>
                    <span class="menu-arrow">›</span>
                </a>
            </div>
        </section>

        <section class="account-menu-section account-hub-section">
            <div class="account-section-heading">
                <div><span class="account-section-eyebrow">PERLINDUNGAN</span><h2>Keamanan</h2></div>
                <span aria-hidden="true">02</span>
            </div>
            <div class="account-hub-grid">
                <a href="{{ route('profile.password.edit') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>Ubah Password</strong><small>Perbarui kata sandi akun</small></span>
                    <span class="menu-arrow">›</span>
                </a>
                <a href="{{ route('profile.pin.edit') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 8h.01M12 8h.01M16 8h.01M8 12h.01M12 12h.01M16 12h.01M8 16h.01M12 16h.01M16 16h.01" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>PIN Transaksi</strong><small>Amankan pembayaran dengan saldo</small></span>
                    <span class="menu-arrow">›</span>
                </a>
            </div>
        </section>

        <section class="account-menu-section account-hub-section">
            <div class="account-section-heading">
                <div><span class="account-section-eyebrow">BANTUAN</span><h2>Butuh bantuan?</h2></div>
                <span aria-hidden="true">03</span>
            </div>
            <div class="account-hub-grid">
                <a href="{{ route('chat') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M4 13v-1a8 8 0 0 1 16 0v1M4 13v4a2 2 0 0 0 2 2h2v-7H6a2 2 0 0 0-2 2Zm16 0v4a2 2 0 0 1-2 2h-2v-7h2a2 2 0 0 1 2 2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 20h-2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                    <span class="menu-text"><strong>Customer Service</strong><small>Hubungi tim bantuan YJ Store</small></span>
                    <span class="menu-arrow">›</span>
                </a>
                <a href="{{ route('privacy') }}" class="account-menu-item">
                    <span class="menu-icon"><svg class="menu-icon-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M12 3 19 6v5c0 4.5-2.9 7.8-7 10-4.1-2.2-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    <span class="menu-text"><strong>Kebijakan Privasi</strong><small>Pelajari kebijakan data pribadi</small></span>
                    <span class="menu-arrow">›</span>
                </a>
            </div>
        </section>

        <form action="{{ route('logout') }}" method="POST" class="account-logout-form">
            @csrf
            <button type="submit" class="logout-button">↪ Keluar dari Akun</button>
        </form>

        <p class="account-version">YJ Store · v1.0.0</p>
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
