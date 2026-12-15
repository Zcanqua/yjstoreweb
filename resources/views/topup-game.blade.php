<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $productType === 'limited' ? 'Item Limited Roblox' : 'Top Up ' . $game->name }} - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .catalog-topup { width: min(94%, 920px); margin: 20px auto 110px; }
        .catalog-topup-page .game-header { border-color:transparent; background-image:linear-gradient(rgba(18,0,0,.18),rgba(18,0,0,.18)),url("{{ asset('asset/topup-header-bg.jpg') }}"); background-position:center 26%; background-size:cover; background-repeat:no-repeat; }
        .catalog-topup-page .game-header :is(h1,p,.game-back) { color:#fff !important; text-shadow:0 1px 3px rgba(0,0,0,.55); }
        .catalog-topup-head { display:flex; align-items:center; gap:16px; padding:22px; border-radius:18px; background:white; box-shadow:0 6px 24px #2024310a; }
        .catalog-game-logo { width:68px; height:68px; flex:none; object-fit:cover; border-radius:17px; background:#fff0f1; }
        .catalog-logo-fallback { display:grid; place-items:center; color:#c7192b; font-size:22px; font-weight:800; }
        .catalog-topup-head h1 { margin:0; font-size:22px; }
        .catalog-topup-head p { margin:5px 0 0; color:#818898; font-size:13px; }
        .catalog-step { margin-top:16px; padding:22px; border:1px solid #eceef2; border-radius:16px; background:white; }
        .catalog-step h2 { margin:0 0 7px; font-size:17px; }
        .catalog-step > p { margin:0 0 17px; color:#818898; font-size:12px; }
        .catalog-field { display:grid; gap:7px; margin-top:14px; }
        .catalog-field label { font-size:12px; font-weight:700; }
        .catalog-field input { width:100%; min-height:44px; padding:10px 12px; border:1px solid #dfe3eb; border-radius:10px; font:inherit; }
        .catalog-products { display:grid; grid-template-columns:repeat(auto-fill,minmax(170px,1fr)); gap:11px; }
        .catalog-product { display:grid; gap:7px; padding:11px; border:1px solid #e6e8ee; border-radius:12px; background:white; text-align:left; cursor:pointer; }
        .catalog-product.selected { border-color:#e32636; box-shadow:0 0 0 2px #e326361c; }
        .catalog-product img { width:100%; height:86px; object-fit:cover; border-radius:8px; background:#f7f8fb; }
        .catalog-product strong { font-size:13px; }
        .catalog-product small { color:#818898; }
        .catalog-product b { color:#c7192b; font-size:13px; }
        .catalog-payment { display:grid; gap:10px; }
        .catalog-payment label { display:flex; align-items:center; gap:10px; padding:12px; border:1px solid #eceef2; border-radius:10px; font-size:13px; }
        .catalog-summary { display:grid; gap:9px; margin-top:16px; font-size:13px; }
        .catalog-summary div { display:flex; justify-content:space-between; gap:16px; }
        .catalog-buy { width:100%; margin-top:16px; padding:14px; border:0; border-radius:11px; color:white; background:#e32636; font-weight:800; cursor:pointer; }
        .catalog-error { margin:14px 0; padding:12px; border-radius:10px; color:#991b1b; background:#fee2e2; }
        .catalog-notice { margin-top:12px; color:#818898; font-size:11px; line-height:1.6; }
        body:not(.auth-page) .catalog-topup :is(h1, h2, h3, p, small, label, span, strong, li, del, b) { color:#111827 !important; text-shadow:none; }
        @media(max-width:520px){.catalog-topup{width:94%;}.catalog-step{padding:16px;}.catalog-topup-head{padding:16px;}.catalog-game-logo{width:54px;height:54px;}}
    </style>
</head>
<body class="catalog-topup-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
<header class="game-header">
    <div class="game-header-top">
        <a href="{{ $productType === 'limited' ? route('limited') : route('game') }}" class="game-back">‹</a>
        <div><h1>{{ $productType === 'limited' ? 'Item Limited Roblox' : 'Top Up ' . $game->name }}</h1></div>
    </div>
</header>

<main class="catalog-topup">
    @if (session('success'))
        <div class="home-flash">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="catalog-error" role="alert">
            <strong>Pesanan belum berhasil dibuat:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="catalog-topup-head">
        @if ($game->logo_path)
            <img class="catalog-game-logo" src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="Logo {{ $game->name }}">
        @else
            <div class="catalog-game-logo catalog-logo-fallback" aria-hidden="true">{{ strtoupper(substr($game->name, 0, 2)) }}</div>
        @endif
        <div><h1>{{ $productType === 'limited' ? 'Item Limited Roblox' : $game->name }}</h1><p>{{ $productType === 'limited' ? 'Koleksi item limited khusus Roblox.' : $game->description . ' · Pembayaran aman melalui YJ Store.' }}</p></div>
    </section>

    <form method="POST" action="{{ route('checkout.preview') }}" id="catalog-checkout">
        @csrf
        <input type="hidden" name="game_slug" value="{{ $game->slug }}">
        <input type="hidden" name="product_type" value="{{ $productType }}">
        <input type="hidden" name="product_id" id="catalog-product-id" value="{{ old('product_id', request()->query('product_id')) }}">

        <section class="catalog-step">
            <h2>1. Data akun game</h2>
            <p>Periksa data sebelum membuat pesanan. Kami tidak akan meminta password akun game.</p>
            <div class="catalog-field">
                <label for="player-id">{{ $game->player_id_label }}</label>
                <input id="player-id" name="player_id" value="{{ old('player_id') }}" maxlength="80" autocomplete="off" required>
            </div>
            @if ($game->secondary_id_label)
                <div class="catalog-field">
                    <label for="secondary-id">{{ $game->secondary_id_label }}</label>
                    @if ($game->slug === 'genshin-impact')
                        <select id="secondary-id" name="secondary_id" required>
                            <option value="">Pilih server</option>
                            @foreach (['Asia', 'America', 'Europe', 'TW, HK, MO'] as $server)
                                <option value="{{ $server }}" {{ old('secondary_id') === $server ? 'selected' : '' }}>{{ $server }}</option>
                            @endforeach
                        </select>
                    @else
                        <input id="secondary-id" name="secondary_id" value="{{ old('secondary_id') }}" maxlength="80" autocomplete="off" required>
                    @endif
                </div>
            @endif
        </section>

        <section class="catalog-step">
            <h2>2. Pilih {{ $productType === 'limited' ? 'item' : 'paket' }}</h2>
            <p>Harga dan nama produk diambil dari katalog yang dikelola admin.</p>
            @if ($products->isEmpty())
                <p>Belum ada produk aktif untuk {{ $game->name }}. Silakan hubungi admin.</p>
            @else
                <div class="catalog-products">
                    @foreach ($products as $product)
                        <button class="catalog-product {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}" type="button" data-id="{{ $product->id }}" data-name="{{ $product->product_name }}" data-price="{{ $product->price }}">
                            @if ($product->image)
                                <img src="{{ Storage::disk('public')->url($product->image) }}" alt="{{ $product->product_name }}">
                            @else
                                <span class="catalog-product-placeholder">Produk {{ $game->name }}</span>
                            @endif
                            <strong>{{ $product->product_name }}</strong>
                            @if ($product->product_detail)<small>{{ $product->product_detail }}</small>@endif
                            <b>Rp{{ number_format($product->price, 0, ',', '.') }}</b>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="catalog-step">
            <h2>3. Metode pembayaran</h2>
            @if ($game->slug === 'roblox')
                <p>Gunakan username Roblox yang tepat. Jangan pernah mengirim password atau kode keamanan Roblox.</p>
            @endif
            <div class="catalog-payment">
                <label><input type="radio" name="payment_method" value="Saldo YJ Store" {{ old('payment_method') === 'Saldo YJ Store' ? 'checked' : '' }}> Saldo YJ Store — Rp{{ number_format(auth()->user()->balance, 0, ',', '.') }}</label>
                @if (config('services.midtrans.server_key'))
                    <label><input type="radio" name="payment_method" value="Midtrans" {{ old('payment_method') === 'Midtrans' ? 'checked' : '' }}> Pembayaran online — E-Wallet, QRIS, atau M-Banking</label>
                @else
                    <p class="catalog-notice">Pembayaran gateway belum aktif. Admin perlu memasukkan MIDTRANS_SERVER_KEY di .env dan mengatur notifikasi Midtrans sebelum metode ini tersedia.</p>
                @endif
            </div>
        </section>

        <section class="catalog-step">
            <h2>Ringkasan pesanan</h2>
            <div class="catalog-summary">
                <div><span>Produk</span><strong id="summary-name">Belum dipilih</strong></div>
                <div><span>Total</span><strong id="summary-price">Rp0</strong></div>
            </div>
        </section>
        <button class="catalog-buy" type="submit" {{ $products->isEmpty() ? 'disabled' : '' }}>Buat Pesanan</button>
    </form>
</main>
<script>
(() => {
    const buttons = [...document.querySelectorAll('.catalog-product')];
    const productId = document.getElementById('catalog-product-id');
    const name = document.getElementById('summary-name');
    const price = document.getElementById('summary-price');
    const paymentInputs = document.querySelectorAll('[name="payment_method"]');

    function select(button) {
        buttons.forEach(item => item.classList.toggle('selected', item === button));
        productId.value = button.dataset.id;
        name.textContent = button.dataset.name;
        price.textContent = 'Rp' + Number(button.dataset.price).toLocaleString('id-ID');
    }

    const oldChoice = buttons.find(button => button.dataset.id === productId.value);
    if (oldChoice) select(oldChoice);
    buttons.forEach(button => button.addEventListener('click', () => select(button)));

    document.getElementById('catalog-checkout').addEventListener('submit', event => {
        if (!productId.value) {
            event.preventDefault();
            alert('Silakan pilih produk terlebih dahulu.');
        }
    });
})();
</script>
    @include('partials.cookie-consent')

</body>
</html>
