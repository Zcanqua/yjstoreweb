<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tukar Poin - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .voucher-page { width:min(100% - 30px,900px); margin:0 auto; padding:24px 0 120px; }
        .voucher-hero { position:relative; overflow:hidden; padding:30px; border-radius:22px; background:linear-gradient(120deg,#75131f,#d8263a 58%,#f05b62); color:#fff; box-shadow:0 15px 34px #ac172b2b; }
        .voucher-hero:after { position:absolute; top:-90px; right:-45px; width:260px; height:260px; border:1px solid #ffffff27; border-radius:50%; box-shadow:0 0 0 28px #ffffff0a,0 0 0 58px #ffffff08; content:""; }
        .voucher-back { display:inline-block; margin-bottom:18px; color:#ffe2e5; text-decoration:none; font-size:13px; font-weight:700; }
        .voucher-hero h1 { position:relative; z-index:1; margin:0 0 8px; font-size:clamp(25px,5vw,34px); letter-spacing:-.04em; }
        .voucher-hero p { position:relative; z-index:1; max-width:540px; margin:0; color:#ffe8ea; font-size:13px; line-height:1.6; }
        .voucher-points { position:relative; z-index:1; display:inline-flex; align-items:center; gap:9px; margin-top:21px; padding:10px 15px; border:1px solid #ffffff4d; border-radius:999px; background:#ffffff19; font-size:13px; font-weight:800; }
        .voucher-section-title { display:flex; align-items:flex-end; justify-content:space-between; gap:14px; margin:28px 2px 13px; }
        .voucher-section-title h2 { margin:0; font-size:19px; }
        .voucher-section-title p { margin:5px 0 0; color:#747d8e; font-size:12px; }
        .voucher-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:13px; }
        .voucher-card { display:flex; flex-direction:column; padding:18px; border:1px solid #e8ebf1; border-radius:17px; background:#fff; box-shadow:0 7px 22px #20243108; }
        .voucher-card-top { display:flex; align-items:flex-start; justify-content:space-between; gap:10px; }
        .voucher-name { margin:0; font-size:15px; }
        .voucher-discount { margin:10px 0 0; color:#c7192b; font-size:25px; font-weight:900; letter-spacing:-.04em; }
        .voucher-details { display:grid; gap:7px; margin:13px 0 17px; color:#6f7889; font-size:12px; }
        .voucher-details span { display:flex; justify-content:space-between; gap:10px; }
        .voucher-details strong { color:#343d50; }
        .voucher-redeem { min-height:42px; margin-top:auto; border:0; border-radius:10px; background:linear-gradient(100deg,#ef4654,#c7192b); color:white; font:inherit; font-size:12px; font-weight:800; cursor:pointer; }
        .voucher-redeem:disabled { background:#e9ebf0; color:#9aa1ae; cursor:not-allowed; box-shadow:none; }
        .voucher-flash,.voucher-error { margin:15px 0; padding:13px 15px; border-radius:12px; font-size:13px; line-height:1.5; }
        .voucher-flash { border:1px solid #ccebd8; background:#f0fbf4; color:#17663a; }
        .voucher-error { border:1px solid #f4d0d2; background:#fff5f5; color:#9a2630; }
        .voucher-list { display:grid; gap:10px; }
        .voucher-owned { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:15px 17px; border:1px solid #e8ebf1; border-radius:14px; background:white; }
        .voucher-owned h3 { margin:0 0 5px; font-size:14px; }
        .voucher-owned p { margin:0; color:#778194; font-size:12px; line-height:1.6; }
        .voucher-code { flex:0 0 auto; padding:9px 11px; border:1px dashed #e2a2a9; border-radius:9px; background:#fff7f8; color:#bd172a; font-family:monospace; font-size:13px; font-weight:800; letter-spacing:.04em; }
        .voucher-state { color:#687386; font-size:11px; text-align:right; }
        @media(max-width:600px) { .voucher-grid { grid-template-columns:1fr; } .voucher-hero { padding:24px 21px; } .voucher-owned { align-items:flex-start; flex-direction:column; gap:10px; } .voucher-state { text-align:left; } }
    </style>
    @vite(['resources/css/app.css'])
</head>
<body class="account-page">
    @include('partials.desktop-store-header')
    <main class="voucher-page">
        <section class="voucher-hero">
            <a class="voucher-back" href="{{ route('akun') }}">← Kembali ke Akun</a>
            <h1>Tukar poin, hemat belanja</h1>
            <p>Kumpulkan poin dari transaksi berhasil dan tukarkan menjadi voucher potongan harga untuk pesanan game kamu.</p>
            <div class="voucher-points"><span aria-hidden="true">⭐</span>{{ number_format(auth()->user()->points) }} poin tersedia</div>
        </section>

        @if (session('success'))
            <div class="voucher-flash" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="voucher-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="voucher-section-title">
            <div><h2>Voucher tersedia</h2><p>Pilih voucher sesuai kebutuhan belanjamu.</p></div>
        </div>
        <section class="voucher-grid" aria-label="Daftar voucher yang bisa ditukar">
            @foreach ($vouchers as $index => $voucher)
                <article class="voucher-card">
                    <div class="voucher-card-top">
                        <h3 class="voucher-name">{{ $voucher['name'] }}</h3>
                        <span aria-hidden="true">🎟️</span>
                    </div>
                    <p class="voucher-discount">Rp{{ number_format($voucher['discount'], 0, ',', '.') }}</p>
                    <div class="voucher-details">
                        <span>Harga tukar <strong>{{ number_format($voucher['points']) }} poin</strong></span>
                        <span>Minimal belanja <strong>Rp{{ number_format($voucher['minimum'], 0, ',', '.') }}</strong></span>
                    </div>
                    <form action="{{ route('points.vouchers.redeem') }}" method="POST">
                        @csrf
                        <input type="hidden" name="voucher" value="{{ $index }}">
                        <button class="voucher-redeem" type="submit" @disabled(auth()->user()->points < $voucher['points'])>
                            {{ auth()->user()->points >= $voucher['points'] ? 'Tukar ' . number_format($voucher['points']) . ' poin' : 'Poin belum cukup' }}
                        </button>
                    </form>
                </article>
            @endforeach
        </section>

        <div class="voucher-section-title">
            <div><h2>Voucher saya</h2><p>Gunakan kode di checkout. Voucher hanya berlaku satu kali.</p></div>
        </div>
        @if ($userVouchers->isEmpty())
            <div class="voucher-owned"><p>Belum ada voucher. Tukarkan poin untuk mendapatkan voucher pertamamu.</p></div>
        @else
            <section class="voucher-list" aria-label="Voucher milik pengguna">
                @foreach ($userVouchers as $userVoucher)
                    <article class="voucher-owned">
                        <div>
                            <h3>{{ $userVoucher->name }} · Potongan Rp{{ number_format($userVoucher->discount_amount, 0, ',', '.') }}</h3>
                            <p>Minimal belanja Rp{{ number_format($userVoucher->minimum_purchase, 0, ',', '.') }} · {{ number_format($userVoucher->points_cost) }} poin</p>
                            <div class="voucher-code" style="margin-top:9px">{{ $userVoucher->code }}</div>
                        </div>
                        <div class="voucher-state">
                            @if ($userVoucher->redeemed_at)
                                Digunakan {{ $userVoucher->redeemed_at->format('d-m-Y') }}
                            @elseif ($userVoucher->order_id)
                                Menunggu pembayaran
                            @else
                                Siap digunakan
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </main>
    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">⌂</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Home</small>
        </a>
        <a href="{{ route('transaksi') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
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
        <a href="{{ route('akun') }}" class="nav-item active" aria-current="page">
            <span class="nav-icon text-[23px] leading-[1.2]">♙</span>
            <small>Akun</small>
        </a>
    </nav>
    @include('partials.cookie-consent')

</body>
</html>
