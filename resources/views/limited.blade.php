<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Limited Roblox - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .limited-page { width:min(94%,1100px); margin:28px auto 110px; }
        .limited-hero { display:flex; align-items:center; gap:18px; padding:24px; border-radius:18px; background:linear-gradient(125deg,#31215a,#8051be); color:white; }
        .limited-logo { width:68px; height:68px; flex:none; border-radius:15px; object-fit:cover; background:#fff; }
        .limited-hero h1 { margin:0 0 7px; font-size:25px; }
        .limited-hero p { margin:0; color:#eee5ff; font-size:13px; }
        .limited-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:15px; margin-top:20px; }
        .limited-item { overflow:hidden; border:1px solid #eceef2; border-radius:15px; background:white; }
        .limited-item img { display:block; width:100%; height:165px; object-fit:cover; background:#f7f8fb; }
        .limited-item-placeholder { display:grid; height:165px; place-items:center; background:#f2effa; color:#6743a5; font-weight:800; }
        .limited-item-info { padding:15px; }
        .limited-item-info small { color:#818898; }
        .limited-item-info h2 { margin:6px 0; font-size:16px; }
        .limited-item-info p { min-height:36px; margin:0; color:#818898; font-size:12px; }
        .limited-item-bottom { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:13px; }
        .limited-item-bottom strong { color:#57348c; }
        .limited-buy { display:inline-block; padding:9px 11px; border-radius:9px; background:#6842a8; color:white; font-size:12px; font-weight:700; text-decoration:none; }
        .limited-empty { margin-top:20px; padding:34px; border:1px dashed #d9d3e6; border-radius:14px; background:white; text-align:center; color:#696276; }
        .limited-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 14px;
            padding: 7px 10px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            background: rgba(17,19,26,.88);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body class="limited-catalog-page">
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

<main class="limited-page">
    <a class="limited-back" href="{{ route('game') }}">‹ Kembali</a>
    <section class="limited-hero">
        @if ($game->logo_path)
            <img class="limited-logo" src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="Logo Roblox">
        @else
            <div class="limited-logo catalog-logo-fallback">RB</div>
        @endif
        <div><h1>Item Limited Roblox</h1><p>Item Roblox dengan foto, detail, dan harga yang tersedia di katalog.</p></div>
    </section>

    @if ($products->isEmpty())
        <div class="limited-empty">
            Belum ada item limited Roblox yang tersedia.
            @auth
                @if (auth()->user()->role === 'admin')
                    <p><a href="{{ route('admin.products.create') }}">Tambah item limited dari dashboard admin.</a></p>
                @endif
            @endauth
        </div>
    @else
        <section class="limited-grid" aria-label="Katalog item limited Roblox">
            @foreach ($products as $product)
                <article class="limited-item">
                    @if ($product->image)
                        <img src="{{ Storage::disk('public')->url($product->image) }}" alt="{{ $product->product_name }}">
                    @else
                        <div class="limited-item-placeholder" aria-hidden="true">ITEM ROBLOX</div>
                    @endif
                    <div class="limited-item-info">
                        <small>Roblox · Item Limited</small>
                        <h2>{{ $product->product_name }}</h2>
                        <p>{{ $product->product_detail }}</p>
                        <div class="limited-item-bottom">
                            <strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong>
                            <a class="limited-buy" href="{{ route('games.topup', ['game' => 'roblox', 'type' => 'limited', 'product_id' => $product->id]) }}">Beli item</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</main>
    @include('partials.cookie-consent')

</body>
</html>
