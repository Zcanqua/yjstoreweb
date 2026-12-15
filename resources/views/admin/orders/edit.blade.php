<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pesanan - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body{background:#111;color:#fff;font-family:Arial,sans-serif}
        .container{max-width:700px;margin:40px auto;padding:24px}
        .panel{background:#202020;padding:25px;border-radius:15px}
        label{display:block;margin-top:16px;margin-bottom:7px}
        input,select,textarea{width:100%;padding:12px;border-radius:8px;border:1px solid #444;background:#151515;color:#fff;box-sizing:border-box}
        button,a{display:inline-block;margin-top:20px;padding:12px 16px;border:0;border-radius:8px;text-decoration:none;cursor:pointer}
        button{background:#e53935;color:white}
        a{background:#383838;color:white}
        .error{color:#ff8585}
    </style>
</head>
<body class="admin-page">
<div class="container">
    <h1>Edit Pesanan</h1>
    <p>Nomor: {{ $order->order_number }}</p>

    <div class="panel">
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Game</label>
            <input name="game_name" value="{{ old('game_name', $order->game_name) }}" required maxlength="100">

            <label>Nama Produk</label>
            <input name="product_name" value="{{ old('product_name', $order->product_name) }}" required maxlength="150">

            <label>Detail Akun Game</label>
            <textarea name="product_detail" maxlength="255">{{ old('product_detail', $order->product_detail) }}</textarea>

            <label>Harga (Rupiah)</label>
            <input type="number" name="price" min="1" value="{{ old('price', $order->price) }}" required>

            <label>Metode Pembayaran</label>
            <select name="payment_method" required>
                @foreach (array_values(array_unique(['Saldo YJ Store', 'QRIS', 'GoPay', $order->payment_method])) as $method)
                    <option value="{{ $method }}" @selected(old('payment_method', $order->payment_method) == $method)>
                        {{ $method }}
                    </option>
                @endforeach
            </select>

            <label>Status Pesanan</label>
            <select name="status" required>
                @foreach (['pending', 'success', 'failed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $order->status) == $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('admin.orders.index') }}">Kembali</a>
        </form>
    </div>
</div>
    @include('partials.cookie-consent')

</body>
</html>