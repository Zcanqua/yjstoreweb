<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pesanan - YJ Store</title>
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
    <h1>Tambah Pesanan</h1>
    <div class="panel">
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST">
            @csrf

            <label>Pelanggan</label>
            <select name="user_id" required>
                <option value="">Pilih pelanggan</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                        {{ $user->username }} — {{ $user->email }}
                    </option>
                @endforeach
            </select>

            <label>Nama Game</label>
            <input name="game_name" value="{{ old('game_name') }}" required maxlength="100">

            <label>Nama Produk</label>
            <input name="product_name" value="{{ old('product_name') }}" required maxlength="150">

            <label>Detail Akun Game (opsional)</label>
            <textarea name="product_detail" maxlength="255">{{ old('product_detail') }}</textarea>

            <label>Harga (Rupiah)</label>
            <input type="number" name="price" min="1" value="{{ old('price') }}" required>

            <label>Metode Pembayaran</label>
            <select name="payment_method" required>
                @foreach (['Saldo YJ Store', 'QRIS', 'GoPay'] as $method)
                    <option value="{{ $method }}" @selected(old('payment_method') == $method)>
                        {{ $method }}
                    </option>
                @endforeach
            </select>

            <label>Status Pesanan</label>
            <select name="status" required>
                <option value="pending" @selected(old('status', 'pending') == 'pending')>Pending</option>
                <option value="success" @selected(old('status') == 'success')>Success</option>
                <option value="failed" @selected(old('status') == 'failed')>Failed</option>
                <option value="cancelled" @selected(old('status') == 'cancelled')>Cancelled</option>
            </select>

            <button type="submit">Simpan Pesanan</button>
            <a href="{{ route('admin.orders.index') }}">Kembali</a>
        </form>
    </div>
</div>
    @include('partials.cookie-consent')

</body>
</html>