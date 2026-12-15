<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ikon Forum &amp; Logo Game | YJ Store Admin</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height:100vh; padding:32px 18px; background:#000; color:#f6f6f8; font-family:Arial,sans-serif; }
        .games-admin { max-width:1100px; margin:auto; }
        .games-head { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:22px; }
        .games-head h1 { margin:0 0 7px; }
        .games-head p { margin:0; color:#92929f; font-size:13px; }
        .games-list { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:15px; }
        .game-edit-card { padding:18px; border:1px solid #2b2b36; border-radius:15px; background:#15151c; }
        .game-edit-card h2 { margin:0 0 6px; font-size:17px; }
        .game-edit-card p { margin:0 0 14px; color:#92929f; font-size:12px; }
        .game-edit-card img { width:100%; height:130px; margin-bottom:12px; border-radius:10px; object-fit:cover; background:#0b0b0f; }
        .game-edit-card input { width:100%; margin-bottom:12px; color:#f6f6f8; }
        .game-edit-actions { display:flex; flex-wrap:wrap; gap:9px; margin-top:4px; }
        .game-edit-card button { padding:10px 14px; border:0; border-radius:8px; background:#ef343c; color:white; font-weight:700; cursor:pointer; }
        .game-edit-card button.secondary { border:1px solid #454551; background:#24242e; color:#ddd; }
        .game-admin-link { color:#ff656b; text-decoration:none; font-size:13px; }
        .game-admin-alert { margin-bottom:16px; padding:12px; border:1px solid #237147; border-radius:9px; background:#10251a; color:#a5f3c3; }
        .game-admin-error { margin-bottom:16px; color:#ff9da1; }
        .forum-global-icon-card { max-width:540px; margin-bottom:18px; }
        .forum-global-icon-preview { display:grid; width:100%; height:130px; margin-bottom:12px; place-items:center; border-radius:10px; background:#0b0b0f; object-fit:contain; }
        .forum-global-icon-fallback { font-size:42px; }
    </style>
</head>
<body class="admin-page">
<main class="games-admin">
    <header class="games-head">
        <div><h1>Ikon Forum &amp; Logo Game</h1><p>Atur ikon kategori Forum serta logo game untuk katalog dan halaman top up.</p></div>
        <a class="game-admin-link" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    @if (session('success'))<div class="game-admin-alert">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="game-admin-error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <article class="game-edit-card forum-global-icon-card">
        <h2>Ikon Forum Global</h2>
        <p>Ikon ini tampil untuk kategori Semua Game dan room diskusi global.</p>
        @if ($globalForumIcon)
            <img class="forum-global-icon-preview" src="{{ Storage::disk('public')->url($globalForumIcon) }}" alt="Ikon Forum Global">
        @else
            <div class="forum-global-icon-preview forum-global-icon-fallback" aria-hidden="true">🌐</div>
        @endif
        <form action="{{ route('admin.forum-icon.global.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label for="global-forum-icon">Pilih gambar ikon (maks. 2 MB)</label>
            <input id="global-forum-icon" type="file" name="icon" accept="image/jpeg,image/png,image/webp,image/gif" required>
            <div class="game-edit-actions">
                <button type="submit">Simpan Ikon Forum</button>
            </div>
        </form>
        @if ($globalForumIcon)
            <form action="{{ route('admin.forum-icon.global.destroy') }}" method="POST" onsubmit="return confirm('Hapus ikon khusus dan gunakan ikon global bawaan?')">
                @csrf
                @method('DELETE')
                <div class="game-edit-actions">
                    <button class="secondary" type="submit">Hapus &amp; Gunakan Default</button>
                </div>
            </form>
        @endif
    </article>

    <section class="games-list">
        @foreach ($games as $game)
            <article class="game-edit-card">
                @if ($game->logo_path)
                    <img src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="Logo {{ $game->name }}">
                @else
                    <div class="game-logo-placeholder" style="height:130px;margin-bottom:12px;border-radius:10px;background:#0b0b0f;display:grid;place-items:center">{{ $game->name }}</div>
                @endif
                <h2>{{ $game->name }}</h2>
                <p>{{ $game->description }} · {{ $game->currency }}</p>
                <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <label for="logo-{{ $game->id }}">Pilih gambar logo/ikon Forum (maks. 2 MB)</label>
                    <input id="logo-{{ $game->id }}" type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/gif">
                    <div class="game-edit-actions">
                        <button type="submit">Simpan Logo</button>
                        @if ($game->logo_path)
                            <button
                                type="submit"
                                name="remove_logo"
                                value="1"
                                class="secondary"
                                formnovalidate
                                onclick="return confirm('Hapus logo {{ $game->name }} dan gunakan ikon bawaan?')"
                            >Hapus &amp; Gunakan Default</button>
                        @endif
                    </div>
                </form>
            </article>
        @endforeach
    </section>
</main>
    @include('partials.cookie-consent')

</body>
</html>
