<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
            padding: 25px 16px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            background: linear-gradient(135deg, #7f0000, #e53935);
            color: white;
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 22px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .header p {
            opacity: .9;
            font-size: 14px;
        }

        .history-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 14px;
        }

        .back {
            display: inline-block;
            padding: 11px 16px;
            border: 1px solid #6f0713;
            border-radius: 12px;
            background: linear-gradient(135deg, #5f0000, #8f1425);
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 7px 18px #5f000024;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .back:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px #5f000033;
        }

        .back:focus-visible {
            outline: 3px solid #e53935;
            outline-offset: 3px;
        }

        .filters {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filters a {
            padding: 10px 14px;
            background: white;
            color: #444;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 13px;
        }

        .filters a.active {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        .transaction {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 13px;
            display: grid;
            grid-template-columns: 52px minmax(0, 1fr) auto;
            align-items: start;
            gap: 15px;
            box-shadow: 0 3px 12px #00000008;
        }

        .transaction .info h3,
        .transaction .info p,
        .transaction .status,
        .transaction .price {
            color: #000 !important;
        }

        .transaction .btn-detail {
            color: #fff !important;
        }

        .transaction-receipt {
            display: flex;
            justify-content: flex-end;
            grid-column: 3;
            grid-row: 2;
            width: auto;
        }

        .transaction .icon {
            grid-column: 1;
            grid-row: 1 / span 2;
        }

        .transaction .info {
            grid-column: 2;
            grid-row: 1;
            width: auto;
        }

        .transaction .price {
            grid-column: 3;
            grid-row: 1;
            width: auto;
        }

        .receipt-download {
            display: inline-block;
            padding: 9px 13px;
            border-radius: 9px;
            background: linear-gradient(125deg, #7f0000, #e53935);
            color: #fff;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f0;
            font-size: 25px;
        }

        .info {
            flex: 1;
            min-width: 0;
        }

        .info h3 {
            font-size: 15px;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
            white-space: normal;
            line-height: 1.35;
        }

        .info p {
            font-size: 12px;
            color: #777;
            margin-top: 4px;
            overflow-wrap: anywhere;
            white-space: normal;
            line-height: 1.45;
        }

        .price {
            color: #dc2626;
            font-weight: bold;
            margin-bottom: 7px;
            text-align: right;
        }

        .status {
            display: inline-block;
            font-size: 11px;
            font-weight: bold;
            padding: 6px 9px;
            border-radius: 20px;
        }

        .status.success {
            background: #dcfce7;
            color: #15803d;
        }

        .status.pending {
            background: #fef3c7;
            color: #a16207;
        }

        .status.failed,
        .status.cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            background: white;
            text-align: center;
            padding: 50px 20px;
            border-radius: 15px;
            color: #777;
        }

        .empty .emoji {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: #333;
            margin-bottom: 8px;
        }

        @media (max-width: 520px) {
            body {
                padding: 15px 10px;
            }

            .header {
                padding: 22px;
            }

            .transaction {
                padding: 14px 11px;
                gap: 10px;
                grid-template-columns: 42px minmax(0, 1fr);
            }

            .icon {
                width: 42px;
                height: 42px;
                font-size: 20px;
            }

            .transaction .icon {
                grid-row: 1;
            }

            .transaction .info {
                grid-column: 2;
                grid-row: 1;
            }

            .transaction .price {
                grid-column: 2;
                grid-row: 2;
                justify-self: start;
                text-align: left;
                margin: 0;
            }

            .transaction-receipt {
                grid-column: 2;
                grid-row: 3;
                justify-content: flex-start;
            }

            .info h3 {
                font-size: 13px;
            }

            .price {
                font-size: 13px;
            }
        }

        @media (max-width: 900px) {
            body.transaction-page {
                padding-bottom: 100px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('asset/responsive.css') }}?v={{ filemtime(public_path('asset/responsive.css')) }}">
    @vite(['resources/css/app.css'])
</head>

<body class="transaction-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
<div class="container">

    <div class="header">
        <h1>Riwayat Transaksi</h1>
    </div>

    <div class="history-actions">
        <a href="{{ route('home') }}" class="back">← Kembali ke Beranda</a>
    </div>
    
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    @php
        $statusAktif = request('status');
        $jenisAktif = request('jenis');
    @endphp

    <div class="filters">
        <a href="{{ route('transaksi') }}"
           class="{{ !$statusAktif && !$jenisAktif ? 'active' : '' }}">
            Semua
        </a>

        <a href="{{ route('transaksi', ['jenis' => 'game']) }}"
           class="{{ $jenisAktif === 'game' ? 'active' : '' }}">
            Pembelian Game
        </a>

        <a href="{{ route('transaksi', ['jenis' => 'saldo']) }}"
           class="{{ $jenisAktif === 'saldo' ? 'active' : '' }}">
            Isi Saldo
        </a>

        <a href="{{ route('transaksi', ['status' => 'success']) }}"
           class="{{ $statusAktif === 'success' ? 'active' : '' }}">
            Berhasil
        </a>

        <a href="{{ route('transaksi', ['status' => 'pending']) }}"
           class="{{ $statusAktif === 'pending' ? 'active' : '' }}">
            Pending
        </a>

        <a href="{{ route('transaksi', ['status' => 'failed']) }}"
           class="{{ $statusAktif === 'failed' ? 'active' : '' }}">
            Gagal
        </a>
    </div>

    @php
        $daftarTransaksi = $transaksi->filter(function ($item) use ($statusAktif, $jenisAktif) {
            $sesuaiStatus = !$statusAktif || $item->status === $statusAktif;

            $sesuaiJenis = !$jenisAktif
                || ($jenisAktif === 'game' && $item->jenis === 'Pembelian Game')
                || ($jenisAktif === 'saldo' && in_array($item->jenis, ['Isi Saldo', 'Penyesuaian Saldo'], true));

            return $sesuaiStatus && $sesuaiJenis;
        });
    @endphp

    
@forelse ($daftarTransaksi as $item)
    <div class="transaction">

        <div class="icon">
            {{ $item->jenis === 'Pembelian Game' ? '🎮' : ($item->jenis === 'Penyesuaian Saldo' ? '↕' : '💳') }}
        </div>

        <div class="info">
            <h3>
                @if ($item->jenis === 'Isi Saldo')
                    Isi Saldo YJ Store
                @elseif ($item->jenis === 'Penyesuaian Saldo')
                    {{ $item->direction === 'debit' ? 'Pengurangan Saldo oleh Admin' : 'Penambahan Saldo oleh Admin' }}
                @else
                    {{ $item->game_name . ' - ' . $item->product_name }}
                @endif
            </h3>

            <p>
                No. Transaksi:
                {{ $item->order_number ?? $item->payment_reference ?? $item->reference ?? 'TOPUP-' . $item->id }}
            </p>

            @if ($item->jenis === 'Pembelian Game' && $item->product_detail)
                <p>{{ $item->product_detail }}</p>
            @endif

            <p>
                {{ $item->tanggal_transaksi
                    ? $item->tanggal_transaksi->format('d M Y, H:i')
                    : '-' }}
                · {{ $item->payment_method ?? 'Belum ditentukan' }}
            </p>

            <span class="status {{ $item->status }}">
                {{ match ($item->status) {
                    'success' => 'Berhasil',
                    'pending' => 'Menunggu Pembayaran',
                    'failed' => 'Gagal',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($item->status),
                } }}
            </span>

            @if ($item->jenis === 'Pembelian Game')
                <div>
                    <a href="{{ route('pesanan.show', $item->id) }}"
                       class="btn-detail">
                        Lihat Detail
                    </a>
                </div>
            @elseif ($item->status === 'pending' && $item->payment_url)
                <div>
                    <a href="{{ $item->payment_url }}" class="btn-detail" rel="noopener noreferrer">
                        Lanjutkan Pembayaran
                    </a>
                </div>
            @endif
        </div>

        <div class="price">
            {{ $item->jenis === 'Pembelian Game' || ($item->jenis === 'Penyesuaian Saldo' && $item->direction === 'debit') ? '−' : '+' }}Rp{{ number_format($item->nominal, 0, ',', '.') }}
        </div>

        <div class="transaction-receipt">
            <a class="receipt-download"
               href="{{ route('transaksi.receipt', ['type' => $item->receipt_type, 'id' => $item->id]) }}">
                Unduh Struk PDF
            </a>
        </div>

    </div>
@empty
    <div class="transaction-empty">
        <div style="font-size: 42px;">📋</div>
        <h3>Belum Ada Transaksi</h3>
        <p>Transaksi pembelian game atau isi saldo kamu akan muncul di sini.</p>
    </div>
@endforelse


</div>
    @include('partials.cookie-consent')

</body>
</html>