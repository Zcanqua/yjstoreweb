
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Top Up E-Wallet - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body class="ye-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

<div class="ye-container">
    <header class="ye-header">
        <a href="/" class="ye-back">←</a>
        <div>
            <h1>Top Up E-Wallet</h1>
            <p>Isi saldo digital dengan mudah</p>
        </div>
    </header>

    <div class="ye-layout">
        <main>
            @if ($errors->any())
                <div class="ye-card" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <form action="{{ route('ewallet.checkout.preview') }}" method="POST" id="ewallet-topup-form">
                @csrf
                <input type="hidden" name="wallet_name" id="ye-wallet-name" value="DANA">
                <input type="hidden" name="amount" id="ye-amount">
            <section class="ye-card">
                <div class="ye-section-title">
                    <div>
                        <h2>Pilih E-Wallet</h2>
                        <p>Pilih layanan tujuan top up.</p>
                    </div>
                </div>

                <div class="ye-wallets">
                    <button type="button" class="ye-wallet active" data-wallet="DANA" data-logo-url="{{ $pageAppearance->get('ewallet_dana_logo') ? Storage::disk('public')->url($pageAppearance->get('ewallet_dana_logo')) : '' }}">
                        <span class="ye-wallet-logo ye-dana">
                            @if ($pageAppearance->get('ewallet_dana_logo'))
                                <img src="{{ Storage::disk('public')->url($pageAppearance->get('ewallet_dana_logo')) }}" alt="">
                            @else
                                D
                            @endif
                        </span>
                        <strong>DANA</strong>
                    </button>
                    <button type="button" class="ye-wallet" data-wallet="GoPay" data-logo-url="{{ $pageAppearance->get('ewallet_gopay_logo') ? Storage::disk('public')->url($pageAppearance->get('ewallet_gopay_logo')) : '' }}">
                        <span class="ye-wallet-logo ye-gopay">
                            @if ($pageAppearance->get('ewallet_gopay_logo'))
                                <img src="{{ Storage::disk('public')->url($pageAppearance->get('ewallet_gopay_logo')) }}" alt="">
                            @else
                                G
                            @endif
                        </span>
                        <strong>GoPay</strong>
                    </button>
                    <button type="button" class="ye-wallet" data-wallet="OVO" data-logo-url="{{ $pageAppearance->get('ewallet_ovo_logo') ? Storage::disk('public')->url($pageAppearance->get('ewallet_ovo_logo')) : '' }}">
                        <span class="ye-wallet-logo ye-ovo">
                            @if ($pageAppearance->get('ewallet_ovo_logo'))
                                <img src="{{ Storage::disk('public')->url($pageAppearance->get('ewallet_ovo_logo')) }}" alt="">
                            @else
                                O
                            @endif
                        </span>
                        <strong>OVO</strong>
                    </button>
                    <button type="button" class="ye-wallet" data-wallet="ShopeePay" data-logo-url="{{ $pageAppearance->get('ewallet_shopeepay_logo') ? Storage::disk('public')->url($pageAppearance->get('ewallet_shopeepay_logo')) : '' }}">
                        <span class="ye-wallet-logo ye-shopee">
                            @if ($pageAppearance->get('ewallet_shopeepay_logo'))
                                <img src="{{ Storage::disk('public')->url($pageAppearance->get('ewallet_shopeepay_logo')) }}" alt="">
                            @else
                                S
                            @endif
                        </span>
                        <strong>ShopeePay</strong>
                    </button>
                </div>
            </section>

            <section class="ye-card">
                <div class="ye-section-title">
                    <div>
                        <h2>Detail Tujuan</h2>
                    </div>
                </div>

                <label class="ye-label" for="ye-phone">Nomor HP terdaftar</label>
                <input
                    class="ye-input"
                    id="ye-phone"
                    name="phone"
                    type="tel"
                    inputmode="numeric"
                    placeholder="Contoh: 08xxxxxxxxxx"
                    autocomplete="tel"
                    maxlength="13"
                    required
                >
                <p class="ye-hint">Pastikan nomor tujuan benar sebelum melanjutkan.</p>
            </section>

            <section class="ye-card">
                <div class="ye-section-title">
                    <div>
                        <h2>Pilih Nominal</h2>
                    </div>
                </div>

                <div class="ye-nominals">
                    <button type="button" class="ye-nominal" data-amount="10000">
                        <strong>Rp10.000</strong><small>Nominal top up</small>
                    </button>
                    <button type="button" class="ye-nominal" data-amount="20000">
                        <strong>Rp20.000</strong><small>Nominal top up</small>
                    </button>
                    <button type="button" class="ye-nominal" data-amount="50000">
                        <strong>Rp50.000</strong><small>Nominal top up</small>
                    </button>
                    <button type="button" class="ye-nominal" data-amount="100000">
                        <strong>Rp100.000</strong><small>Nominal top up</small>
                    </button>
                    <button type="button" class="ye-nominal" data-amount="200000">
                        <strong>Rp200.000</strong><small>Nominal top up</small>
                    </button>
                    <button type="button" class="ye-nominal" data-amount="500000">
                        <strong>Rp500.000</strong><small>Nominal top up</small>
                    </button>
                </div>

                <label class="ye-label" for="ye-custom">Atau masukkan nominal sendiri</label>
                <input
                    class="ye-input"
                    id="ye-custom"
                    type="number"
                    min="1000"
                    max="1000000"
                    step="1000"
                    placeholder="Minimal Rp1.000"
                >
            </section>

            <section class="ye-card">
                <div class="ye-section-title">
                    <div>
                        <h2>Metode Pembayaran</h2>
                        <p>Metode pembayaran dipilih pada halaman checkout berikutnya.</p>
                    </div>
                </div>

                <div class="ye-payment-list">
                    <p class="ye-hint">Pada checkout tersedia E-Wallet (GoPay/ShopeePay), QRIS, dan M-Banking / transfer bank melalui Midtrans.</p>
                </div>
            </section>
            </form>
        </main>

        <aside class="ye-card ye-summary">
            <h2>Ringkasan Pesanan</h2>
            <p class="ye-summary-caption">Periksa kembali detail top up kamu.</p>

            <div class="ye-summary-wallet">
                <span
                    id="ye-summary-logo"
                    class="ye-wallet-logo ye-dana"
                    data-logo-url="{{ $pageAppearance->get('ewallet_dana_logo') ? Storage::disk('public')->url($pageAppearance->get('ewallet_dana_logo')) : '' }}"
                >
                    @if ($pageAppearance->get('ewallet_dana_logo'))
                        <img src="{{ Storage::disk('public')->url($pageAppearance->get('ewallet_dana_logo')) }}" alt="">
                    @else
                        D
                    @endif
                </span>
                <div>
                    <strong id="ye-summary-wallet">DANA</strong>
                    <small>Top Up E-Wallet</small>
                </div>
            </div>

            <div class="ye-summary-row">
                <span>Nomor tujuan</span>
                <strong id="ye-summary-phone">Belum diisi</strong>
            </div>
            <div class="ye-summary-row">
                <span>Nominal</span>
                <strong id="ye-summary-amount">Rp0</strong>
            </div>
            <div class="ye-summary-row">
                <span>Biaya layanan</span>
                <strong id="ye-summary-fee">Rp0</strong>
            </div>
            <div class="ye-summary-row">
                <span>Pembayaran</span>
                <strong id="ye-summary-payment">Dipilih di checkout</strong>
            </div>

            <div class="ye-summary-total">
                <span>Total pembayaran</span>
                <strong id="ye-summary-total">Rp0</strong>
            </div>

            <button type="submit" class="ye-submit" id="ye-submit" form="ewallet-topup-form" {{ $midtransConfigured ? '' : 'disabled' }}>
                Lanjut ke Checkout
            </button>

            <p class="ye-demo-note">
                @if ($midtransConfigured)
                    Setelah pembayaran berhasil, admin akan memproses pengiriman saldo secara manual.
                @else
                    Pembayaran belum aktif. Admin perlu mengatur kredensial Midtrans sebelum pesanan dapat dibuat.
                @endif
            </p>
        </aside>
    </div>
