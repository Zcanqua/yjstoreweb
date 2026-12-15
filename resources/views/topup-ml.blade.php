<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Mobile Legends - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
</head>
<body class="ml-topup-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

    <header class="ml-topup-header">
        <a href="/game" class="ml-back">‹</a>
        <h1>Top Up Mobile Legends</h1>
        <span></span>
    </header>

    <main class="ml-topup-container">

        <section class="ml-product-banner">
            <div class="ml-banner-icon">⚔️</div>
            <div>
                <span class="ml-banner-label">TOP UP GAME</span>
                <h2>Mobile Legends</h2>
                <p>Diamond untuk akun kamu</p>
            </div>
        </section>

        @if ($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:10px;margin-bottom:16px;">
                <strong>Pesanan belum berhasil dibuat:</strong>
                <ul style="padding-left:20px;margin-top:6px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div style="background:#dcfce7;color:#166534;padding:14px;border-radius:10px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        <form id="ml-checkout-form" action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <section class="ml-step-card">
                <div class="ml-step-title">
                    <span>1</span>
                    <div>
                        <h3>Masukkan Data Akun</h3>
                        <p>Pastikan ID akun yang kamu masukkan benar.</p>
                    </div>
                </div>

                <label for="user-id">User ID</label>
                <input
                    type="text"
                    id="user-id"
                    name="user_id_game"
                    value="{{ old('user_id_game') }}"
                    placeholder="Contoh: 123456789"
                    inputmode="numeric"
                    autocomplete="off"
                    required
                    maxlength="30"
                >

                <label for="zone-id">Zone ID</label>
                <input
                    type="text"
                    id="zone-id"
                    name="zone_id"
                    value="{{ old('zone_id') }}"
                    placeholder="Contoh: 1234"
                    inputmode="numeric"
                    autocomplete="off"
                    required
                    maxlength="20"
                >

                <small class="ml-input-note">
                    Kamu bisa melihat User ID dan Zone ID di profil Mobile Legends.
                </small>
            </section>

            <section class="ml-step-card">
                <div class="ml-step-title">
                    <span>2</span>
                    <div>
                        <h3>Pilih Diamond</h3>
                        <p>Pilih paket yang sesuai kebutuhanmu.</p>
                    </div>
                </div>

                <div class="ml-diamond-grid">

                    @forelse ($produk as $item)
                        <button
                            type="button"
                            class="ml-diamond-option {{ (string) old('product_id') === (string) $item->id ? 'selected' : '' }}"
                            data-product-id="{{ $item->id }}"
                            data-diamond="{{ $item->product_name }}"
                            data-price="{{ $item->price }}"
                        >
                            <span class="ml-diamond-icon">💎</span>
                            <strong>{{ $item->product_name }}</strong>

                            @if ($item->product_detail)
                                <small>{{ $item->product_detail }}</small>
                            @endif

                            <small>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </small>
                        </button>
                    @empty
                        <p style="grid-column:1/-1;text-align:center;padding:20px;">
                            Belum ada paket diamond yang tersedia.
                        </p>
                    @endforelse

                </div>

                <input
                    type="hidden"
                    name="product_id"
                    id="checkout-product-id"
                    value="{{ old('product_id') }}"
                >

            </section>

            <section class="ml-step-card">
                <div class="ml-step-title">
                    <span>3</span>
                    <div>
                        <h3>Metode Pembayaran</h3>
                        <p>Pilih metode pembayaran pesanan.</p>
                    </div>
                </div>

                <div class="ml-payment-list">

                    <label class="ml-payment-option">
                        <input
                            type="radio"
                            name="payment_method"
                            value="Saldo YJ Store"
                            {{ old('payment_method') === 'Saldo YJ Store' ? 'checked' : '' }}
                        >
                        <span class="ml-payment-symbol">
                            @if ($siteLogoPath)
                                <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                            @else
                                YJ
                            @endif
                        </span>
                        <span class="ml-payment-info">
                            <strong>Saldo YJ Store</strong>
                            <small>
                                Saldo tersedia:
                                Rp{{ number_format(auth()->user()->balance, 0, ',', '.') }}
                            </small>
                        </span>
                    </label>

                    <label class="ml-payment-option">
                        <input
                            type="radio"
                            name="payment_method"
                            value="QRIS"
                            {{ old('payment_method') === 'QRIS' ? 'checked' : '' }}
                        >
                        <span class="ml-payment-symbol">QR</span>
                        <span class="ml-payment-info">
                            <strong>QRIS</strong>
                            <small>Pembayaran QRIS, menunggu integrasi pembayaran</small>
                        </span>
                    </label>

                    <label class="ml-payment-option">
                        <input
                            type="radio"
                            name="payment_method"
                            value="GoPay"
                            {{ old('payment_method') === 'GoPay' ? 'checked' : '' }}
                        >
                        <span class="ml-payment-symbol">G</span>
                        <span class="ml-payment-info">
                            <strong>GoPay</strong>
                            <small>Pembayaran GoPay, menunggu integrasi pembayaran</small>
                        </span>
                    </label>

                </div>
            </section>

            <section class="ml-order-summary">
                <h3>Ringkasan Pesanan</h3>

                <div>
                    <span>Produk</span>
                    <strong id="ml-summary-product">Belum dipilih</strong>
                </div>

                <div>
                    <span>User ID</span>
                    <strong id="ml-summary-user">-</strong>
                </div>

                <div>
                    <span>Metode pembayaran</span>
                    <strong id="ml-summary-payment">Belum dipilih</strong>
                </div>

                <div class="ml-order-total">
                    <span>Total pembayaran</span>
                    <strong id="ml-summary-price">Rp0</strong>
                </div>
            </section>

            <button type="button" class="ml-buy-button" id="ml-buy-button">
                Buat Pesanan · Rp0
            </button>

        </form>

        <p class="ml-disclaimer">
            Pesanan akan tercatat di riwayat transaksi. Diamond belum dikirim
            otomatis dan pembayaran eksternal belum terintegrasi.
        </p>

    </main>

    <script>
        const diamondOptions = document.querySelectorAll('.ml-diamond-option');
        const userInput = document.getElementById('user-id');
        const zoneInput = document.getElementById('zone-id');
        const paymentOptions = document.querySelectorAll(
            'input[name="payment_method"]'
        );
        const buyButton = document.getElementById('ml-buy-button');
        const checkoutForm = document.getElementById('ml-checkout-form');
        const productIdInput = document.getElementById('checkout-product-id');

        let selectedDiamond = null;

        function rupiah(number) {
            return 'Rp' + Number(number).toLocaleString('id-ID');
        }

        function updateOrder() {
            const payment = document.querySelector(
                'input[name="payment_method"]:checked'
            );

            const userId = userInput.value.trim();
            const zoneId = zoneInput.value.trim();

            document.getElementById('ml-summary-product').textContent =
                selectedDiamond ? selectedDiamond.name : 'Belum dipilih';

            document.getElementById('ml-summary-user').textContent =
                userId && zoneId ? userId + ' (' + zoneId + ')' : '-';

            document.getElementById('ml-summary-payment').textContent =
                payment ? payment.value : 'Belum dipilih';

            document.getElementById('ml-summary-price').textContent =
                selectedDiamond ? rupiah(selectedDiamond.price) : 'Rp0';

            buyButton.textContent = 'Buat Pesanan · ' +
                (selectedDiamond ? rupiah(selectedDiamond.price) : 'Rp0');

            productIdInput.value = selectedDiamond
                ? selectedDiamond.id
                : '';
        }

        function selectProduct(option) {
            diamondOptions.forEach(item => item.classList.remove('selected'));

            option.classList.add('selected');

            selectedDiamond = {
                id: option.dataset.productId,
                name: option.dataset.diamond,
                price: Number(option.dataset.price)
            };

            updateOrder();
        }

        diamondOptions.forEach(option => {
            option.addEventListener('click', () => {
                selectProduct(option);
            });
        });

        // Pulihkan pilihan paket setelah validasi Laravel gagal.
        const previousProductId = productIdInput.value;

        const previousOption = previousProductId
            ? Array.from(diamondOptions).find(
                option => option.dataset.productId === previousProductId
            )
            : null;

        if (previousOption) {
            selectProduct(previousOption);
        } else {
            updateOrder();
        }

        userInput.addEventListener('input', updateOrder);
        zoneInput.addEventListener('input', updateOrder);

        paymentOptions.forEach(option => {
            option.addEventListener('change', updateOrder);
        });

        buyButton.addEventListener('click', () => {
            const userId = userInput.value.trim();
            const zoneId = zoneInput.value.trim();

            const payment = document.querySelector(
                'input[name="payment_method"]:checked'
            );

            if (!/^\d+$/.test(userId) || !/^\d+$/.test(zoneId)) {
                alert('Masukkan User ID dan Zone ID berupa angka yang valid.');
                return;
            }

            if (!selectedDiamond) {
                alert('Silakan pilih paket Diamond terlebih dahulu.');
                return;
            }

            if (!payment) {
                alert('Silakan pilih metode pembayaran.');
                return;
            }

            const confirmed = confirm(
                'Konfirmasi pesanan\n\n' +
                'Game: Mobile Legends\n' +
                'User ID: ' + userId + ' (' + zoneId + ')\n' +
                'Produk: ' + selectedDiamond.name + '\n' +
                'Pembayaran: ' + payment.value + '\n' +
                'Total: ' + rupiah(selectedDiamond.price) +
                '\n\nLanjutkan membuat pesanan?'
            );

            if (!confirmed) {
                return;
            }

            buyButton.disabled = true;
            buyButton.textContent = 'Memproses pesanan...';
            checkoutForm.submit();
        });
    </script>
    @include('partials.cookie-consent')


</body>
</html>