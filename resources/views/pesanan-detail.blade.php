<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .detail-container {
            max-width: 650px;
            margin: 40px auto;
            padding: 24px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row span:first-child { color: #666; }
        .detail-row strong { text-align: right; overflow-wrap: anywhere; }
        .status { color: #b91c1c; text-transform: uppercase; }
        .back-link {
            display: inline-block;
            margin-top: 22px;
            color: #b91c1c;
            text-decoration: none;
            font-weight: bold;
        }
        .points-overlay { position:fixed; inset:0; z-index:20; display:grid; place-items:center; padding:20px; background:rgba(16,18,30,.68); backdrop-filter:blur(7px); animation:points-fade-in .35s ease both; }
        .points-modal { position:relative; overflow:hidden; width:min(100%,420px); padding:34px 26px 28px; border:1px solid #ffffffb8; border-radius:26px; background:linear-gradient(145deg,#fff 15%,#fff5f5 100%); box-shadow:0 28px 90px #07091466; text-align:center; animation:points-pop .65s cubic-bezier(.16,1.3,.35,1) both; }
        .points-modal::before,.points-modal::after { position:absolute; width:180px; height:180px; border-radius:50%; background:#ffdf8366; content:""; filter:blur(3px); pointer-events:none; }
        .points-modal::before { top:-110px; left:-80px; }
        .points-modal::after { right:-90px; bottom:-130px; background:#ffb8c866; }
        .points-medal { position:relative; display:grid; width:82px; height:82px; margin:0 auto 17px; place-items:center; border:5px solid #fff; border-radius:50%; background:linear-gradient(145deg,#ffd86b,#f5a623); box-shadow:0 9px 24px #e6a51a55, inset 0 2px 6px #ffffffb3; font-size:42px; animation:points-medal .9s .2s ease both; }
        .points-modal h2 { position:relative; margin:0 0 8px; color:#25283a; font-size:25px; }
        .points-modal p { position:relative; margin:0; color:#6c7180; font-size:14px; line-height:1.55; }
        .points-value { position:relative; display:block; margin:15px 0; color:#d62036; font-size:46px; font-weight:900; letter-spacing:-2px; text-shadow:0 4px 18px #ee536333; }
        .points-close { position:relative; width:100%; min-height:46px; margin-top:11px; border:0; border-radius:13px; background:linear-gradient(100deg,#f04452,#c7192b); color:#fff; font:inherit; font-weight:800; cursor:pointer; box-shadow:0 8px 18px #c7192b33; }
        .points-confetti { position:absolute; inset:0; overflow:hidden; pointer-events:none; }
        .points-confetti i { position:absolute; top:-15px; left:var(--left); width:8px; height:13px; border-radius:2px; background:var(--color); animation:confetti-fall var(--duration) var(--delay) ease-in forwards; }
        .payment-waiting { margin-top:14px; padding:12px 14px; border-radius:11px; background:#fff7e6; color:#815b11; font-size:13px; line-height:1.5; }
        @keyframes points-fade-in { from { opacity:0 } to { opacity:1 } }
        @keyframes points-pop { from { opacity:0; transform:translateY(22px) scale(.82) } to { opacity:1; transform:translateY(0) scale(1) } }
        @keyframes points-medal { 0% { transform:rotate(-25deg) scale(.3) } 70% { transform:rotate(12deg) scale(1.13) } 100% { transform:rotate(0) scale(1) } }
        @keyframes confetti-fall { to { transform:translate3d(var(--drift),110vh,0) rotate(760deg); opacity:.2 } }
        @media(prefers-reduced-motion:reduce) { .points-overlay,.points-modal,.points-medal,.points-confetti i { animation-duration:.01ms !important; animation-delay:0ms !important; } }
    </style>
</head>
<body>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
    <main class="detail-container">
        <h1>Detail Pesanan</h1>
        <p>Informasi transaksi YJ Store</p>

        <div class="detail-row">
            <span>Nomor Pesanan</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        <div class="detail-row">
            <span>Game</span>
            <strong>{{ $order->game_name }}</strong>
        </div>

        <div class="detail-row">
            <span>Paket</span>
            <strong>{{ $order->product_name }}</strong>
        </div>

        <div class="detail-row">
            <span>Detail Akun</span>
            <strong>{{ $order->product_detail }}</strong>
        </div>

        @if (($order->discount_amount ?? 0) > 0)
            <div class="detail-row">
                <span>Subtotal</span>
                <strong>Rp{{ number_format($order->subtotal ?? $order->price, 0, ',', '.') }}</strong>
            </div>
            <div class="detail-row">
                <span>Voucher {{ $order->voucher_code }}</span>
                <strong>− Rp{{ number_format($order->discount_amount, 0, ',', '.') }}</strong>
            </div>
        @endif
        <div class="detail-row">
            <span>Total Harga</span>
            <strong>Rp{{ number_format($order->price, 0, ',', '.') }}</strong>
        </div>

        <div class="detail-row">
            <span>Metode Pembayaran</span>
            <strong>{{ $order->payment_method }}</strong>
        </div>

        <div class="detail-row">
            <span>Status</span>
            <strong class="status">{{ $order->status }}</strong>
        </div>

        @if ($order->status === 'pending')
            <p class="payment-waiting" id="payment-waiting" role="status">
                Pembayaran sedang diverifikasi. Halaman akan diperbarui otomatis setelah pembayaran berhasil.
            </p>
        @endif

        @if ($order->game_name === 'E-Wallet')
            <div class="detail-row">
                <span>Status pengiriman saldo</span>
                <strong>{{ $order->fulfillment_status === 'completed' ? 'Sudah diproses admin' : 'Menunggu admin memproses setelah pembayaran terverifikasi' }}</strong>
            </div>
        @endif

        @if ($order->status === 'pending' && $order->payment_url)
            <div class="detail-row">
                <span>Pembayaran</span>
                <strong><a href="{{ $order->payment_url }}" rel="noopener noreferrer">Lanjutkan pembayaran Midtrans</a></strong>
            </div>
        @endif

        <div class="detail-row">
            <span>Tanggal Pesanan</span>
            <strong>{{ $order->created_at->format('d-m-Y H:i') }}</strong>
        </div>

        <a class="back-link" href="{{ route('transaksi') }}">
            ← Kembali ke Riwayat Transaksi
        </a>
    </main>
    @if (session()->has('order_points_earned'))
        <div class="points-overlay" id="points-overlay" role="dialog" aria-modal="true" aria-labelledby="points-title">
            <div class="points-modal">
                <div class="points-confetti" id="points-confetti" aria-hidden="true"></div>
                <div class="points-medal" aria-hidden="true">⭐</div>
                <h2 id="points-title">Pesanan berhasil!</h2>
                @if ((int) session('order_points_earned') > 0)
                    <p>Poin sudah ditambahkan ke akunmu.</p>
                    <strong class="points-value">+{{ number_format((int) session('order_points_earned')) }}</strong>
                    <p>Poin reward berhasil kamu dapatkan.</p>
                @else
                    <p>Pesananmu berhasil dikonfirmasi.</p>
                    <strong class="points-value">+0</strong>
                    <p>Belum ada poin reward untuk nominal transaksi ini.</p>
                @endif
                <button class="points-close" type="button" id="points-close">Lanjutkan</button>
            </div>
        </div>
    @endif
    @if ($order->status === 'pending' && request()->boolean('payment_return'))
        <script>
            window.setTimeout(() => window.location.reload(), 5000);
        </script>
    @endif
    @if (session()->has('order_points_earned'))
        <script>
            (() => {
                const overlay = document.getElementById('points-overlay');
                const closeButton = document.getElementById('points-close');
                const confetti = document.getElementById('points-confetti');
                const colors = ['#f04452', '#ffc857', '#49c6a5', '#7b8cff', '#e879f9'];

                for (let index = 0; index < 38; index++) {
                    const piece = document.createElement('i');
                    piece.style.setProperty('--left', `${Math.random() * 100}%`);
                    piece.style.setProperty('--color', colors[index % colors.length]);
                    piece.style.setProperty('--duration', `${2.1 + Math.random() * 1.8}s`);
                    piece.style.setProperty('--delay', `${Math.random() * 0.8}s`);
                    piece.style.setProperty('--drift', `${Math.random() * 140 - 70}px`);
                    confetti.appendChild(piece);
                }

                const close = () => overlay.remove();
                closeButton.addEventListener('click', close);
                overlay.addEventListener('click', event => {
                    if (event.target === overlay) close();
                });
                document.addEventListener('keydown', event => {
                    if (event.key === 'Escape') close();
                }, { once: true });
                closeButton.focus();
            })();
        </script>
    @endif
    @include('partials.cookie-consent')

</body>
</html>