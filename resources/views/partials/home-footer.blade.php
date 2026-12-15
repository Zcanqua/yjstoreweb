<footer class="home-footer">
    <section class="home-footer-brand">
        <h2>YJ Store</h2>
        <p>Tempat top up game dan layanan digital dengan proses praktis dan aman.</p>
    </section>
    <nav class="home-footer-links" aria-label="Sitemap">
        <h2>Sitemap</h2>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
        <a href="{{ route('game') }}">Daftar Game</a>
    </nav>
    <nav class="home-footer-links" aria-label="Akses cepat">
        <h2>Akses Cepat</h2>
        <a href="{{ route('login') }}">Masuk</a>
        <a href="{{ route('register') }}">Daftar</a>
        <a href="{{ route('password.otp.show') }}">Lupa Password</a>
    </nav>
    <nav class="home-footer-links" aria-label="Layanan">
        <h2>Layanan</h2>
        <a href="{{ route('game') }}">Top Up Game</a>
        <a href="{{ route('ewallet') }}">Top Up E-Wallet</a>
        <a href="{{ route('chat') }}">Customer Support</a>
    </nav>
    <div class="home-footer-bottom">© {{ date('Y') }} YJ Store. Semua hak dilindungi.</div>
</footer>
