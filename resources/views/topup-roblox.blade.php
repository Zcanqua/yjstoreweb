
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Roblox - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
</head>
<body class="yj-roblox">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

<div class="yr-page">
    <header class="yr-header">
        <a href="/game" class="yr-back">←</a>
        <div>
            <h1>Top Up Roblox</h1>
            <p>Robux via Gamepass</p>
        </div>
        <span class="yr-brand">
            @if ($siteLogoPath)
                <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="Logo YJ Store">
            @else
                YJ
            @endif
        </span>
    </header>

    <div class="yr-layout">
        <main class="yr-main">

            <section class="yr-card">
                <h2 class="yr-heading">Metode Top Up</h2>

                <div class="yr-methods">
                    <button class="yr-method active" data-method="hari">
                        <span class="yr-badge red">40% Lebih Murah</span>
                        <span class="yr-method-icon green">R$</span>
                        <strong>5–7 Hari</strong>
                        <small>Opsi murah & paling direkomendasikan!</small>
                    </button>

                    <button class="yr-method" data-method="username">
                        <span class="yr-badge orange">Baru</span>
                        <span class="yr-method-icon gold">R$</span>
                        <strong>Instan Username</strong>
                        <small>Beli tanpa ribet! Stok terbatas!</small>
                    </button>

                    <button class="yr-method" data-method="login">
                        <span class="yr-badge blue">10 Menit Masuk</span>
                        <span class="yr-method-icon blue-icon">R$</span>
                        <strong>Instan Login</strong>
                        <small>Opsi pengiriman cepat.</small>
                    </button>
                </div>

                <button class="yr-howto" id="yr-howto">
                    <span>▣ &nbsp;Cara Beli</span>
                    <span>›</span>
                </button>

                <div class="yr-howto-content" id="yr-howto-content" hidden>
                    <strong id="yr-howto-title">Cara Top Up 5–7 Hari</strong>
                    <p id="yr-howto-text">
                        Masukkan username Roblox, pilih paket Robux, lalu periksa total pesanan.
                        Waktu pengiriman bergantung pada layanan penyedia.
                    </p>
                    <p class="yr-safety">
                        Jangan pernah memberikan password atau kode verifikasi akun kepada pihak lain.
                    </p>
                </div>
            </section>

            <section class="yr-card yr-products">
                <div class="yr-products-heading">
                    <h2 class="yr-heading">Pilihan Robux</h2>
                    <span class="yr-stock">✓ STOK READY</span>
                </div>

                <div class="yr-custom">
                    <label class="yr-custom-field">
                        <span>Jumlah robux</span>
                        <input id="yr-custom-amount" type="number" min="1" value="1000">
                        <b>RBX</b>
                    </label>

                    <label class="yr-custom-field yr-price-field">
                        <span>Harga manual (opsional)</span>
                        <b>Rp</b>
                        <input id="yr-custom-price" type="number" min="1" placeholder="Masukan harga robux">
                    </label>
                </div>

                <div class="yr-separator">
                    <span>Atau pilih salah satu dari penawaran terbaik</span>
                </div>

                <div class="yr-packages" id="yr-packages">
                    <button class="yr-package" data-amount="100" data-price="12990">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 100</span>
                        <del>Rp15.000</del><strong>12.990</strong>
                    </button>
                    <button class="yr-package" data-amount="200" data-price="25980">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 200</span>
                        <del>Rp30.000</del><strong>25.980</strong>
                    </button>
                    <button class="yr-package" data-amount="300" data-price="38970">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 300</span>
                        <del>Rp45.000</del><strong>38.970</strong>
                    </button>
                    <button class="yr-package" data-amount="400" data-price="51960">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 400</span>
                        <del>Rp60.000</del><strong>51.960</strong>
                    </button>
                    <button class="yr-package" data-amount="500" data-price="64950">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 500</span>
                        <del>Rp75.000</del><strong>64.950</strong>
                    </button>
                    <button class="yr-package" data-amount="600" data-price="77940">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 600</span>
                        <del>Rp90.000</del><strong>77.940</strong>
                    </button>
                    <button class="yr-package" data-amount="700" data-price="90930">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 700</span>
                        <del>Rp105.000</del><strong>90.930</strong>
                    </button>
                    <button class="yr-package" data-amount="800" data-price="103920">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 800</span>
                        <del>Rp120.000</del><strong>103.920</strong>
                    </button>
                    <button class="yr-package" data-amount="900" data-price="116910">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 900</span>
                        <del>Rp135.000</del><strong>116.910</strong>
                    </button>
                    <button class="yr-package" data-amount="1000" data-price="129900">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 1.000</span>
                        <del>Rp150.000</del><strong>129.900</strong>
                    </button>
                    <button class="yr-package" data-amount="2000" data-price="259800">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 2.000</span>
                        <del>Rp300.000</del><strong>259.800</strong>
                    </button>
                    <button class="yr-package" data-amount="3000" data-price="389700">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 3.000</span>
                        <del>Rp450.000</del><strong>389.700</strong>
                    </button>
                    <button class="yr-package" data-amount="4000" data-price="519600">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 4.000</span>
                        <del>Rp600.000</del><strong>519.600</strong>
                    </button>
                    <button class="yr-package" data-amount="5000" data-price="649500">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 5.000</span>
                        <del>Rp750.000</del><strong>649.500</strong>
                    </button>
                    <button class="yr-package" data-amount="10000" data-price="1299000">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 10.000</span>
                        <del>Rp1.500.000</del><strong>1.299.000</strong>
                    </button>
                    <button class="yr-package" data-amount="17000" data-price="2208300">
                        <span class="yr-discount">14%</span><span class="yr-robux">💵 17.000</span>
                        <del>Rp2.550.000</del><strong>2.208.300</strong>
                    </button>
                    <button class="yr-package yr-limited" data-amount="31000" data-price="4026900">
                        <span class="yr-discount">14%</span><span class="yr-robux">🎩 Headless Horseman</span>
                        <del>Rp4.650.000</del><strong>4.026.900</strong>
                    </button>
                </div>

                <p class="yr-disclaimer">
                    Harga di halaman ini adalah data contoh untuk prototipe YJ Store dan belum terhubung ke penyedia Robux.
                </p>
            </section>
        </main>

        <aside class="yr-sidebar">
            <section class="yr-card yr-user-card">
                <div class="yr-user-inner">
                    <h2>Detail User</h2>
                    <p>Masukkan username Roblox akun-mu di bawah untuk melanjutkan top-up Robux!</p>

                    <label class="yr-username-field">
                        <span>♟</span>
                        <input id="yr-username" type="text" placeholder="Username Roblox (Wajib)" autocomplete="off">
                        <span class="yr-help" title="Masukkan username, bukan password.">?</span>
                    </label>
                </div>

                <div class="yr-checkout">
                    <div class="yr-total-line">
                        <span>Total Robux: <b id="yr-total-amount">0</b></span>
                        <strong id="yr-total-price">Rp0</strong>
                    </div>

                    <button id="yr-checkout-button" class="yr-checkout-button" disabled>
                        <span class="yr-cart">🛒</span>
                        <span id="yr-checkout-label">Pilih Robux</span>
                    </button>

                    <p class="yr-checkout-note">Simulasi saja — belum ada transaksi nyata.</p>
                </div>
            </section>
        </aside>
    </div>
