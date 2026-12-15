
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Free Fire - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
</head>
<body class="ff-topup-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

    <header class="ff-header">
        <a href="/game" class="ff-back">‹</a>
        <h1>Top Up Free Fire</h1>
        <span></span>
    </header>

    <main class="ff-container">

        <section class="ff-banner">
            <div class="ff-banner-icon">🔥</div>
            <div>
                <span>TOP UP GAME</span>
                <h2>Free Fire</h2>
                <p>Diamond untuk kebutuhan gaming kamu</p>
            </div>
        </section>

        <section class="ff-card">
            <div class="ff-step-title">
                <span>1</span>
                <div>
                    <h3>Masukkan Player ID</h3>
                    <p>Periksa kembali ID akun Free Fire kamu.</p>
                </div>
            </div>

            <label for="ff-player-id">Player ID</label>
            <input type="text" id="ff-player-id"
                   placeholder="Masukkan Player ID"
                   inputmode="numeric" autocomplete="off">

            <small class="ff-note">
                Player ID dapat dilihat pada profil akun Free Fire kamu.
            </small>
        </section>

        <section class="ff-card">
            <div class="ff-step-title">
                <span>2</span>
                <div>
                    <h3>Pilih Paket Diamond</h3>
                    <p>Pilih jumlah Diamond yang ingin dibeli.</p>
                </div>
            </div>

            <div class="ff-product-grid">

                <button type="button" class="ff-product"
                        data-diamond="70" data-price="10000">
                    <span class="ff-diamond">💎</span>
                    <strong>70 Diamonds</strong>
                    <small>Rp10.000</small>
                </button>

                <button type="button" class="ff-product"
                        data-diamond="140" data-price="20000">
                    <span class="ff-diamond">💎</span>
                    <strong>140 Diamonds</strong>
                    <small>Rp20.000</small>
                </button>

                <button type="button" class="ff-product"
                        data-diamond="355" data-price="50000">
                    <span class="ff-diamond">💎</span>
                    <strong>355 Diamonds</strong>
                    <small>Rp50.000</small>
                </button>

                <button type="button" class="ff-product"
                        data-diamond="720" data-price="100000">
                    <span class="ff-diamond">💎</span>
                    <strong>720 Diamonds</strong>
                    <small>Rp100.000</small>
                </button>

                <button type="button" class="ff-product"
                        data-diamond="1450" data-price="200000">
                    <span class="ff-diamond">💎</span>
                    <strong>1.450 Diamonds</strong>
                    <small>Rp200.000</small>
                </button>

                <button type="button" class="ff-product"
                        data-diamond="3650" data-price="500000">
                    <span class="ff-diamond">💎</span>
                    <strong>3.650 Diamonds</strong>
                    <small>Rp500.000</small>
                </button>

            </div>
        </section>

        <section class="ff-card">
            <div class="ff-step-title">
                <span>3</span>
                <div>
                    <h3>Metode Pembayaran</h3>
                    <p>Pilih cara pembayaran pesananmu.</p>
                </div>
            </div>

            <div class="ff-payment-list">
                <label class="ff-payment">
                    <input type="radio" name="ff-payment" value="Saldo YJ">
                    <span class="ff-payment-logo">
                        @if ($siteLogoPath)
                            <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                        @else
                            YJ
                        @endif
                    </span>
                    <span class="ff-payment-info">
                        <strong>Saldo YJ Store</strong>
                        <small>Saldo contoh: Rp150.000</small>
                    </span>
                </label>

                <label class="ff-payment">
                    <input type="radio" name="ff-payment" value="QRIS">
                    <span class="ff-payment-logo">QR</span>
                    <span class="ff-payment-info">
                        <strong>QRIS</strong>
                        <small>Scan melalui aplikasi pembayaran</small>
                    </span>
                </label>

                <label class="ff-payment">
                    <input type="radio" name="ff-payment" value="GoPay">
                    <span class="ff-payment-logo">G</span>
                    <span class="ff-payment-info">
                        <strong>GoPay</strong>
                        <small>Pembayaran melalui GoPay</small>
                    </span>
                </label>
            </div>
        </section>

        <section class="ff-summary">
            <h3>Ringkasan Pesanan</h3>

            <div>
                <span>Player ID</span>
                <strong id="ff-summary-id">-</strong>
            </div>

            <div>
                <span>Paket</span>
                <strong id="ff-summary-product">Belum dipilih</strong>
            </div>

            <div>
                <span>Pembayaran</span>
                <strong id="ff-summary-payment">Belum dipilih</strong>
            </div>

            <div class="ff-total">
                <span>Total Pembayaran</span>
                <strong id="ff-summary-total">Rp0</strong>
            </div>
        </section>

        <button type="button" class="ff-buy-button" id="ff-buy-button">
            Buat Pesanan · Rp0
        </button>

        <p class="ff-disclaimer">
            Harga hanya contoh untuk prototipe. Transaksi belum diproses.
        </p>

    </main>

    <script>
        const ffProducts = document.querySelectorAll('.ff-product');
        const ffPlayerId = document.getElementById('ff-player-id');
        const ffPayments = document.querySelectorAll('input[name="ff-payment"]');
        const ffBuyButton = document.getElementById('ff-buy-button');

        let ffSelectedProduct = null;

        function ffRupiah(number) {
            return 'Rp' + number.toLocaleString('id-ID');
        }

        function ffUpdateSummary() {
            const payment = document.querySelector('input[name="ff-payment"]:checked');

            document.getElementById('ff-summary-id').textContent =
                ffPlayerId.value.trim() || '-';

            document.getElementById('ff-summary-product').textContent =
                ffSelectedProduct
                    ? ffSelectedProduct.diamond.toLocaleString('id-ID') + ' Diamonds'
                    : 'Belum dipilih';

            document.getElementById('ff-summary-payment').textContent =
                payment ? payment.value : 'Belum dipilih';

            document.getElementById('ff-summary-total').textContent =
                ffSelectedProduct ? ffRupiah(ffSelectedProduct.price) : 'Rp0';

            ffBuyButton.textContent = 'Buat Pesanan · ' +
                (ffSelectedProduct ? ffRupiah(ffSelectedProduct.price) : 'Rp0');
        }

        ffProducts.forEach(product => {
            product.addEventListener('click', () => {
                ffProducts.forEach(item => item.classList.remove('selected'));
                product.classList.add('selected');

                ffSelectedProduct = {
                    diamond: Number(product.dataset.diamond),
                    price: Number(product.dataset.price)
                };

                ffUpdateSummary();
            });
        });

        ffPlayerId.addEventListener('input', ffUpdateSummary);
        ffPayments.forEach(payment =>
            payment.addEventListener('change', ffUpdateSummary)
        );

        ffBuyButton.addEventListener('click', () => {
            const playerId = ffPlayerId.value.trim();
            const payment = document.querySelector('input[name="ff-payment"]:checked');

            if (!/^\d+$/.test(playerId)) {
                alert('Masukkan Player ID berupa angka yang valid.');
                ffPlayerId.focus();
                return;
            }

            if (!ffSelectedProduct) {
                alert('Silakan pilih paket Diamond terlebih dahulu.');
                return;
            }

            if (!payment) {
                alert('Silakan pilih metode pembayaran.');
                return;
            }

            if (payment.value === 'Saldo YJ' && ffSelectedProduct.price > 150000) {
                alert('Saldo contoh tidak mencukupi untuk paket ini.');
                return;
            }

            alert(
                'Konfirmasi pesanan\\n\\n' +
                'Game: Free Fire\\n' +
                'Player ID: ' + playerId + '\\n' +
                'Paket: ' + ffSelectedProduct.diamond.toLocaleString('id-ID') +
                ' Diamonds\\n' +
                'Pembayaran: ' + payment.value + '\\n' +
                'Total: ' + ffRupiah(ffSelectedProduct.price) +
                '\\n\\nIni masih demo. Pesanan belum dibuat dan saldo belum dipotong.'
            );
        });
    </script>
    @include('partials.cookie-consent')


</body>
</html>
