# -*- coding: utf-8 -*-
"""
Common components for YJ Store static HTML pages.
"""

def get_header(active="", depth=0):
    pref = "" if depth == 0 else "../"
    adm = "admin/" if depth == 0 else ""

    return f"""<!-- STOREFRONT HEADER -->
<header class="storefront-header">
    <div class="storefront-header-top">
        <a class="storefront-brand" href="{pref}home.html" aria-label="YJ Store - Beranda">
            <span class="storefront-brand-mark" aria-hidden="true">YJ</span>
            <span class="storefront-brand-copy">
                <strong>YJ STORE</strong>
                <small>Game &amp; Digital</small>
            </span>
        </a>

        <div class="storefront-header-actions">
            <form class="storefront-search" action="{pref}game.html" method="GET" role="search">
                <button class="storefront-search-toggle" type="button" aria-label="Buka pencarian game" aria-expanded="false" aria-controls="storefront-game-search">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.2 4.2"></path>
                    </svg>
                    <span>Cari game</span>
                </button>
                <input class="storefront-search-input" id="storefront-game-search" type="search" name="q" placeholder="Nama game..." aria-label="Cari game berdasarkan nama atau kategori" autocomplete="off" tabindex="-1">
                <button class="storefront-search-clear" type="button" aria-label="Hapus pencarian" hidden>×</button>
            </form>

            <div class="storefront-account-dropdown">
                <button class="storefront-user-link storefront-account-trigger" type="button" aria-label="Buka menu akun User Demo" aria-expanded="false" aria-controls="storefront-account-menu">
                    <span class="storefront-user-avatar">U</span>
                    <span class="storefront-user-copy">
                        <strong>User Demo</strong>
                        <small>Akun saya</small>
                    </span>
                    <span class="storefront-user-chevron" aria-hidden="true">⌄</span>
                </button>

                <div class="storefront-account-menu" id="storefront-account-menu" hidden>
                    <div class="storefront-account-menu-heading">
                        <div>
                            <strong>Pengaturan Akun</strong>
                            <span>User Demo</span>
                        </div>
                        <a href="{pref}akun.html">Lihat akun</a>
                    </div>

                    <a class="storefront-account-menu-admin" href="{adm}dashboard.html">⚙ Dashboard Admin</a>

                    <section class="storefront-account-menu-section">
                        <h2>Kelola Akun <span>PERSONAL</span></h2>
                        <a href="{pref}akun-profil.html"><span>♙</span>Informasi Profil</a>
                        <a href="{pref}akun-favorite.html"><span>♡</span>Game Favorit</a>
                        <a href="{pref}transaksi.html"><span>▤</span>Riwayat Transaksi</a>
                        <a href="{pref}point-vouchers.html"><span>🎁</span>Tukar Poin</a>
                        <a href="{pref}saldo.html"><span>＋</span>Isi Saldo</a>
                    </section>

                    <section class="storefront-account-menu-section">
                        <h2>Keamanan <span>PERLINDUNGAN</span></h2>
                        <a href="{pref}akun-password.html"><span>♧</span>Ubah Password</a>
                        <a href="{pref}akun-pin.html"><span>▣</span>PIN Transaksi</a>
                    </section>

                    <section class="storefront-account-menu-section">
                        <h2>Butuh bantuan? <span>BANTUAN</span></h2>
                        <a href="{pref}chat.html"><span>☏</span>Customer Service</a>
                        <a href="{pref}privacy.html"><span>♧</span>Kebijakan Privasi</a>
                    </section>

                    <div class="storefront-account-logout">
                        <a href="{pref}login.html" style="display:block;width:100%;text-align:center;padding:10px;color:#c7192b;text-decoration:none;font-weight:700;">↪ Keluar dari Akun</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="storefront-main-nav" aria-label="Navigasi utama">
        <div class="storefront-main-nav-inner">
            <a class="{'active' if active=='home' else ''}" href="{pref}home.html">⌂ <span>Beranda</span></a>
            <a class="{'active' if active in ['game', 'topup', 'limited'] else ''}" href="{pref}game.html">🎮 <span>Top Up Game</span></a>
            <a class="{'active' if active=='transaksi' else ''}" href="{pref}transaksi.html">▤ <span>Transaksi</span></a>
            <a class="{'active' if active=='forum' else ''}" href="{pref}forum.html">◉ <span>Forum</span></a>
            <a class="{'active' if active=='ewallet' else ''}" href="{pref}ewallet.html">◈ <span>E-Wallet</span></a>
            <a class="{'active' if active=='chat' else ''}" href="{pref}chat.html">☏ <span>Obrolan</span></a>
        </div>
    </nav>
</header>
<script>
(() => {{
    const search = document.querySelector('.storefront-search');
    if (search) {{
        const toggle = search.querySelector('.storefront-search-toggle');
        const input = search.querySelector('.storefront-search-input');
        const clear = search.querySelector('.storefront-search-clear');
        const setOpen = open => {{
            search.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            input.tabIndex = open ? 0 : -1;
            if (open) input.focus();
        }};
        toggle.addEventListener('click', () => {{
            if (search.classList.contains('is-open')) {{
                if (input.value.trim()) {{ input.focus(); return; }}
                setOpen(false);
                return;
            }}
            setOpen(true);
        }});
        input.addEventListener('input', () => {{ clear.hidden = input.value.length === 0; }});
        clear.addEventListener('click', () => {{
            input.value = '';
            input.dispatchEvent(new Event('input', {{ bubbles: true }}));
            input.focus();
        }});
        document.addEventListener('click', event => {{
            if (!search.contains(event.target) && !input.value.trim()) setOpen(false);
        }});
    }}
    const dropdown = document.querySelector('.storefront-account-dropdown');
    if (dropdown) {{
        const trigger = dropdown.querySelector('.storefront-account-trigger');
        const menu = dropdown.querySelector('.storefront-account-menu');
        const closeMenu = () => {{
            trigger.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
        }};
        trigger.addEventListener('click', () => {{
            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', String(!isOpen));
            menu.hidden = isOpen;
        }});
        document.addEventListener('click', event => {{
            if (!dropdown.contains(event.target)) closeMenu();
        }});
    }}
}})();
</script>
"""