</div>

<nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">⌂</span><small class="text-[10px] max-[360px]:text-[9px]">Home</small></a>
    <a href="{{ route('transaksi') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">▤</span><small class="text-[10px] max-[360px]:text-[9px]">Transaksi</small></a>
    <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">💬</span><small class="text-[10px] max-[360px]:text-[9px]">Forum</small></a>
    <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♧</span><small class="text-[10px] max-[360px]:text-[9px]">CS</small></a>
    <a href="{{ route('akun') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♙</span><small class="text-[10px] max-[360px]:text-[9px]">Akun</small></a>
</nav>

<script>
(() => {
    const walletButtons = [...document.querySelectorAll('.ye-wallet')];
    const nominalButtons = [...document.querySelectorAll('.ye-nominal')];
    const customInput = document.getElementById('ye-custom');
    const phoneInput = document.getElementById('ye-phone');
    const walletNameInput = document.getElementById('ye-wallet-name');
    const amountInput = document.getElementById('ye-amount');
    const submitButton = document.getElementById('ye-submit');
    const midtransConfigured = @json($midtransConfigured);

    let wallet = 'DANA';
    let amount = 0;

    const fees = {
        DANA: 1000,
        GoPay: 1000,
        OVO: 1000,
        ShopeePay: 1000
    };

    const logoClasses = {
        DANA: 'ye-dana',
        GoPay: 'ye-gopay',
        OVO: 'ye-ovo',
        ShopeePay: 'ye-shopee'
    };

    const logoLetters = {
        DANA: 'D',
        GoPay: 'G',
        OVO: 'O',
        ShopeePay: 'S'
    };

    const formatRupiah = value => 'Rp' + value.toLocaleString('id-ID');

    function update() {
        const phone = phoneInput.value.trim();
        const fee = amount > 0 ? fees[wallet] : 0;
        const total = amount + fee;

        walletNameInput.value = wallet;
        amountInput.value = amount || '';
        document.getElementById('ye-summary-wallet').textContent = wallet;
        const summaryLogo = document.getElementById('ye-summary-logo');
        const selectedWallet = walletButtons.find(button => button.dataset.wallet === wallet);
        const logoUrl = selectedWallet.dataset.logoUrl;
        summaryLogo.className = 'ye-wallet-logo ' + logoClasses[wallet];
        summaryLogo.dataset.logoUrl = logoUrl;
        summaryLogo.replaceChildren();
        if (logoUrl) {
            const logo = document.createElement('img');
            logo.src = logoUrl;
            logo.alt = '';
            summaryLogo.append(logo);
        } else {
            summaryLogo.textContent = logoLetters[wallet];
        }
        document.getElementById('ye-summary-phone').textContent = phone || 'Belum diisi';
        document.getElementById('ye-summary-amount').textContent = formatRupiah(amount);
        document.getElementById('ye-summary-fee').textContent = formatRupiah(fee);
        document.getElementById('ye-summary-payment').textContent = 'Dipilih di checkout';
        document.getElementById('ye-summary-total').textContent = formatRupiah(total);

        const validPhone = /^08[0-9]{8,11}$/.test(phone);
        submitButton.disabled = !midtransConfigured || !(validPhone && amount >= 1000 && amount <= 1000000 && amount % 1000 === 0);
    }

    walletButtons.forEach(button => {
        button.addEventListener('click', () => {
            wallet = button.dataset.wallet;
            walletButtons.forEach(item => item.classList.remove('active'));
            button.classList.add('active');
            update();
        });
    });

    nominalButtons.forEach(button => {
        button.addEventListener('click', () => {
            amount = Number(button.dataset.amount);
            customInput.value = '';
            nominalButtons.forEach(item => item.classList.remove('selected'));
            button.classList.add('selected');
            update();
        });
    });

    customInput.addEventListener('input', () => {
        amount = Number(customInput.value) || 0;
        nominalButtons.forEach(item => item.classList.remove('selected'));
        update();
    });

    phoneInput.addEventListener('input', update);

    update();
})();
</script>
    @include('partials.cookie-consent')

</body>
</html>
