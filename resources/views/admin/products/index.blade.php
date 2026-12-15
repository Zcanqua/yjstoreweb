<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | YJ Store</title>

    <style>
        :root {
            --bg: #000;
            --panel: #15151c;
            --panel2: #1b1b24;
            --border: #2b2b36;
            --red: #ef343c;
            --text: #f6f6f8;
            --muted: #92929f;
            --green: #36d399;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            padding: 35px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .eyebrow {
            color: #ff656b;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        h1 {
            margin: 10px 0;
            font-size: 30px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 17px;
            border: 0;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-red {
            background: var(--red);
            color: white;
        }

        .btn-secondary {
            background: #292933;
            color: white;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-header h2 {
            margin: 0;
            font-size: 18px;
        }

        .count {
            color: var(--muted);
            font-size: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 17px 12px;
            border-bottom: 1px solid #25252e;
            font-size: 13px;
        }

        tbody tr:hover {
            background: var(--panel2);
        }

        .product-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .game-name {
            color: var(--muted);
            font-size: 12px;
        }

        .price {
            color: #f5c542;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .active {
            background: #123c30;
            color: var(--green);
        }

        .inactive {
            background: #3c2023;
            color: #ff777d;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .btn-small {
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 12px;
        }

        .btn-edit {
            background: #292933;
            color: white;
        }

        .btn-delete {
            background: #3c2023;
            color: #ff777d;
        }

        .alert {
            background: #123c30;
            color: var(--green);
            padding: 14px 17px;
            border: 1px solid #23634f;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .empty {
            padding: 45px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty strong {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-size: 17px;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            color: white;
        }

        @media (max-width: 700px) {
            .container {
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 25px;
            }

            .panel {
                padding: 15px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('asset/responsive.css') }}">
</head>

<body class="admin-page">
    <main class="container">
        <header class="topbar">
            <div>
                <div class="eyebrow">YJ Store / Management</div>
                <h1>Kelola Produk Game</h1>
                <div class="subtitle">
                    Tambahkan produk, atur harga, dan kelola katalog game kamu.
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary">
                    ← Dashboard
                </a>

                <a href="{{ route('admin.products.create') }}"
                   class="btn btn-red">
                    + Tambah Produk
                </a>
            </div>
        </header>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <section class="panel">
            <div class="panel-header">
                <h2>Daftar Produk</h2>

                <div class="count">
                    Total {{ $produk->total() }} produk
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Produk</th>
                            <th>Detail</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produk as $item)
                            <tr>
                                <td>{{ $produk->firstItem() + $loop->index }}</td>

                                <td>
                                    <div class="product-name">
                                        {{ $item->product_name }}
                                    </div>

                                    <div class="game-name">
                                        {{ $item->game_name }} · {{ $item->product_type === 'limited' ? 'Item Limited Roblox' : 'Top Up' }}
                                    </div>
                                    @if ($item->image)
                                        <img src="{{ Storage::disk('public')->url($item->image) }}" alt="Foto {{ $item->product_name }}" style="width:64px;height:48px;object-fit:cover;border-radius:7px;margin-top:8px">
                                    @endif
                                </td>

                                <td>
                                    {{ $item->product_detail ?: '-' }}
                                </td>

                                <td class="price">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($item->is_active)
                                        <span class="status active">Aktif</span>
                                    @else
                                        <span class="status inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.products.edit', $item) }}"
                                           class="btn btn-small btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.products.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-small btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty">
                                        <strong>Belum ada produk</strong>
                                        Tambahkan produk game pertama kamu untuk mulai mengisi katalog.
                                        <br><br>

                                        <a href="{{ route('admin.products.create') }}"
                                           class="btn btn-red">
                                            + Tambah Produk Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $produk->links() }}
            </div>
        </section>
    </main>
    @include('partials.cookie-consent')

</body>
</html>