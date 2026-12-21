<header class="storefront-header">
    <style>
        .theme-toggle {
            display: inline-flex;
            min-width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 11px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 12px;
            background: rgba(255, 255, 255, .08);
            color: #f3f4f6;
            cursor: pointer;
            transition: background-color .2s, transform .2s;
        }

        .theme-toggle:hover { background: rgba(255, 255, 255, .16); transform: translateY(-1px); }
        .theme-toggle:focus-visible { outline: 2px solid #f04452; outline-offset: 3px; }
        .home-page .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .theme-toggle .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --background: #11141b;
            --white: #1d222c;
            --text: #eef1f6;
            --muted: #a4acba;
            --border: #343b48;
        }

        html[data-theme="dark"] body {
            background-color: #11141b !important;
            color: #eef1f6 !important;
        }

        html[data-theme="dark"] body :is(
            .home-container, .game-container, .account-container, .checkout-wrap,
            .checkout-card, .checkout-voucher, .checkout-option, .topup-container,
            .catalog-topup, .limited-page, .privacy-page, .transaction, .filters,
            .voucher-card, .voucher-owned, .forum-lobby, .forum-chat, .forum-category-card,
            .forum-message, .account-settings-card, .account-menu-section,
            .yc-chat-panel, .yc-chat-layout
        ) {
            border-color: #343b48 !important;
            background-color: #1d222c !important;
            color: #eef1f6 !important;
        }

        html[data-theme="dark"] body :is(
            .home-container, .game-container, .account-container, .checkout-wrap,
            .checkout-card, .checkout-voucher, .checkout-option, .topup-container,
            .catalog-topup, .limited-page, .privacy-page, .transaction, .filters,
            .voucher-card, .voucher-owned, .forum-lobby, .forum-chat, .forum-category-card,
            .forum-message, .account-settings-card, .account-menu-section,
            .yc-chat-panel, .yc-chat-layout
        ) :is(h1, h2, h3, p, label, strong, small, span, li, dt, dd, td, th) {
            color: inherit;
        }

        html[data-theme="dark"] body :is(input, select, textarea) {
            border-color: #465064 !important;
            background-color: #151922 !important;
            color: #eef1f6 !important;
        }

        @media (max-width: 600px) {
            .theme-toggle { min-width: 38px; width: 38px; height: 38px; padding: 0; }
        }
    </style>
    <div class="storefront-header-top">
        <a class="storefront-brand" href="{{ route('home') }}" aria-label="YJ Store - Beranda">
            <span class="storefront-brand-mark" aria-hidden="true">
                @if ($siteLogoPath)
                    <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                @else
                    YJ
                @endif
            </span>
            <span class="storefront-brand-copy">
                <strong>YJ STORE</strong>
                <small>Game &amp; Digital</small>
            </span>
        </a>

        <div class="storefront-header-actions">
            <button class="theme-toggle" data-theme-toggle type="button" aria-label="Aktifkan tema gelap" aria-pressed="false" title="Aktifkan tema gelap">
                <span class="theme-toggle-icon" aria-hidden="true">☾</span>
                <span class="sr-only theme-toggle-label">Tema gelap</span>
            </button>
            <form class="storefront-search" action="{{ route('game') }}" method="GET" role="search">
                <button
                    class="storefront-search-toggle"
                    type="button"
                    aria-label="Buka pencarian game"
                    aria-expanded="false"
                    aria-controls="storefront-game-search"
                >
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.2 4.2"></path>
                    </svg>
                    <span>Cari game</span>
                </button>
                <input
                    class="storefront-search-input"
                    id="storefront-game-search"
                    type="search"
                    name="q"
                    value="{{ request()->routeIs('game') ? request('q') : '' }}"
                    placeholder="Nama game..."
                    aria-label="Cari game berdasarkan nama atau kategori"
                    autocomplete="off"
                    tabindex="-1"
                >
                <button class="storefront-search-clear" type="button" aria-label="Hapus pencarian" hidden>×</button>
            </form>
            @auth
                <div class="storefront-account-dropdown">
                    <button
                        class="storefront-user-link storefront-account-trigger"
                        type="button"
                        aria-label="Buka menu akun {{ auth()->user()->username }}"
                        aria-expanded="false"
                        aria-controls="storefront-account-menu"
                    >
                        <span class="storefront-user-avatar">
                            @if (auth()->user()->profile_photo_url)
                                <img src="{{ auth()->user()->profile_photo_url }}" alt="">
                            @else
                                {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                            @endif
                        </span>
                        <span class="storefront-user-copy">
                            <strong>{{ auth()->user()->username }}</strong>
                            <small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Akun saya' }}</small>
                        </span>
                        <span class="storefront-user-chevron" aria-hidden="true">⌄</span>
                    </button>

                    <div class="storefront-account-menu" id="storefront-account-menu" hidden>
                        <div class="storefront-account-menu-heading">
                            <div>
                                <strong>Pengaturan Akun</strong>
                                <span>{{ auth()->user()->username }}</span>
                            </div>
                            <a href="{{ route('akun') }}">Lihat akun</a>
                        </div>

                        @if (auth()->user()->role === 'admin')
                            <a class="storefront-account-menu-admin" href="{{ route('admin.dashboard') }}">⚙ Dashboard Admin</a>
                        @endif

                        <section class="storefront-account-menu-section">
                            <h2>Kelola Akun <span>PERSONAL</span></h2>
                            <a href="{{ route('profile.edit') }}"><span>♙</span>Informasi Profil</a>
                            <a href="{{ route('profile.favorite') }}"><span>♡</span>Game Favorit</a>
                            <a href="{{ route('transaksi') }}"><span>▤</span>Riwayat Transaksi</a>
                            <a href="{{ route('points.vouchers') }}"><span>🎁</span>Tukar Poin</a>
                            <a href="{{ route('saldo') }}"><span>＋</span>Isi Saldo</a>
                        </section>

                        <section class="storefront-account-menu-section">
                            <h2>Keamanan <span>PERLINDUNGAN</span></h2>
                            <a href="{{ route('profile.password.edit') }}"><span>♧</span>Ubah Password</a>
                            <a href="{{ route('profile.pin.edit') }}"><span>▣</span>PIN Transaksi</a>
                        </section>

                        <section class="storefront-account-menu-section">
                            <h2>Butuh bantuan? <span>BANTUAN</span></h2>
                            <a href="{{ route('chat') }}"><span>☏</span>Customer Service</a>
                            <a href="{{ route('privacy') }}"><span>♧</span>Kebijakan Privasi</a>
                        </section>

                        <form action="{{ route('logout') }}" method="POST" class="storefront-account-logout">
                            @csrf
                            <button type="submit">↪ Keluar dari Akun</button>
                        </form>
                    </div>
                </div>
            @else
                <a class="storefront-login-link" href="{{ route('login') }}">Masuk / Daftar</a>
            @endauth
        </div>
    </div>

    <nav class="storefront-main-nav" aria-label="Navigasi utama">
        <div class="storefront-main-nav-inner">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">⌂ <span>Beranda</span></a>
            <a class="{{ request()->routeIs('game', 'games.topup', 'topup.*', 'limited') ? 'active' : '' }}" href="{{ route('game') }}">🎮 <span>Top Up Game</span></a>
            <a class="{{ request()->routeIs('transaksi', 'pesanan.show') ? 'active' : '' }}" href="{{ auth()->check() ? route('transaksi') : route('login') }}">▤ <small>Transaksi</small></a>
            <a class="{{ request()->routeIs('forum') ? 'active' : '' }}" href="{{ auth()->check() ? route('forum') : route('login') }}">◉ <span>Forum</span></a>
            <a class="{{ request()->routeIs('ewallet', 'ewallet.*') ? 'active' : '' }}" href="{{ auth()->check() ? route('ewallet') : route('login') }}">◈ <span>E-Wallet</span></a>
            <a class="{{ request()->routeIs('chat', 'chat.*') ? 'active' : '' }}" href="{{ auth()->check() ? route('chat') : route('login') }}">☏ <small>CS</small></a>
        </div>
    </nav>
</header>

<script>
    (() => {
        const initializeThemeToggle = () => {
            const key = 'yj-store-theme';
            const buttons = document.querySelectorAll('[data-theme-toggle]');

            if (!buttons.length) return;

            const setTheme = theme => {
                const isDark = theme === 'dark';
                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
                buttons.forEach(button => {
                    const icon = button.querySelector('.theme-toggle-icon');
                    const label = button.querySelector('.theme-toggle-label');

                    button.setAttribute('aria-pressed', String(isDark));
                    button.setAttribute('aria-label', isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap');
                    button.title = isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap';
                    icon.textContent = isDark ? '☀' : '☾';
                    label.textContent = isDark ? 'Tema terang' : 'Tema gelap';
                });
            };

            const savedTheme = localStorage.getItem(key);
            setTheme(savedTheme === 'dark' ? 'dark' : 'light');

            buttons.forEach(button => {
                button.addEventListener('click', () => {
                    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem(key, nextTheme);
                    setTheme(nextTheme);
                });
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeThemeToggle, { once: true });
        } else {
            initializeThemeToggle();
        }
    })();

    (() => {
        const search = document.querySelector('.storefront-search');
        if (!search) return;

        const toggle = search.querySelector('.storefront-search-toggle');
        const input = search.querySelector('.storefront-search-input');
        const clear = search.querySelector('.storefront-search-clear');

        const setOpen = open => {
            search.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            input.tabIndex = open ? 0 : -1;
            if (open) input.focus();
        };

        toggle.addEventListener('click', () => {
            if (search.classList.contains('is-open')) {
                if (input.value.trim()) {
                    input.focus();
                    return;
                }
                setOpen(false);
                return;
            }

            setOpen(true);
        });

        input.addEventListener('input', () => {
            clear.hidden = input.value.length === 0;
        });

        clear.addEventListener('click', () => {
            input.value = '';
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.focus();
        });

        document.addEventListener('click', event => {
            if (!search.contains(event.target) && !input.value.trim()) setOpen(false);
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && search.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    })();
</script>

@auth
    <script>
        (() => {
            const dropdown = document.querySelector('.storefront-account-dropdown');
            if (!dropdown) return;

            const trigger = dropdown.querySelector('.storefront-account-trigger');
            const menu = dropdown.querySelector('.storefront-account-menu');

            const closeMenu = () => {
                trigger.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
            };

            trigger.addEventListener('click', () => {
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                trigger.setAttribute('aria-expanded', String(!isOpen));
                menu.hidden = isOpen;
            });

            document.addEventListener('click', event => {
                if (!dropdown.contains(event.target)) closeMenu();
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                    closeMenu();
                    trigger.focus();
                }
            });
        })();
    </script>
@endauth