def get_footer(depth=0):
    pref = "" if depth == 0 else "../"
    return f"""<!-- HOME FOOTER -->
<footer class="home-footer">
    <section class="home-footer-brand">
        <h2>YJ Store</h2>
        <p>Tempat top up game dan layanan digital dengan proses praktis dan aman.</p>
    </section>
    <nav class="home-footer-links" aria-label="Sitemap">
        <h2>Sitemap</h2>
        <a href="{pref}home.html">Beranda</a>
        <a href="{pref}privacy.html">Kebijakan Privasi</a>
        <a href="{pref}game.html">Daftar Game</a>
    </nav>
    <nav class="home-footer-links" aria-label="Akses cepat">
        <h2>Akses Cepat</h2>
        <a href="{pref}login.html">Masuk</a>
        <a href="{pref}register.html">Daftar</a>
        <a href="{pref}password-otp.html">Lupa Password</a>
    </nav>
    <nav class="home-footer-links" aria-label="Layanan">
        <h2>Layanan</h2>
        <a href="{pref}game.html">Top Up Game</a>
        <a href="{pref}ewallet.html">Top Up E-Wallet</a>
        <a href="{pref}chat.html">Customer Support</a>
    </nav>
    <div class="home-footer-bottom">© 2026 YJ Store. Semua hak dilindungi.</div>
</footer>
"""

