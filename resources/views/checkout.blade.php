<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
    <style>
        .checkout-wrap { width:min(94%,680px); margin:32px auto 80px; }
        .checkout-card { margin-top:18px; padding:22px; border:1px solid #eceef2; border-radius:16px; background:#fff; }
        .checkout-card h2 { margin:0 0 8px; font-size:18px; }
        .checkout-muted { color:#737b8c; font-size:13px; line-height:1.6; }
        .checkout-summary { display:grid; gap:0; margin:18px 0 0; }
        .checkout-summary div { display:flex; justify-content:space-between; gap:16px; padding:12px 0; border-bottom:1px solid #eceef2; }
        .checkout-summary dt { color:#737b8c; }
        .checkout-summary dd { margin:0; text-align:right; font-weight:700; overflow-wrap:anywhere; }
        .checkout-option { display:flex; align-items:flex-start; gap:10px; padding:13px; margin-top:10px; border:1px solid #eceef2; border-radius:11px; cursor:pointer; }
        .checkout-option input { margin-top:3px; accent-color:#e32636; }
        .checkout-option strong,.checkout-option small { display:block; }
        .checkout-option small { margin-top:4px; color:#737b8c; line-height:1.5; }
        .checkout-pin { width:100%; min-height:44px; margin-top:10px; padding:10px 12px; border:1px solid #dfe3eb; border-radius:10px; font:inherit; }
        .checkout-error { padding:12px; border-radius:10px; background:#fee2e2; color:#991b1b; }
        .checkout-voucher { display:grid; gap:9px; margin-top:15px; padding:15px; border:1px solid #f0d7da; border-radius:12px; background:#fffafb; }
        .checkout-voucher label { font-size:13px; font-weight:800; }
        .checkout-voucher select { width:100%; min-height:44px; padding:10px 12px; border:1px solid #dfe3eb; border-radius:9px; background:#fff; font:inherit; }
        .checkout-voucher small { color:#737b8c; font-size:12px; line-height:1.5; }
        .checkout-totals { display:grid; gap:8px; margin-top:13px; font-size:13px; }
        .checkout-totals div { display:flex; justify-content:space-between; gap:12px; }
        .checkout-totals .discount { color:#17834b; }
        .checkout-totals .grand-total { padding-top:10px; border-top:1px solid #eceef2; font-size:15px; font-weight:900; }
        .checkout-actions { display:flex; gap:10px; margin-top:18px; }
        .checkout-button,.checkout-back { display:inline-flex; align-items:center; justify-content:center; min-height:46px; padding:0 18px; border:0; border-radius:10px; font-weight:800; text-decoration:none; cursor:pointer; }
        .checkout-button { flex:1; background:#e32636; color:#fff; }
        .checkout-back { background:#f1f2f5; color:#303544; }
        @media(max-width:520px) { .checkout-wrap{margin-top:18px}.checkout-card{padding:16px}.checkout-actions{flex-direction:column-reverse} }
    </style>
</head>
<body>
    @include('partials.desktop-store-header')
<main class="checkout-wrap">
    <a href="{{ url()->previous() }}">← Kembali</a>
    <h1>{{ $title }}</h1>
    <p class="checkout-muted">{{ $description }}</p>

    @if ($errors->any())
        <div class="checkout-error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="checkout-card">
        <h2>Ringkasan transaksi</h2>
        <dl class="checkout-summary">
            @foreach ($summary as [$label, $value])
                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
            @endforeach
        </dl>
    </section>

    <form method="POST" action="{{ $submitUrl }}" id="checkout-form">
        @csrf
        @foreach ($hiddenFields as $name => $value)
            @if ($value !== null && $value !== '')
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endif
        @endforeach

        @if (isset($availableVouchers))
            <section class="checkout-card">
                <h2>Pakai voucher</h2>
                @if ($availableVouchers->isEmpty())
                    <p class="checkout-muted">Belum ada voucher yang siap digunakan. Tukarkan poin di halaman Akun → Tukar Poin.</p>
                @else
                    <div class="checkout-voucher">
                        <label for="voucher-code">Pilih voucher yang kamu miliki</label>
                        <select id="voucher-code" name="voucher_code" data-subtotal="{{ $subtotal }}">
                            <option value="" data-discount="0" data-minimum="0">Tanpa voucher</option>
                            @foreach ($availableVouchers as $voucher)
                                <option
                                    value="{{ $voucher->code }}"
                                    data-discount="{{ $voucher->discount_amount }}"
                                    data-minimum="{{ $voucher->minimum_purchase }}"
                                    @selected(old('voucher_code') === $voucher->code)
                                    @disabled($subtotal < $voucher->minimum_purchase)
                                >{{ $voucher->name }} — potongan Rp{{ number_format($voucher->discount_amount, 0, ',', '.') }} (min. Rp{{ number_format($voucher->minimum_purchase, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                        <small id="voucher-hint">Voucher hanya dapat dipakai satu kali dan harus memenuhi minimal belanja.</small>
                    </div>
                @endif
                <div class="checkout-totals" id="checkout-totals" data-subtotal="{{ $subtotal }}">
                    <div><span>Subtotal</span><strong>Rp{{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                    <div class="discount"><span>Potongan voucher</span><strong id="checkout-discount">− Rp0</strong></div>
                    <div class="grand-total"><span>Total pembayaran</span><strong id="checkout-total">Rp{{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                </div>
            </section>
        @endif

        @if ($paymentMethod === 'Midtrans')
            <section class="checkout-card">
                <h2>Metode pembayaran online</h2>
                <p class="checkout-muted">Pilih kanal pembayaran. Pembayaran diproses aman melalui Midtrans.</p>
                <label class="checkout-option">
                    <input type="radio" name="payment_channel" value="ewallet" required @checked(old('payment_channel', 'ewallet') === 'ewallet')>
                    <span><strong>E-Wallet</strong><small>GoPay atau ShopeePay, jika tersedia pada akun dan transaksi Anda.</small></span>
                </label>
                <label class="checkout-option">
                    <input type="radio" name="payment_channel" value="qris" required @checked(old('payment_channel') === 'qris')>
                    <span><strong>QRIS</strong><small>Bayar dengan memindai kode QR dari aplikasi pembayaran yang mendukung QRIS.</small></span>
                </label>
                <label class="checkout-option">
                    <input type="radio" name="payment_channel" value="mbanking" required @checked(old('payment_channel') === 'mbanking')>
                    <span><strong>M-Banking / Transfer Bank</strong><small>Pilih bank dan instruksi pembayaran setelah diarahkan ke halaman Midtrans.</small></span>
                </label>
            </section>
        @else
            <section class="checkout-card">
                <h2>Pembayaran saldo</h2>
                <p class="checkout-muted">Saldo akan dipotong setelah Anda memasukkan PIN transaksi dan mengonfirmasi pesanan.</p>
                <label for="checkout-pin"><strong>PIN transaksi 6 digit</strong></label>
                <input class="checkout-pin" id="checkout-pin" name="transaction_pin" type="password" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required>
            </section>
        @endif

        <div class="checkout-actions">
            <a class="checkout-back" href="{{ url()->previous() }}">Ubah pesanan</a>
            <button class="checkout-button" type="submit">Konfirmasi dan lanjutkan</button>
        </div>
    </form>
</main>
@if (isset($availableVouchers) && $availableVouchers->isNotEmpty())
    <script>
        const voucherSelect = document.getElementById('voucher-code');
        const totals = document.getElementById('checkout-totals');
        const discountOutput = document.getElementById('checkout-discount');
        const totalOutput = document.getElementById('checkout-total');
        const voucherHint = document.getElementById('voucher-hint');
        const formatRupiah = (amount) => 'Rp' + new Intl.NumberFormat('id-ID').format(amount);

        const updateVoucherTotals = () => {
            const option = voucherSelect.selectedOptions[0];
            const subtotal = Number(totals.dataset.subtotal);
            const minimum = Number(option.dataset.minimum || 0);
            const discount = option.value && subtotal >= minimum ? Math.min(Number(option.dataset.discount), subtotal) : 0;
            discountOutput.textContent = '− ' + formatRupiah(discount);
            totalOutput.textContent = formatRupiah(subtotal - discount);
            voucherHint.textContent = option.value && subtotal < minimum
                ? 'Voucher belum memenuhi minimal belanja.'
                : 'Voucher hanya dapat dipakai satu kali dan harus memenuhi minimal belanja.';
        };

        voucherSelect.addEventListener('change', updateVoucherTotals);
        updateVoucherTotals();
    </script>
@endif
    @include('partials.cookie-consent')

</body>
</html>