</div>

<script>
(() => {
    const methods = {
        hari: {
            title: 'Cara Top Up 5–7 Hari',
            text: 'Masukkan username Roblox, pilih jumlah Robux, lalu periksa ringkasan pesanan. Estimasi 5–7 hari adalah contoh tampilan dan bukan jaminan pengiriman.'
        },
        username: {
            title: 'Cara Top Up Instan Username',
            text: 'Masukkan username yang benar dan pilih paket yang tersedia. Metode username hanya dapat digunakan jika penyedia resmi mendukung pengiriman tersebut.'
        },
        login: {
            title: 'Cara Top Up Instan Login',
            text: 'Pilih metode ini hanya jika tersedia melalui penyedia tepercaya dengan proses aman. Demo YJ Store tidak meminta password atau kode verifikasi.'
        }
    };

    let selectedMethod = 'hari';
    let selectedAmount = 0;
    let selectedPrice = 0;

    const amountInput = document.getElementById('yr-custom-amount');
    const priceInput = document.getElementById('yr-custom-price');
    const usernameInput = document.getElementById('yr-username');
    const checkoutButton = document.getElementById('yr-checkout-button');
    const checkoutLabel = document.getElementById('yr-checkout-label');

    const rupiah = value => 'Rp' + Math.max(0, value).toLocaleString('id-ID');

    function updateSummary() {
        const manualAmount = Number(amountInput.value);
        const manualPrice = Number(priceInput.value);

        let amount = selectedAmount;
        let price = selectedPrice;

        if (manualAmount > 0 && manualPrice > 0) {
            amount = manualAmount;
            price = manualPrice;
        } else if (manualAmount > 0 && selectedAmount === 0) {
            amount = manualAmount;
            price = 0;
        }

        document.getElementById('yr-total-amount').textContent =
            amount.toLocaleString('id-ID');
        document.getElementById('yr-total-price').textContent = rupiah(price);

        const ready = usernameInput.value.trim() !== '' && amount > 0 && price > 0;
        checkoutButton.disabled = !ready;
        checkoutLabel.textContent = ready ? 'Buat Pesanan' : 'Pilih Robux';
    }

    document.querySelectorAll('.yr-method').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.yr-method').forEach(item => item.classList.remove('active'));
            button.classList.add('active');

            selectedMethod = button.dataset.method;
            document.getElementById('yr-howto-title').textContent = methods[selectedMethod].title;
            document.getElementById('yr-howto-text').textContent = methods[selectedMethod].text;

            document.querySelector('.yr-header p').textContent =
                selectedMethod === 'hari' ? 'Robux via Gamepass · 5–7 Hari' :
                selectedMethod === 'username' ? 'Robux · Instan Username' :
                'Robux · Instan Login';
        });
    });

    document.getElementById('yr-howto').addEventListener('click', () => {
        const content = document.getElementById('yr-howto-content');
        content.hidden = !content.hidden;
        document.getElementById('yr-howto').classList.toggle('open', !content.hidden);
    });

    document.querySelectorAll('.yr-package').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.yr-package').forEach(item => item.classList.remove('selected'));
            button.classList.add('selected');

            selectedAmount = Number(button.dataset.amount);
            selectedPrice = Number(button.dataset.price);
            amountInput.value = selectedAmount;
            priceInput.value = '';

            updateSummary();
        });
    });

    amountInput.addEventListener('input', () => {
        document.querySelectorAll('.yr-package').forEach(item => item.classList.remove('selected'));
        selectedAmount = Number(amountInput.value);
        selectedPrice = 0;
        updateSummary();
    });

    priceInput.addEventListener('input', updateSummary);
    usernameInput.addEventListener('input', updateSummary);

    checkoutButton.addEventListener('click', () => {
        const username = usernameInput.value.trim();
        const amount = Number(document.getElementById('yr-total-amount').textContent.replace(/\./g, ''));
        const priceText = document.getElementById('yr-total-price').textContent;

        if (!username || !amount || selectedPrice <= 0 && !(Number(priceInput.value) > 0)) {
            alert('Periksa username, jumlah Robux, dan harga terlebih dahulu.');
            return;
        }

        alert(
            'SIMULASI PESANAN YJ STORE\n\n' +
            'Metode: ' + methods[selectedMethod].title + '\n' +
            'Username: ' + username + '\n' +
            'Jumlah Robux: ' + amount.toLocaleString('id-ID') + '\n' +
            'Total: ' + priceText + '\n\n' +
            'Pesanan belum diproses. Pembayaran dan pengiriman belum terhubung.'
        );
    });

    updateSummary();
})();
</script>
    @include('partials.cookie-consent')

</body>
</html>