def get_bottom_nav(active="home", depth=0):
    pref = "" if depth == 0 else "../"
    return f"""<!-- NAVIGASI BAWAH -->
<nav class="bottom-nav" aria-label="Navigasi utama">
    <a href="{pref}home.html" class="nav-item {'active' if active=='home' else ''}" {'aria-current="page"' if active=='home' else ''}>
        <span class="nav-icon">⌂</span>
        <small>Home</small>
    </a>
    <a href="{pref}transaksi.html" class="nav-item {'active' if active=='transaksi' else ''}" {'aria-current="page"' if active=='transaksi' else ''}>
        <span class="nav-icon">▤</span>
        <small>Transaksi</small>
    </a>
    <a href="{pref}forum.html" class="nav-item {'active' if active=='forum' else ''}" {'aria-current="page"' if active=='forum' else ''}>
        <span class="nav-icon">💬</span>
        <small>Forum</small>
    </a>
    <a href="{pref}chat.html" class="nav-item {'active' if active=='chat' else ''}" {'aria-current="page"' if active=='chat' else ''}>
        <span class="nav-icon">♧</span>
        <small>Live Chat</small>
    </a>
    <a href="{pref}akun.html" class="nav-item {'active' if active=='akun' else ''}" {'aria-current="page"' if active=='akun' else ''}>
        <span class="nav-icon">♙</span>
        <small>Akun</small>
    </a>
</nav>
"""

def get_floating_points(depth=0):
    pref = "" if depth == 0 else "../"
    return f"""<!-- FLOATING POINTS WIDGET -->
<style>
.floating-points-widget {{
    position: fixed;
    right: max(22px, env(safe-area-inset-right));
    top: 50%;
    z-index: 110;
    display: inline-flex;
    align-items: center;
    min-height: 56px;
    border: 1px solid #ffffffa6;
    border-radius: 999px;
    background: linear-gradient(120deg, #f04452, #bf172a);
    color: #fff;
    box-shadow: 0 9px 26px #a9162b45, 0 2px 6px #151b2a1a;
    transform: translateY(-50%);
    transition: transform .25s ease, box-shadow .25s ease, padding .25s ease;
    animation: floating-points-pulse 3.6s ease-in-out infinite;
}}
.floating-points-widget:hover, .floating-points-widget.is-open {{
    transform: translateY(calc(-50% - 2px));
    box-shadow: 0 13px 30px #a9162b55, 0 2px 6px #151b2a1a;
}}
.floating-points-widget.is-open {{
    gap: 10px;
    padding: 8px 16px 8px 8px;
    animation: none;
}}
.floating-points-toggle {{
    display: grid;
    width: 52px;
    height: 52px;
    flex: 0 0 52px;
    place-items: center;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: transparent;
    color: inherit;
    cursor: pointer;
}}
.floating-points-icon {{
    display: grid;
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    place-items: center;
    border: 1px solid #ffffff61;
    border-radius: 50%;
    background: #ffffff24;
}}
.floating-points-icon svg {{ width: 21px; height: 21px; }}
.floating-points-copy {{
    display: grid;
    grid-template-columns: 0fr;
    gap: 0;
    max-width: 0;
    overflow: hidden;
    opacity: 0;
    text-decoration: none;
    white-space: nowrap;
    color: #fff;
    transition: max-width .3s ease, opacity .2s ease, padding .3s ease;
}}
.floating-points-widget.is-open .floating-points-copy {{
    grid-template-columns: 1fr;
    max-width: 180px;
    opacity: 1;
}}
.floating-points-copy strong {{ font-size: 12px; line-height: 1.2; }}
.floating-points-copy small {{ color: #ffe4e7; font-size: 10px; font-weight: 650; }}
@keyframes floating-points-pulse {{
    0%, 74%, 100% {{ box-shadow: 0 9px 26px #a9162b45, 0 2px 6px #151b2a1a; }}
    82% {{ box-shadow: 0 9px 26px #a9162b45, 0 0 0 7px #e3263622; }}
    90% {{ box-shadow: 0 9px 26px #a9162b45, 0 0 0 3px #e3263610; }}
}}
@media (max-width: 700px) {{
    .floating-points-widget {{ right: max(12px, env(safe-area-inset-right)); min-height: 52px; }}
    .floating-points-widget.is-open {{ max-width: calc(100vw - 24px); padding-right: 13px; gap: 6px; }}
    .floating-points-toggle {{ width: 48px; height: 48px; flex-basis: 48px; }}
    .floating-points-copy {{ font-size: 12px; }}
    .floating-points-widget.is-open .floating-points-copy {{ max-width: min(180px, calc(100vw - 95px)); }}
}}
</style>
<div class="floating-points-widget" id="floating-points-widget">
    <button class="floating-points-toggle" id="floating-points-toggle" type="button" aria-expanded="false" aria-controls="floating-points-copy" aria-label="Tampilkan tautan tukar poin">
        <span class="floating-points-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 7.5A1.5 1.5 0 0 1 5.5 6h13A1.5 1.5 0 0 1 20 7.5v2a2.5 2.5 0 0 0 0 5v2a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 16.5v-2a2.5 2.5 0 0 0 0-5v-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="M14.5 8.5v1m0 2v1m0 2v1M9 10l5.5 4M14.5 10 9 14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>
        </span>
    </button>
    <a class="floating-points-copy" id="floating-points-copy" href="{pref}point-vouchers.html" tabindex="-1">
        <strong>Tukar Poin</strong>
        <small>2.500 poin tersedia</small>
    </a>
</div>
<script>
(() => {{
    const widget = document.getElementById('floating-points-widget');
    const toggle = document.getElementById('floating-points-toggle');
    const link = document.getElementById('floating-points-copy');
    if (!widget || !toggle || !link) return;
    toggle.addEventListener('click', () => {{
        const isOpen = widget.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(isOpen));
        link.setAttribute('tabindex', isOpen ? '0' : '-1');
    }});
}})();
</script>
"""

