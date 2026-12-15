<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slide Home | YJ Store Admin</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height:100vh; padding:32px 18px; background:#000; color:#f6f6f8; font-family:Arial,sans-serif; }
        .slides-admin { max-width:1100px; margin:auto; }
        .slides-head { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:22px; }
        .slides-head h1 { margin:0 0 7px; }
        .slides-head p { margin:0; color:#92929f; font-size:13px; }
        .slides-link { color:#ff656b; text-decoration:none; font-size:13px; }
        .slides-alert { margin-bottom:16px; padding:12px; border:1px solid #237147; border-radius:9px; background:#10251a; color:#a5f3c3; }
        .slides-error { margin-bottom:16px; color:#ff9da1; }
        .slides-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(320px,1fr)); gap:15px; }
        .slide-card { padding:18px; border:1px solid #2b2b36; border-radius:15px; background:#15151c; }
        .slide-card h2 { margin:0 0 14px; font-size:17px; }
        .slide-preview { display:flex; align-items:center; gap:13px; min-height:115px; margin-bottom:15px; padding:15px; border-radius:12px; background:linear-gradient(120deg,#8f1634,#e32663); background-position:center; background-size:cover; }
        .slide-preview img { width:82px; height:82px; flex:none; border-radius:10px; object-fit:cover; }
        .slide-fields { display:grid; gap:11px; }
        .slide-fields label { display:grid; gap:6px; color:#dddde5; font-size:12px; font-weight:700; }
        .slide-fields input,.slide-fields textarea,.slide-fields select { width:100%; min-height:40px; padding:9px 10px; border:1px solid #383844; border-radius:8px; background:#101016; color:#f6f6f8; font:inherit; font-size:13px; }
        .slide-fields textarea { min-height:68px; resize:vertical; }
        .slide-fields input[type="checkbox"] { width:16px; min-height:16px; }
        .slide-checkbox { display:flex!important; align-items:center; gap:8px!important; }
        .slide-fields small { color:#92929f; font-size:11px; font-weight:400; }
        .slide-actions { display:flex; gap:9px; margin-top:14px; }
        .slide-actions button { min-height:40px; padding:9px 13px; border:0; border-radius:8px; background:#ef343c; color:white; font-weight:700; cursor:pointer; }
        .slide-actions .delete { border:1px solid #454551; background:#24242e; color:#ffb1b5; }
        .slides-empty { padding:20px; border:1px dashed #454551; border-radius:12px; color:#a3a3af; }
        .slides-help { margin:0 0 18px; color:#92929f; font-size:12px; line-height:1.6; }
        @media(max-width:520px) { body { padding:22px 13px; } .slides-head { align-items:flex-start; } .slides-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body class="admin-page">
<main class="slides-admin">
    <header class="slides-head">
        <div><h1>Slide Halaman Home</h1><p>Kelola banner promo yang tampil bergantian di halaman utama.</p></div>
        <a class="slides-link" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    @if (session('success'))<div class="slides-alert" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="slides-error" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <section class="slide-card" style="margin-bottom:18px">
        <h2>Tambah slide</h2>
        <p class="slides-help">Gambar JPG, PNG, atau WebP maksimal 4 MB. Tombol tautan dapat ditambahkan secara opsional.</p>
        <form action="{{ route('admin.home-slides.store') }}" method="POST" enctype="multipart/form-data" class="slide-fields">
            @csrf
            <label>Teks tombol (opsional)
                <input name="action_label" value="{{ old('action_label') }}" maxlength="40" placeholder="Lihat promo">
            </label>
            <label>Link tombol (opsional, URL https/http atau path internal seperti /game)
                <input name="action_url" value="{{ old('action_url') }}" maxlength="2048" placeholder="/game">
            </label>
            <label>Gambar banner (wajib saat menambah)
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
            </label>
            <label>Urutan tampil
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999" required>
            </label>
            <input type="hidden" name="is_active" value="0">
            <label class="slide-checkbox"><input type="checkbox" name="is_active" value="1" checked> Tampilkan di home</label>
            <div class="slide-actions"><button type="submit">＋ Tambahkan Slide</button></div>
        </form>
    </section>

    <h2 style="margin:26px 0 13px">Slide terdaftar</h2>
    @if ($slides->isEmpty())
        <div class="slides-empty">Belum ada slide admin. Banner bawaan toko tetap ditampilkan sampai slide pertama dibuat.</div>
    @else
        <section class="slides-grid">
            @foreach ($slides as $slide)
                <article class="slide-card">
                    <h2>Slide #{{ $slide->id }} · {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</h2>
                    <div class="slide-preview" @if ($slide->image_path) style="background-image:linear-gradient(90deg,#25050ddd,#25050544),url('{{ Storage::disk('public')->url($slide->image_path) }}')" @endif>
                        @if ($slide->image_path)
                            <img src="{{ Storage::disk('public')->url($slide->image_path) }}" alt="Pratinjau {{ $slide->title }}">
                        @endif
                    </div>
                    <form action="{{ route('admin.home-slides.update', $slide) }}" method="POST" enctype="multipart/form-data" class="slide-fields">
                        @csrf
                        @method('PUT')
                        <label>Teks tombol (opsional)
                            <input name="action_label" value="{{ $slide->action_label }}" maxlength="40">
                        </label>
                        <label>Link tombol (opsional)
                            <input name="action_url" value="{{ $slide->action_url }}" maxlength="2048" placeholder="/game">
                        </label>
                        <label>Ganti gambar
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                        </label>
                        @if ($slide->image_path)
                            <label class="slide-checkbox"><input type="checkbox" name="remove_image" value="1"> Hapus gambar dan gunakan latar warna</label>
                        @endif
                        <label>Urutan tampil
                            <input type="number" name="sort_order" value="{{ $slide->sort_order }}" min="0" max="999" required>
                        </label>
                        <input type="hidden" name="is_active" value="0">
                        <label class="slide-checkbox"><input type="checkbox" name="is_active" value="1" @checked($slide->is_active)> Tampilkan di home</label>
                        <div class="slide-actions"><button type="submit">Simpan Perubahan</button></div>
                    </form>
                    <form action="{{ route('admin.home-slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Hapus slide ini dari halaman home?')">
                        @csrf
                        @method('DELETE')
                        <div class="slide-actions"><button type="submit" class="delete">Hapus Slide</button></div>
                    </form>
                </article>
            @endforeach
        </section>
    @endif
</main>
    @include('partials.cookie-consent')

</body>
</html>
