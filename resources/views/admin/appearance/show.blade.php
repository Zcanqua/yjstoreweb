<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $config['title'] }} | YJ Store Admin</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height:100vh; margin:0; padding:30px 18px; background:#000; color:#f6f6f8; font-family:Arial,sans-serif; }
        a { color:inherit; text-decoration:none; }
        .appearance-admin { width:min(100%,1080px); margin:auto; }
        .appearance-head { display:flex; align-items:flex-start; justify-content:space-between; gap:18px; margin-bottom:22px; }
        .appearance-head h1 { margin:0 0 7px; font-size:clamp(23px,4vw,32px); }
        .appearance-head p { margin:0; color:#92929f; font-size:13px; line-height:1.6; }
        .appearance-head a { flex:none; color:#ff858a; font-size:13px; }
        .appearance-nav { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px; padding:12px; border:1px solid #2b2b36; border-radius:13px; background:#15151c; }
        .appearance-nav a { padding:9px 12px; border-radius:8px; color:#aaaab6; font-size:12px; }
        .appearance-nav a:hover,.appearance-nav a.active { background:#ef343c18; color:#ff858a; }
        .appearance-panel { padding:22px; border:1px solid #2b2b36; border-radius:15px; background:#15151c; }
        .appearance-panel h2 { margin:0 0 6px; font-size:17px; }
        .appearance-panel > p { margin:0 0 19px; color:#92929f; font-size:12px; line-height:1.6; }
        .appearance-fields { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:15px; }
        .appearance-field { display:grid; align-content:start; gap:9px; color:#dedee5; font-size:12px; font-weight:700; }
        .appearance-field input[type=file] { width:100%; box-sizing:border-box; padding:10px; border:1px solid #2b2b36; border-radius:9px; background:#101015; color:white; font-size:11px; }
        .appearance-field input[type=color] { width:100%; height:43px; padding:4px; border:1px solid #2b2b36; border-radius:9px; background:#101015; }
        .appearance-preview { display:block; width:100%; height:130px; object-fit:cover; border:1px solid #2b2b36; border-radius:10px; background:#101015; }
        .appearance-remove { display:flex; align-items:center; gap:8px; color:#ff9a9e; font-size:10px; font-weight:500; }
        .appearance-remove input { width:16px; height:16px; margin:0; }
        .appearance-hint { color:#92929f; font-size:10px; font-weight:400; line-height:1.6; }
        .appearance-actions { display:flex; align-items:center; gap:12px; margin-top:20px; }
        .appearance-save { padding:11px 16px; border:0; border-radius:9px; background:#c7192b; color:white; font-weight:700; cursor:pointer; }
        .appearance-alert { margin-bottom:16px; padding:12px; border:1px solid #237147; border-radius:9px; background:#10251a; color:#a5f3c3; font-size:13px; }
        .appearance-error { margin-bottom:16px; color:#ff9da1; font-size:12px; }
        @media(max-width:600px) {
            body { padding:20px 12px; }
            .appearance-head { flex-direction:column; }
            .appearance-panel { padding:16px; }
        }
    </style>
</head>
<body class="admin-page">
<main class="appearance-admin">
    <header class="appearance-head">
        <div>
            <h1>{{ $config['title'] }}</h1>
            <p>{{ $config['description'] }}@if ($config['images']) Gambar logo maksimal 5 MB.@endif</p>
        </div>
        <a href="{{ route('admin.dashboard') }}">← Dashboard Admin</a>
    </header>

    <nav class="appearance-nav" aria-label="Pengaturan tampilan per halaman">
        @foreach ([
            'brand' => 'Logo Website',
            'home' => 'Beranda',
            'forum' => 'Forum',
            'ewallet' => 'E-Wallet',
        ] as $slug => $label)
            <a href="{{ route('admin.appearance.show', $slug) }}" class="{{ $page === $slug ? 'active' : '' }}" @if ($page === $slug) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    @if (session('success'))
        <div class="appearance-alert" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="appearance-error" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="appearance-panel">
        <h2>Pengaturan {{ str_replace('Tampilan ', '', $config['title']) }}</h2>
        <p>
            @if ($page === 'brand')
                Logo ini akan digunakan di seluruh area website yang menampilkan logo YJ.
            @elseif ($page === 'home')
                Background halaman menggunakan gambar bawaan; atur hanya warna kartu saldo jika diperlukan.
            @elseif ($page === 'forum')
                Atur warna header dan gambar atau warna card kategori.
            @else
                Atur logo yang digunakan pada pilihan layanan E-Wallet.
            @endif
        </p>

        <form action="{{ route('admin.appearance.update', $page) }}" method="POST" @if ($config['images']) enctype="multipart/form-data" @endif>
            @csrf
            <div class="appearance-fields">
                @foreach ($config['images'] as $field => $setting)
                    @php($currentImage = $appearance->get($setting['key']))
                    <label class="appearance-field">
                        {{ $setting['label'] }}
                        @if ($currentImage)
                            <img class="appearance-preview" src="{{ Storage::disk('public')->url($currentImage) }}" alt="{{ $setting['label'] }} saat ini">
                        @endif
                        <input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp">
                        <span class="appearance-hint">
                            @if ($page === 'brand')
                                Unggah logo transparan berformat PNG, JPG, atau WebP (maks. 5 MB).
                            @elseif ($page === 'ewallet')
                                Unggah logo layanan berformat PNG, JPG, atau WebP (maks. 5 MB). Logo akan tampil pada pilihan dan ringkasan E-Wallet.
                            @else
                                Kosongkan jika tidak ingin mengganti gambar.
                            @endif
                        </span>
                        @if ($currentImage)
                            <span class="appearance-remove">
                                <input type="checkbox" name="remove_{{ $field }}" value="1">
                                Hapus gambar dan gunakan tampilan bawaan
                            </span>
                        @endif
                    </label>
                @endforeach

                @foreach ($config['colors'] as $field => $setting)
                    <label class="appearance-field" for="{{ $field }}">
                        {{ $setting['label'] }}
                        <input
                            id="{{ $field }}"
                            type="color"
                            name="{{ $field }}"
                            value="{{ old($field, $appearance->get($setting['key'], $setting['default'])) }}"
                        >
                    </label>
                @endforeach
            </div>
            <div class="appearance-actions">
                <button class="appearance-save" type="submit">Simpan Tampilan</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