def get_cookie_consent(depth=0):
    pref = "" if depth == 0 else "../"
    return f"""<!-- COOKIE CONSENT -->
<aside class="cookie-consent" id="cookie-consent" aria-labelledby="cookie-consent-title" hidden>
    <div class="cookie-consent-copy">
        <span class="cookie-consent-icon" aria-hidden="true">🍪</span>
        <div>
            <h2 id="cookie-consent-title">Privasi pilihanmu</h2>
            <p>YJ Store menggunakan cookies penting untuk login dan keamanan. Kamu dapat menerima atau menolak cookies opsional.</p>
            <a href="{pref}privacy.html">Pelajari kebijakan privasi</a>
        </div>
    </div>
    <div class="cookie-consent-actions">
        <button class="cookie-consent-reject" type="button" data-cookie-choice="rejected">Tolak cookies</button>
        <button class="cookie-consent-accept" type="button" data-cookie-choice="accepted">Terima cookies</button>
    </div>
</aside>
<style>
.cookie-consent[hidden] {{ display: none; }}
.cookie-consent {{
    position: fixed;
    right: max(18px, env(safe-area-inset-right));
    bottom: max(18px, env(safe-area-inset-bottom));
    left: max(18px, env(safe-area-inset-left));
    z-index: 999;
    display: flex;
    width: min(760px, calc(100% - 36px));
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin: 0 auto;
    padding: 18px 20px;
    border: 1px solid #ffffff1f;
    border-radius: 18px;
    background: #171820;
    color: #f7f8fb;
    box-shadow: 0 18px 60px #10121a55;
    font-family: Arial, Helvetica, sans-serif;
}}
.cookie-consent-copy {{ display: flex; min-width: 0; align-items: flex-start; gap: 12px; }}
.cookie-consent-icon {{ display: grid; width: 40px; height: 40px; flex: 0 0 40px; place-items: center; border-radius: 12px; background: #ffffff12; font-size: 19px; }}
.cookie-consent h2 {{ margin: 0 0 5px; font-size: 14px; }}
.cookie-consent p {{ margin: 0; color: #c4c6cf; font-size: 11px; line-height: 1.55; }}
.cookie-consent-copy a {{ display: inline-block; margin-top: 6px; color: #ff9aa1; font-size: 11px; font-weight: 700; text-decoration: none; }}
.cookie-consent-actions {{ display: flex; flex: 0 0 auto; align-items: center; gap: 8px; }}
.cookie-consent-actions button {{ min-height: 42px; padding: 0 13px; border: 1px solid #ffffff2a; border-radius: 10px; color: #fff; font: inherit; font-size: 11px; font-weight: 750; cursor: pointer; }}
.cookie-consent-reject {{ background: #ffffff0b; }}
.cookie-consent-accept {{ border-color: #e32636 !important; background: #e32636; }}
@media (max-width: 600px) {{
    .cookie-consent {{
        right: max(10px, env(safe-area-inset-right));
        bottom: max(10px, env(safe-area-inset-bottom));
        left: max(10px, env(safe-area-inset-left));
        width: auto;
        align-items: stretch;
        flex-direction: column;
        gap: 13px;
        padding: 15px;
        border-radius: 16px;
    }}
    .cookie-consent-actions {{ display: grid; grid-template-columns: 1fr 1fr; }}
}}
</style>
<script>
(() => {{
    const banner = document.getElementById('cookie-consent');
    if (!banner) return;
    const cookieName = 'yj_cookie_consent';
    const saved = localStorage.getItem(cookieName);
    if (saved === 'accepted' || saved === 'rejected') return;
    banner.hidden = false;
    banner.querySelectorAll('[data-cookie-choice]').forEach(button => {{
        button.addEventListener('click', () => {{
            localStorage.setItem(cookieName, button.dataset.cookieChoice);
            banner.hidden = true;
        }});
    }});
}})();
</script>
"""

