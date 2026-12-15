<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ikon Kategori | YJ Store Admin</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height:100vh; padding:32px 18px; background:#000; color:#f6f6f8; font-family:Arial,sans-serif; }
        .category-icons-admin { max-width:1100px; margin:auto; }
        .category-icons-head { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:22px; }
        .category-icons-head h1 { margin:0 0 7px; }
        .category-icons-head p { margin:0; color:#92929f; font-size:13px; }
        .category-icons-list { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:15px; }
        .category-icon-card { padding:18px; border:1px solid #2b2b36; border-radius:15px; background:#15151c; }
        .category-icon-card h2 { margin:0 0 14px; font-size:17px; }
        .category-icon-preview { display:grid; width:88px; height:88px; margin-bottom:14px; place-items:center; border-radius:18px; background:#24242e; font-size:40px; }
        .category-icon-preview img { width:100%; height:100%; border-radius:inherit; object-fit:cover; }
        .category-icon-card input { width:100%; margin:8px 0 12px; color:#f6f6f8; }
        .category-icon-card button { padding:10px 14px; border:0; border-radius:8px; background:#ef343c; color:white; font-weight:700; cursor:pointer; }
        .category-icon-card button.secondary { border:1px solid #454551; background:#24242e; color:#ddd; }
        .category-icons-link { color:#ff656b; text-decoration:none; font-size:13px; }
        .category-icons-alert { margin-bottom:16px; padding:12px; border:1px solid #237147; border-radius:9px; background:#10251a; color:#a5f3c3; }
        .category-icons-error { margin-bottom:16px; color:#ff9da1; }
        .category-icon-help { margin:0; color:#92929f; font-size:12px; }
    </style>
</head>
<body class="admin-page">
<main class="category-icons-admin">
    <header class="category-icons-head">
        <div><h1>Ikon Kategori Home</h1><p>Upload gambar ikon yang ditampilkan pada setiap kategori di halaman utama.</p></div>
        <a class="category-icons-link" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    @if (session('success'))<div class="category-icons-alert" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="category-icons-error" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <section class="category-icons-list">
        @foreach ($categories as $key => $category)
            <article class="category-icon-card">
                <h2>{{ $category['label'] }}</h2>
                <div class="category-icon-preview">
                    @if ($category['icon_path'])
                        <img src="{{ Storage::disk('public')->url($category['icon_path']) }}" alt="Ikon {{ $category['label'] }}">
                    @else
                        <span aria-hidden="true">{{ $category['fallback'] }}</span>
                    @endif
                </div>
                <form action="{{ route('admin.category-icons.update', $key) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <label for="icon-{{ $key }}">Pilih gambar ikon (PNG, JPG, WebP, maks. 2 MB)</label>
                    <input id="icon-{{ $key }}" type="file" name="icon" accept="image/jpeg,image/png,image/webp,image/gif" required>
                    <p class="category-icon-help">Ikon game dan logo produk tidak terpengaruh oleh pengaturan ini.</p>
                    <button type="submit">Simpan Ikon</button>
                </form>
                @if ($category['icon_path'])
                    <form action="{{ route('admin.category-icons.destroy', $key) }}" method="POST" style="margin-top:10px">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="secondary"
                            onclick="return confirm('Hapus ikon {{ $category['label'] }} dan gunakan ikon bawaan?')"
                        >Hapus &amp; Gunakan Default</button>
                    </form>
                @endif
            </article>
        @endforeach
    </section>
</main>
    @include('partials.cookie-consent')

</body>
</html>
