<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home - YJ Store</title>

    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body
    class="home-page"
>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

    <!-- NAVBAR ATAS -->
    <header class="topbar">
        <div class="greeting">
            @auth
                <p>{{ Auth::user()->role === 'admin' ? 'Admin' : 'Selamat datang,' }}</p>
                <h2>{{ Auth::user()->username }}</h2>
            @else
                <p>Selamat datang di</p>
                <h2>YJ Store <span>👋</span></h2>
            @endauth
        </div>

        <div class="topbar-actions">
            <button class="theme-toggle" data-theme-toggle type="button" aria-label="Aktifkan tema gelap" aria-pressed="false" title="Aktifkan tema gelap">
                <span class="theme-toggle-icon" aria-hidden="true">☾</span>
                <span class="sr-only theme-toggle-label">Tema gelap</span>
            </button>
            <a href="@auth{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('akun') }}@else{{ route('login') }}@endauth"
               class="notification-button @auth{{ Auth::user()->role === 'admin' ? '' : 'profile-button' }}@endauth"
               aria-label="@auth{{ Auth::user()->role === 'admin' ? 'Buka dashboard admin' : 'Buka akun' }}@else{{ 'Login ke akun' }}@endauth">
                @auth
                    @if (Auth::user()->role === 'admin')
                        ⚙
                    @elseif (Auth::user()->profile_photo_url)
                        <img src="{{ Auth::user()->profile_photo_url }}" alt="Foto profil {{ Auth::user()->username }}">
                    @else
                        <span class="profile-button-initial">{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</span>
                    @endif
                @else
                    →
                @endauth
                @guest
                    <span class="notification-dot"></span>
                @endguest
            </a>
        </div>
    </header>

    <main class="home-container">
        @if (session('success'))
            <div class="home-flash" role="status">{{ session('success') }}</div>
        @endif

        <!-- KARTU SALDO -->
        <section
            class="balance-card"
            style="
                --home-balance-card-color: {{ $pageAppearance->get('home_balance_card_background_color', '#5f6569') }};
            "
        >

            <div class="balance-heading">
                <span class="balance-label">Total Saldo</span>

                <span class="status-badge">
                    <span class="status-dot"></span>
                    @auth
                        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Akun Terdaftar' }}
                    @else
                        Pengunjung · Masuk untuk mulai
                    @endauth
                </span>
            </div>

            <div class="balance-value">
                <h1>@auth Rp. {{ number_format(Auth::user()->balance, 2, ',', '.') }} @else Rp. 0,00 @endauth</h1>
                <span class="balance-currency">IDR</span>
            </div>

            <div class="points-info">
                <span><img src="{{ asset('asset/point-logo.png') }}" alt="" aria-hidden="true"> Point</span>
                <strong>@auth{{ number_format(Auth::user()->points) }}@else 0 @endauth Poin</strong>
            </div>

            <div class="balance-actions">
                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="balance-button">
                            <span>▦</span> Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('saldo') }}" class="balance-button">
                            <span>＋</span> Isi Saldo
                        </a>
                        <a href="{{ route('transaksi') }}" class="balance-button secondary">
                            <span>↗</span> Mutasi
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="balance-button">
                        <span>→</span> Masuk / Daftar
                    </a>
                    <a href="{{ route('game') }}" class="balance-button secondary">
                        <span>🎮</span> Lihat Game
                    </a>
                @endauth
            </div>

        </section>

        <!-- PROMO DAN BANNER -->
        <section class="promo-section">

            <div class="section-heading">
                <div>
                    <span class="eyebrow">PENAWARAN SPESIAL</span>
                    <h3>Promo &amp; Informasi</h3>
                </div>

                <span class="live-label">● UPDATE</span>
            </div>

            <div class="promo-slider{{ $slides->contains(fn ($slide) => $slide->image_path) ? ' promo-slider-with-image' : '' }}">
                @forelse ($slides as $slide)
                    <article
                        class="promo-slide promo-one{{ $loop->first ? ' active' : '' }}"
                        @if ($slide->image_path)
                            style="background-image:url('{{ e(Storage::disk('public')->url($slide->image_path)) }}')"
                        @endif
                    >
                        @if ($slide->image_path)
                            <img class="promo-slide-image" src="{{ Storage::disk('public')->url($slide->image_path) }}" alt="">
                        @endif
                        <div class="promo-content">
                            @if ($slide->action_label && $slide->action_url)
                                <a class="promo-action" href="{{ $slide->action_url }}">{{ $slide->action_label }} <span>→</span></a>
                            @endif
                        </div>
                    </article>
                @empty
                <article class="promo-slide promo-one active">
                    <div class="promo-content">
                        <span class="promo-tag">YJ STORE</span>
                        <h2>Top Up Lebih Mudah!</h2>
                        <p>Lengkapi kebutuhan gaming favoritmu.</p>
                        <a class="promo-action" href="{{ route('game') }}">Jelajahi game <span>→</span></a>
                    </div>
                    <div class="promo-art">🎮</div>
                </article>

                <article class="promo-slide promo-two">
                    <div class="promo-content">
                        <span class="promo-tag">PROMO</span>
                        <h2>Waktunya Berburu Promo!</h2>
                        <p>Nantikan penawaran menarik dari kami.</p>
                        <a class="promo-action" href="{{ route('game') }}">Lihat katalog <span>→</span></a>
                    </div>
                    <div class="promo-art">🎁</div>
                </article>

                <article class="promo-slide promo-three">
                    <div class="promo-content">
                        <span class="promo-tag">LIMITED ITEM</span>
                        <h2>Item Limited Roblox</h2>
                        <p>Jelajahi koleksi item Roblox pilihan.</p>
                        <a class="promo-action" href="{{ route('limited') }}">Jelajahi item <span>→</span></a>
                    </div>
                    <div class="promo-art">💎</div>
                </article>
                @endforelse
            </div>

            @php($slideCount = $slides->isNotEmpty() ? $slides->count() : 3)
            @if ($slideCount > 1)
                <div class="slider-dots" aria-label="Navigasi banner">
                    @for ($index = 0; $index < $slideCount; $index++)
                        <button class="dot {{ $index === 0 ? 'active' : '' }}" type="button" aria-label="Banner {{ $index + 1 }}"></button>
                    @endfor
                </div>
            @endif

        </section>

        <!-- KATEGORI PRODUK -->
        <section class="category-section">

            <div class="section-heading">
                <div>
                    <span class="eyebrow">PILIH KEBUTUHANMU</span>
                    <h3>Kategori Produk</h3>
                </div>

                <span class="muted-text">Pilih layanan</span>
            </div>

            <div class="category-grid">

                <a href="{{ url('/game') }}" class="category-card">
                    <div class="category-icon game-category-icon" aria-hidden="true">
                        @if ($categoryIcons->get('home_category_icon_games'))
                            <img src="{{ Storage::disk('public')->url($categoryIcons->get('home_category_icon_games')) }}" alt="">
                        @else
                            <span>🎮</span>
                        @endif
                    </div>
                    <div class="category-info">
                        <h4>Top Up Game</h4>
                        <p>Mobile Legends, Free Fire, Roblox</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>

                <a href="{{ url('/ewallet') }}" class="category-card">
                    <div class="category-icon wallet-icon" aria-hidden="true">
                        @if ($categoryIcons->get('home_category_icon_ewallet'))
                            <img src="{{ Storage::disk('public')->url($categoryIcons->get('home_category_icon_ewallet')) }}" alt="">
                        @else
                            <span>💳</span>
                        @endif
                    </div>
                    <div class="category-info">
                        <h4>Top Up E-Wallet</h4>
                        <p>Isi saldo dompet digital</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>

                <a href="{{ url('/limited') }}" class="category-card">
                    <div class="category-icon limited-icon" aria-hidden="true">
                        @if ($categoryIcons->get('home_category_icon_limited'))
                            <img src="{{ Storage::disk('public')->url($categoryIcons->get('home_category_icon_limited')) }}" alt="">
                        @else
                            <span>💎</span>
                        @endif
                    </div>
                    <div class="category-info">
                        <h4>Item Limited Roblox</h4>
                        <p>Koleksi item limited khusus Roblox</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>

            </div>

        </section>

        <section class="home-services-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">GAME POPULER</span>
                    <h3>Top Up Game</h3>
                </div>
                <a class="muted-text home-service-more" href="{{ route('game') }}">Semua game →</a>
            </div>

            <div class="game-grid home-popular-grid">
                @foreach ($games as $game)
                    <a href="{{ route('games.topup', $game->slug) }}" class="game-card">
                        <div class="game-cover">
                            @if ($game->logo_path)
                                <img src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="Logo {{ $game->name }}">
                            @else
                                <span class="game-logo-placeholder" aria-hidden="true">{{ strtoupper(substr($game->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="game-card-info">
                            <h3>{{ $game->name }}</h3>
                            <p>{{ $game->description }}</p>
                            <span class="game-card-action">Lihat produk <b>›</b></span>
                        </div>
                    </a>
                @endforeach
                @if ($games->isEmpty())
                    <p class="home-services-empty">Belum ada game yang tersedia.</p>
                @endif
            </div>
        </section>

        <section class="home-services-section home-ewallet-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">DOMPET DIGITAL</span>
                    <h3>E-Wallet</h3>
                </div>
                <a class="muted-text home-service-more" href="{{ route('ewallet') }}">Top up e-wallet →</a>
            </div>

            <div class="game-grid home-ewallet-grid">
                @foreach ([
                    ['name' => 'DANA', 'key' => 'ewallet_dana_logo', 'fallback' => 'D', 'class' => 'ye-dana'],
                    ['name' => 'GoPay', 'key' => 'ewallet_gopay_logo', 'fallback' => 'G', 'class' => 'ye-gopay'],
                    ['name' => 'OVO', 'key' => 'ewallet_ovo_logo', 'fallback' => 'O', 'class' => 'ye-ovo'],
                    ['name' => 'ShopeePay', 'key' => 'ewallet_shopeepay_logo', 'fallback' => 'S', 'class' => 'ye-shopee'],
                ] as $wallet)
                    <a href="{{ route('ewallet') }}" class="game-card home-ewallet-card">
                        <div class="home-ewallet-cover {{ $wallet['class'] }}">
                            @if ($pageAppearance->get($wallet['key']))
                                <img src="{{ Storage::disk('public')->url($pageAppearance->get($wallet['key'])) }}" alt="Logo {{ $wallet['name'] }}">
                            @else
                                <span>{{ $wallet['fallback'] }}</span>
                            @endif
                        </div>
                        <div class="game-card-info">
                            <h3>{{ $wallet['name'] }}</h3>
                            <p>Dompet digital</p>
                            <span class="game-card-action">Top up <b>›</b></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- BANTUAN PELANGGAN -->
        <section class="help-card">
            <div class="help-icon">💬</div>

            <div class="help-content">
                <h3>Butuh Bantuan?</h3>
                <p>Hubungi customer service kami.</p>
            </div>

            <a href="{{ route('chat') }}" class="help-button">
                Hubungi Admin
            </a>
        </section>

    </main>

    @include('partials.home-footer')

    <!-- NAVIGASI BAWAH -->
    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">

        <a href="{{ url('/') }}" class="nav-item active flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1" aria-current="page">
            <span class="nav-icon text-[23px] leading-[1.2]">⌂</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Home</small>
        </a>

        <a href="{{ url('/transaksi') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">▤</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Transaksi</small>
        </a>

        <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">💬</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Forum</small>
        </a>

        <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">♧</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Live Chat</small>
        </a>

        <a href="{{ url('/akun') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">♙</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Akun</small>
        </a>

    </nav>

    <!-- JAVASCRIPT BANNER OTOMATIS -->
    <script>
        const slides = document.querySelectorAll('.promo-slide');
        const dots = document.querySelectorAll('.slider-dots .dot');

        let currentSlide = 0;
        let sliderTimer;

        function showSlide(index, direction = (index > currentSlide ? 1 : -1)) {
            if (index === currentSlide || !slides[index]) {
                return;
            }

            const previousSlide = slides[currentSlide];
            const nextSlide = slides[index];

            previousSlide.classList.remove('active');
            previousSlide.classList.add(direction > 0 ? 'is-leaving-previous' : 'is-leaving-next');
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add(direction > 0 ? 'is-entering-next' : 'is-entering-previous');
            nextSlide.offsetWidth;
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add('active');

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });

            currentSlide = index;
            window.setTimeout(() => {
                previousSlide.classList.remove('is-leaving-next', 'is-leaving-previous');
            }, 500);
        }

        function startSlider() {
            clearInterval(sliderTimer);

            if (slides.length < 2) {
                return;
            }

            sliderTimer = setInterval(() => {
                showSlide((currentSlide + 1) % slides.length, 1);
            }, 4000);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startSlider();
            });
        });

        if (slides.length > 0) {
            showSlide(0);
            startSlider();
        }
    </script>
    @include('partials.cookie-consent')


</body>
</html>