def get_admin_sidebar(active="dashboard"):
    return f"""<!-- ADMIN SIDEBAR -->
<aside class="sidebar">
    <div class="brand">
        <div class="brand-logo">YJ</div>
        <div>
            <h2>YJ STORE</h2>
            <p>Admin Dashboard Panel</p>
        </div>
    </div>

    <div class="nav-label">MENU UTAMA</div>
    <a href="dashboard.html" class="nav-link {'active' if active=='dashboard' else ''}">
        <span class="nav-icon">📊</span> Dashboard
    </a>
    <a href="orders.html" class="nav-link {'active' if active=='orders' else ''}">
        <span class="nav-icon">📦</span> Kelola Pesanan
    </a>
    <a href="products.html" class="nav-link {'active' if active=='products' else ''}">
        <span class="nav-icon">🎮</span> Kelola Produk
    </a>
    <a href="chats.html" class="nav-link {'active' if active=='chats' else ''}">
        <span class="nav-icon">💬</span> Inbox Live Chat
    </a>
    <a href="roles.html" class="nav-link {'active' if active=='roles' else ''}">
        <span class="nav-icon">👥</span> Role &amp; Pengguna
    </a>

    <div class="nav-label">PENGATURAN TOKO</div>
    <a href="appearance.html" class="nav-link {'active' if active=='appearance' else ''}">
        <span class="nav-icon">🎨</span> Tampilan Toko
    </a>
    <a href="category-icons.html" class="nav-link {'active' if active=='category-icons' else ''}">
        <span class="nav-icon">🖼️</span> Ikon Kategori
    </a>
    <a href="home-slides.html" class="nav-link {'active' if active=='home-slides' else ''}">
        <span class="nav-icon">🎠</span> Slide Banner Home
    </a>
    <a href="games.html" class="nav-link {'active' if active=='games' else ''}">
        <span class="nav-icon">🎯</span> Ikon Game &amp; Forum
    </a>

    <div class="sidebar-bottom">
        <div class="admin-mini">
            <div class="avatar">A</div>
            <div>
                <strong>Admin YJ</strong>
                <small>admin@yjstore.com</small>
            </div>
        </div>
        <a href="../home.html" class="nav-link" style="border: 1px solid #2b2b36; justify-content: center; background: #1a1a24;">
            <span>← Kembali ke Toko</span>
        </a>
    </div>
</aside>
"""
