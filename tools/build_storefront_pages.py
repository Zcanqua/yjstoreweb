# -*- coding: utf-8 -*-
import os
import sys

sys.path.append(os.path.dirname(__file__))
from components import get_header, get_footer, get_bottom_nav, get_floating_points, get_cookie_consent

HTML_DIR = r"F:\VSCODE\BELAJAR_LARAVEL\html"

def save(filename, content):
    path = os.path.join(HTML_DIR, filename)
    with open(path, "w", encoding="utf-8") as f:
        f.write(content.strip() + "\n")
    print(f"[OK] Generated: {filename}")

def build_index_and_home():
    # index.html
    save("index.html", """<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0; url=home.html">
    <title>Redirecting to YJ Store...</title>
</head>
<body>
    <p>Mengarahkan ke <a href="home.html">Beranda YJ Store</a>...</p>
</body>
</html>""")

    # home.html
    save("home.html", f"""<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - YJ Store</title>
    <link rel="stylesheet" href="asset/style.css">
    <link rel="stylesheet" href="asset/responsive.css">
</head>
<body class="home-page">
    {get_header('home')}
    {get_floating_points()}

    <!-- NAVBAR ATAS (MOBILE) -->
    <header class="topbar">
        <div class="greeting">
            <p>Selamat datang,</p>
            <h2>User Demo</h2>
        </div>
        <a href="akun.html" class="notification-button profile-button" aria-label="Buka akun">
            <span class="profile-button-initial">U</span>
        </a>
    </header>

    <main class="home-container">
        <!-- KARTU SALDO -->
        <section class="balance-card" style="--home-balance-card-color: #5f6569;">
            <div class="balance-heading">
                <span class="balance-label">Total Saldo</span>
                <span class="status-badge"><span class="status-dot"></span> Akun Terdaftar</span>
            </div>
            <div class="balance-value">
                <h1>Rp. 150.000,00</h1>
                <span class="balance-currency">IDR</span>
            </div>
            <div class="points-info">
                <span>⭐ Point</span>
                <strong>2.500 Poin</strong>
            </div>
            <div class="balance-actions">
                <a href="saldo.html" class="balance-button"><span>＋</span> Isi Saldo</a>
                <a href="transaksi.html" class="balance-button secondary"><span>↗</span> Mutasi</a>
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
            <div class="promo-slider">
                <article class="promo-slide promo-one active">
                    <div class="promo-content">
                        <span class="promo-tag">YJ STORE</span>
                        <h2>Top Up Lebih Mudah!</h2>
                        <p>Lengkapi kebutuhan gaming favoritmu dengan proses cepat dan otomatis.</p>
                        <a class="promo-action" href="game.html">Jelajahi game <span>→</span></a>
                    </div>
                    <div class="promo-art">🎮</div>
                </article>
                <article class="promo-slide promo-two">
                    <div class="promo-content">
                        <span class="promo-tag">PROMO</span>
                        <h2>Waktunya Berburu Promo!</h2>
                        <p>Dapatkan diskon dan voucher poin menarik setiap transaksi.</p>
                        <a class="promo-action" href="game.html">Lihat katalog <span>→</span></a>
                    </div>
                    <div class="promo-art">🎁</div>
                </article>
                <article class="promo-slide promo-three">
                    <div class="promo-content">
                        <span class="promo-tag">LIMITED ITEM</span>
                        <h2>Item Limited Roblox</h2>
                        <p>Jelajahi koleksi item limited Roblox eksklusif dengan harga terbaik.</p>
                        <a class="promo-action" href="limited.html">Jelajahi item <span>→</span></a>
                    </div>
                    <div class="promo-art">💎</div>
                </article>
            </div>
            <div class="slider-dots" aria-label="Navigasi banner">
                <button class="dot active" type="button" aria-label="Banner 1"></button>
                <button class="dot" type="button" aria-label="Banner 2"></button>
                <button class="dot" type="button" aria-label="Banner 3"></button>
            </div>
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
                <a href="game.html" class="category-card">
                    <div class="category-icon game-category-icon" aria-hidden="true"><span>🎮</span></div>
                    <div class="category-info">
                        <h4>Top Up Game</h4>
                        <p>Mobile Legends, Free Fire, Roblox, PUBG</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>
                <a href="ewallet.html" class="category-card">
                    <div class="category-icon wallet-icon" aria-hidden="true"><span>💳</span></div>
                    <div class="category-info">
                        <h4>Top Up E-Wallet</h4>
                        <p>DANA, GoPay, OVO, ShopeePay</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>
                <a href="limited.html" class="category-card">
                    <div class="category-icon limited-icon" aria-hidden="true"><span>💎</span></div>
                    <div class="category-info">
                        <h4>Item Limited Roblox</h4>
                        <p>Koleksi item limited khusus Roblox</p>
                    </div>
                    <span class="category-arrow">›</span>
                </a>
            </div>
        </section>

        <!-- GAME POPULER -->
        <section class="home-services-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">GAME POPULER</span>
                    <h3>Top Up Game</h3>
                </div>
                <a class="muted-text home-service-more" href="game.html">Semua game →</a>
            </div>
            <div class="game-grid home-popular-grid">
                <a href="topup-ml.html" class="game-card">
                    <div class="game-cover"><span class="game-logo-placeholder" aria-hidden="true">ML</span></div>
                    <div class="game-card-info">
                        <h3>Mobile Legends</h3>
                        <p>Top up diamond ML aman &amp; instan</p>
                        <span class="game-card-action">Lihat produk <b>›</b></span>
                    </div>
                </a>
                <a href="topup-ff.html" class="game-card">
                    <div class="game-cover"><span class="game-logo-placeholder" aria-hidden="true">FF</span></div>
                    <div class="game-card-info">
                        <h3>Free Fire</h3>
                        <p>Top up diamond FF instan</p>
                        <span class="game-card-action">Lihat produk <b>›</b></span>
                    </div>
                </a>
                <a href="topup-roblox.html" class="game-card">
                    <div class="game-cover"><span class="game-logo-placeholder" aria-hidden="true">RO</span></div>
                    <div class="game-card-info">
                        <h3>Roblox</h3>
                        <p>Top up Robux via Gamepass &amp; Login</p>
                        <span class="game-card-action">Lihat produk <b>›</b></span>
                    </div>
                </a>
                <a href="topup-game.html" class="game-card">
                    <div class="game-cover"><span class="game-logo-placeholder" aria-hidden="true">PB</span></div>
                    <div class="game-card-info">
                        <h3>PUBG Mobile</h3>
                        <p>Top up Unknown Cash (UC)</p>
                        <span class="game-card-action">Lihat produk <b>›</b></span>
                    </div>
                </a>
                <a href="topup-game.html" class="game-card">
                    <div class="game-cover"><span class="game-logo-placeholder" aria-hidden="true">GI</span></div>
                    <div class="game-card-info">
                        <h3>Genshin Impact</h3>
                        <p>Genesis Crystals &amp; Welkin Moon</p>
                        <span class="game-card-action">Lihat produk <b>›</b></span>
                    </div>
                </a>
            </div>
        </section>

        <!-- E-WALLET -->
        <section class="home-services-section home-ewallet-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">DOMPET DIGITAL</span>
                    <h3>E-Wallet</h3>
                </div>
                <a class="muted-text home-service-more" href="ewallet.html">Top up e-wallet →</a>
            </div>
            <div class="game-grid home-ewallet-grid">
                <a href="ewallet.html" class="game-card home-ewallet-card">
                    <div class="home-ewallet-cover ye-dana"><span>D</span></div>
                    <div class="game-card-info">
                        <h3>DANA</h3>
                        <p>Dompet digital</p>
                        <span class="game-card-action">Top up <b>›</b></span>
                    </div>
                </a>
                <a href="ewallet.html" class="game-card home-ewallet-card">
                    <div class="home-ewallet-cover ye-gopay"><span>G</span></div>
                    <div class="game-card-info">
                        <h3>GoPay</h3>
                        <p>Dompet digital</p>
                        <span class="game-card-action">Top up <b>›</b></span>
                    </div>
                </a>
                <a href="ewallet.html" class="game-card home-ewallet-card">
                    <div class="home-ewallet-cover ye-ovo"><span>O</span></div>
                    <div class="game-card-info">
                        <h3>OVO</h3>
                        <p>Dompet digital</p>
                        <span class="game-card-action">Top up <b>›</b></span>
                    </div>
                </a>
                <a href="ewallet.html" class="game-card home-ewallet-card">
                    <div class="home-ewallet-cover ye-shopee"><span>S</span></div>
                    <div class="game-card-info">
                        <h3>ShopeePay</h3>
                        <p>Dompet digital</p>
                        <span class="game-card-action">Top up <b>›</b></span>
                    </div>
                </a>
            </div>
        </section>

        <!-- BANTUAN PELANGGAN -->
        <section class="help-card">
            <div class="help-icon">💬</div>
            <div class="help-content">
                <h3>Butuh Bantuan?</h3>
                <p>Hubungi customer service kami yang siap membantu 24/7.</p>
            </div>
            <a href="chat.html" class="help-button">Hubungi Admin</a>
        </section>
    </main>

    {get_footer()}
    {get_bottom_nav('home')}

    <!-- JAVASCRIPT BANNER OTOMATIS -->
    <script>
        const slides = document.querySelectorAll('.promo-slide');
        const dots = document.querySelectorAll('.slider-dots .dot');
        let currentSlide = 0;
        let sliderTimer;

        function showSlide(index, direction = (index > currentSlide ? 1 : -1)) {{
            if (index === currentSlide || !slides[index]) return;
            const previousSlide = slides[currentSlide];
            const nextSlide = slides[index];

            previousSlide.classList.remove('active');
            previousSlide.classList.add(direction > 0 ? 'is-leaving-previous' : 'is-leaving-next');
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add(direction > 0 ? 'is-entering-next' : 'is-entering-previous');
            nextSlide.offsetWidth;
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add('active');

            dots.forEach((dot, i) => {{
                dot.classList.toggle('active', i === index);
            }});

            currentSlide = index;
            window.setTimeout(() => {{
                previousSlide.classList.remove('is-leaving-next', 'is-leaving-previous');
            }}, 500);
        }}

        function startSlider() {{
            clearInterval(sliderTimer);
            if (slides.length < 2) return;
            sliderTimer = setInterval(() => {{
                showSlide((currentSlide + 1) % slides.length, 1);
            }}, 4000);
        }}

        dots.forEach((dot, index) => {{
            dot.addEventListener('click', () => {{
                showSlide(index);
                startSlider();
            }});
        }});

        if (slides.length > 0) {{
            showSlide(0);
            startSlider();
        }}
    </script>
    {get_cookie_consent()}
</body>
</html>""")

if __name__ == "__main__":
    build_index_and_home()
