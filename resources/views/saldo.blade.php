<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Saldo - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">

    <style>
        .topup-container {
            max-width: 650px;
            margin: 30px auto;
            padding: 20px;
        }

        .topup-card {
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        .topup-card h2 { margin-top: 0; }

        .topup-balance {
            background: linear-gradient(125deg, #7f0000, #e53935);
            color: white;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .topup-balance h2 {
            font-size: 30px;
            margin: 8px 0;
        }

        .nominal-grid, .payment-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 15px 0;
        }

        .nominal-option, .payment-option {
            display: block;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
        }

        .nominal-option:has(input:checked),
        .payment-option:has(input:checked) {
            border-color: #3158c9;
            background: #eef3ff;
            color: #2348ae;
        }

        .nominal-option input, .payment-option input {
            margin-right: 5px;
        }

        .topup-input {
            width: 100%;
            box-sizing: border-box;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-top: 8px;
        }

        .topup-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: #e53935;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .topup-submit:hover { background: #7f0000; }

        .topup-alert {
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .topup-success { background: #e6f8ed; color: #176b38; }
        .topup-error { background: #ffebeb; color: #a32121; }

        .topup-note {
            color: #666;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            .topup-container { padding: 12px; }
            .topup-card { padding: 18px; }
            .nominal-grid, .payment-grid { gap: 8px; }
        }
    </style>
</head>
<body>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

<main class="topup-container">
    <a href="{{ url('/akun') }}">← Kembali ke Akun</a>

    <h1>Isi Saldo</h1>
    <p>Tambah saldo untuk transaksi game favoritmu di YJ Store.</p>

    <section class="topup-balance">
        <p>Saldo saat ini</p>
        <h2>Rp{{ number_format(auth()->user()->balance, 0, ',', '.') }}</h2>
        <small>Saldo akun YJ Store</small>
    </section>

    @if (session('success'))
        <div class="topup-alert topup-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="topup-alert topup-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('saldo.checkout') }}" method="POST">
        @csrf

        <section class="topup-card">
            <h2>Pilih Nominal</h2>
            <p class="topup-note">Pilih nominal atau masukkan jumlah sendiri.</p>

            <div class="nominal-grid">
                @foreach ([10000, 20000, 50000, 100000, 200000, 500000] as $nominal)
                    <label class="nominal-option">
                        <input
                            type="radio"
                            name="amount"
                            value="{{ $nominal }}"
                            required
                            {{ (string) old('amount', '50000') === (string) $nominal ? 'checked' : '' }}
                        >
                        Rp{{ number_format($nominal, 0, ',', '.') }}
                    </label>
                @endforeach
            </div>

            <label for="custom_amount">Atau nominal lainnya (Rp)</label>
            <input
                type="number"
                id="custom_amount"
                class="topup-input"
                min="10000"
                max="1000000"
                step="1000"
                placeholder="Minimal Rp10.000"
            >
            <p class="topup-note">Nominal minimal Rp10.000 dan maksimal Rp1.000.000.</p>
        </section>

        <section class="topup-card">
            <h2>Metode Pembayaran</h2>
            @if ($midtransConfigured)
                <p class="topup-note">Pada halaman checkout, pilih E-Wallet, QRIS, atau M-Banking / Transfer Bank.</p>
            @else
                <div class="topup-alert topup-error">
                    Pembayaran isi saldo belum aktif. Admin perlu memasukkan MIDTRANS_SERVER_KEY di file .env dan mengatur webhook Midtrans.
                </div>
            @endif
        </section>

        <button type="submit" class="topup-submit" {{ $midtransConfigured ? '' : 'disabled' }}>
            Lanjutkan ke Checkout
        </button>
    </form>
</main>

<script>
    const customAmount = document.getElementById('custom_amount');
    const nominalRadios = document.querySelectorAll('input[name="amount"]');

    customAmount.addEventListener('input', function () {
        nominalRadios.forEach(radio => radio.checked = false);

        if (this.value !== '') {
            const hiddenRadio = document.createElement('input');
            // Nominal khusus dikirim melalui radio tersembunyi.
            hiddenRadio.type = 'radio';
            hiddenRadio.name = 'amount';
            hiddenRadio.value = this.value;
            hiddenRadio.checked = true;
            hiddenRadio.style.display = 'none';
            hiddenRadio.id = 'custom_amount_radio';

            const oldRadio = document.getElementById('custom_amount_radio');
            if (oldRadio) oldRadio.remove();

            this.form.appendChild(hiddenRadio);
        } else {
            const oldRadio = document.getElementById('custom_amount_radio');
            if (oldRadio) oldRadio.remove();
        }
    });

    nominalRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            customAmount.value = '';
            const oldRadio = document.getElementById('custom_amount_radio');
            if (oldRadio) oldRadio.remove();
        });
    });
</script>
    @include('partials.cookie-consent')


</body>
</html>