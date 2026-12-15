<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | YJ Store</title>

    <style>
        :root {
            --bg: #000;
            --panel: #15151c;
            --border: #2b2b36;
            --red: #ef343c;
            --text: #f6f6f8;
            --muted: #92929f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 24px;
            color: #ff656b;
            text-decoration: none;
            font-size: 13px;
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
            line-height: 1.7;
        }

        .card {
            margin-top: 25px;
            padding: 28px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 18px;
        }

        .section-title {
            margin: 0 0 7px;
            font-size: 18px;
        }

        .section-description {
            margin: 0 0 25px;
            color: var(--muted);
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: bold;
        }

        .hint {
            color: var(--muted);
            font-size: 11px;
            font-weight: normal;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            color: white;
            background: #0d0d12;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            font-size: 13px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--red);
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        select option {
            background: #15151c;
        }

        .alert {
            padding: 14px;
            margin-top: 20px;
            color: #ff9da1;
            background: #351a1d;
            border: 1px solid #713036;
            border-radius: 10px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-block;
            padding: 13px 18px;
            border: 0;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-cancel {
            color: white;
            background: #292933;
        }

        .btn-save {
            color: white;
            background: var(--red);
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .card {
                padding: 20px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('asset/responsive.css') }}">
</head>

<body class="admin-page">
    <main class="container">
        <a href="{{ route('admin.products.index') }}" class="back">
            ← Kembali ke Daftar Produk
        </a>

        <header>
            <div class="eyebrow">YJ Store / Product Management</div>
            <h1>Edit Produk</h1>
            <div class="subtitle">
                Perbarui informasi produk yang sudah tersimpan.
            </div>
        </header>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card">
            <h2 class="section-title">Informasi Produk</h2>
            <p class="section-description">
                Produk: {{ $product->product_name }}
            </p>

            <form action="{{ route('admin.products.update', $product) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="field">
                        <label for="game_name">Game / Kategori *</label>
                        <select id="game_name" name="game_name" required>
                            @foreach ($games as $game)
                                <option value="{{ $game->name }}" data-slug="{{ $game->slug }}" {{ old('game_name', $product->game_name) === $game->name ? 'selected' : '' }}>
                                    {{ $game->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="product_type">Jenis Produk *</label>
                        <select id="product_type" name="product_type" required>
                            <option value="topup" {{ old('product_type', $product->product_type) === 'topup' ? 'selected' : '' }}>Paket top up</option>
                            <option value="limited" {{ old('product_type', $product->product_type) === 'limited' ? 'selected' : '' }}>Item Limited Roblox</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="product_name">Nama Produk *</label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            value="{{ old('product_name', $product->product_name) }}"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="field full">
                        <label for="product_detail">Detail Produk</label>
                        <textarea
                            id="product_detail"
                            name="product_detail"
                            maxlength="255"
                            placeholder="Masukkan detail produk"
                        >{{ old('product_detail', $product->product_detail) }}</textarea>
                    </div>

                    <div class="field">
                        <label for="price">Harga (Rupiah) *</label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="1"
                            step="1"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="is_active">Status Produk *</label>
                        <select id="is_active" name="is_active" required>
                            <option value="1"
                                {{ (string) old('is_active', (int) $product->is_active) === '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0"
                                {{ (string) old('is_active', (int) $product->is_active) === '0' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="field full">
                        <label for="image">Foto produk</label>
                        @if ($product->image)
                            <img src="{{ Storage::disk('public')->url($product->image) }}" alt="Foto {{ $product->product_name }}" style="width:120px;height:80px;object-fit:cover;border-radius:8px">
                            <label style="display:flex;align-items:center;gap:8px;margin-top:10px">
                                <input type="checkbox" name="remove_image" value="1" style="width:auto">
                                Hapus foto dan gunakan tampilan bawaan
                            </label>
                        @endif
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                        >
                        <span class="hint">
                            Pilih foto baru untuk mengganti foto saat ini. Maksimal 4 MB.
                        </span>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>
    </main>
    <script>
        const gameSelect = document.getElementById('game_name');
        const typeSelect = document.getElementById('product_type');
        function updateProductTypes() {
            const isRoblox = gameSelect.selectedOptions[0]?.dataset.slug === 'roblox';
            const limitedOption = typeSelect.querySelector('option[value="limited"]');
            limitedOption.hidden = !isRoblox;
            if (!isRoblox && typeSelect.value === 'limited') typeSelect.value = 'topup';
        }
        gameSelect.addEventListener('change', updateProductTypes);
        updateProductTypes();
    </script>
    @include('partials.cookie-consent')

</body>
</html>