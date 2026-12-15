<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pesanan - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body{background:#111;color:#fff;font-family:Arial,sans-serif}
        .container{max-width:750px;margin:40px auto;padding:24px}
        .panel{background:#202020;padding:25px;border-radius:15px}
        .item{padding:14px 0;border-bottom:1px solid #393939}
        .label{color:#aaa;font-size:13px;margin-bottom:6px}
        a{display:inline-block;margin-top:20px;margin-right:8px;padding:12px 16px;border-radius:8px;text-decoration:none;background:#e53935;color:white}
        .secondary{background:#383838}
        .message{padding:12px;border-radius:8px;background:#174d30;color:#a9ffc5}
        .fulfill{padding:12px;border:0;border-radius:8px;background:#17804a;color:#fff;cursor:pointer}
    </style>
</head>
<body class="admin-page">
<div class="container">
    <h1>Detail Pesanan</h1>

    <div class="panel">
        @if (session('success'))
            <p class="message">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <div class="message">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        @foreach ([
            'Nomor Pesanan' => $order->order_number,
            'Pelanggan' => $order->user->username ?? 'Pengguna',
            'Email' => $order->user->email ?? '-',
            'Game' => $order->game_name,
            'Produk' => $order->product_name,
            'Detail Akun' => $order->product_detail ?? '-',
            'Harga' => 'Rp' . number_format($order->price, 0, ',', '.'),
            'Metode Pembayaran' => $order->payment_method ?? '-',
            'Status' => ucfirst($order->status),
            'Tanggal Pesanan' => $order->created_at?->format('d-m-Y H:i') ?? '-',
            'Tanggal Pembayaran' => $order->paid_at?->format('d-m-Y H:i') ?? '-',
            ...($order->game_name === 'E-Wallet' ? [
                'Status pemenuhan' => $order->fulfillment_status === 'completed' ? 'Sudah dikirim' : 'Menunggu admin',
                'Tanggal dikirim' => $order->fulfilled_at?->format('d-m-Y H:i') ?? '-',
            ] : []),
        ] as $label => $value)
            <div class="item">
                <div class="label">{{ $label }}</div>
                <strong>{{ $value }}</strong>
            </div>
        @endforeach

        @if ($order->game_name === 'E-Wallet' && $order->status === 'success' && $order->fulfillment_status === 'pending')
            <form action="{{ route('admin.orders.fulfill-ewallet', $order) }}" method="POST">
                @csrf
                <button class="fulfill" type="submit" onclick="return confirm('Pastikan saldo sudah dikirim ke nomor tujuan. Tandai top-up selesai?')">
                    Tandai saldo sudah dikirim
                </button>
            </form>
        @endif

        <a href="{{ route('admin.orders.edit', $order) }}">Edit Pesanan</a>
        <a class="secondary" href="{{ route('admin.orders.index') }}">Kembali</a>
    </div>
</div>
    @include('partials.cookie-consent')

</body>
</html>