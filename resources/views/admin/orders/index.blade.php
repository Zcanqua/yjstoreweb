<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pesanan - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { background:#111; color:#fff; font-family:Arial,sans-serif; }
        .container { max-width:1200px; margin:35px auto; padding:20px; }
        .top { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; }
        .panel { background:#202020; padding:20px; border-radius:14px; margin-top:24px; overflow-x:auto; }
        table { width:100%; min-width:850px; border-collapse:collapse; }
        th,td { padding:13px; border-bottom:1px solid #393939; text-align:left; }
        th { color:#ff6868; }
        a,button { display:inline-block; padding:9px 12px; border:0; border-radius:7px; text-decoration:none; cursor:pointer; font-size:13px; }
        .primary { background:#e53935; color:#fff; }
        .secondary { background:#383838; color:#fff; }
        .danger { background:#a51f1f; color:#fff; }
        .success { background:#174d30; color:#a9ffc5; padding:6px 9px; border-radius:7px; }
        .pending { background:#584517; color:#ffe29a; padding:6px 9px; border-radius:7px; }
        .failed,.cancelled { background:#501e1e; color:#ffb2b2; padding:6px 9px; border-radius:7px; }
        .message { background:#174d30; padding:12px; border-radius:8px; margin-top:20px; }
        .actions { display:flex; gap:6px; align-items:center; }
        form { margin:0; }
        .pagination { margin-top:20px; }
    </style>
</head>
<body class="admin-page">
<div class="container">
    <div class="top">
        <div>
            <h1>Kelola Pesanan</h1>
            <p>YJ Store Admin</p>
        </div>
        <div>
            <a class="secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="secondary" href="{{ route('admin.top-ups.index') }}">Top-up Saldo</a>
            <a class="primary" href="{{ route('admin.orders.create') }}">+ Tambah Pesanan</a>
        </div>
    </div>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="message">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>No. Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Game</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Pemenuhan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan as $item)
                    <tr>
                        <td>{{ $item->order_number }}</td>
                        <td>{{ $item->user->username ?? 'Pengguna' }}</td>
                        <td>{{ $item->game_name }}</td>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="{{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->game_name === 'E-Wallet' ? ucfirst($item->fulfillment_status) : '—' }}</td>
                        <td>
                            <div class="actions">
                                <a class="secondary"
                                   href="{{ route('admin.orders.show', $item) }}">Detail</a>

                                <a class="primary"
                                   href="{{ route('admin.orders.edit', $item) }}">Edit</a>

                                <form action="{{ route('admin.orders.destroy', $item) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $pesanan->links() }}
        </div>
    </div>
</div>
    @include('partials.cookie-consent')

</body>
</html>