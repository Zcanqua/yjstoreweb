<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            --yellow: #fbbf24;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', Arial, sans-serif;
        }

        a { text-decoration: none; color: inherit; }
        button { font: inherit; }

        .layout { min-height: 100vh; }

        .sidebar {
            width: 255px;
            position: fixed;
            inset: 0 auto 0 0;
            background: #101015;
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
            overflow-y: auto;
            transition: transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 30px;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: linear-gradient(135deg, #ff555c, #a90010);
            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 6px 25px #ef343c30;
        }

        .brand h2 { font-size: 19px; margin: 0; letter-spacing: -.5px; }
        .brand p { color: var(--muted); font-size: 11px; margin: 5px 0 0; }

        .nav-label {
            color: #777784;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 28px 12px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 10px;
            color: #aaaab6;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover, .nav-link.active {
            background: linear-gradient(100deg, #ef343c25, #ef343c08);
            color: white;
        }

        .nav-link.active {
            border: 1px solid #ef343c35;
        }

        .nav-icon { width: 22px; text-align: center; font-size: 17px; }

        .nav-group {
            margin-bottom: 6px;
            border: 1px solid transparent;
            border-radius: 12px;
        }

        .nav-group[open] {
            border-color: #2b2b36;
            background: #ffffff04;
        }

        .nav-group summary {
            display: flex;
            min-height: 45px;
            align-items: center;
            gap: 13px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #aaaab6;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            list-style: none;
        }

        .nav-group summary::-webkit-details-marker { display: none; }
        .nav-group summary::after { margin-left: auto; color: #777784; content: "⌄"; font-size: 15px; }
        .nav-group[open] summary::after { content: "⌃"; }
        .nav-group summary:hover,
        .nav-group[open] summary,
        .nav-group.active summary { color: white; }
        .nav-group.active summary { background: linear-gradient(100deg, #ef343c18, #ef343c05); }
        .nav-submenu { display: grid; gap: 3px; padding: 0 7px 8px 31px; }
        .nav-sublink { padding: 9px 10px; border-radius: 8px; color: #92929f; font-size: 11px; }
        .nav-sublink:hover,
        .nav-sublink.active { background: #ef343c14; color: #ff858a; }

        .sidebar-bottom { margin-top: auto; }

        .admin-mini {
            background: var(--panel);
            border: 1px solid var(--border);
            padding: 13px;
            border-radius: 12px;
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 15px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            overflow: hidden;
            border-radius: 11px;
            background: #ef343c22;
            border: 1px solid #ef343c45;
            color: #ff777c;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .avatar img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-mini strong { display: block; font-size: 12px; }
        .admin-mini small { display: block; color: var(--muted); margin-top: 5px; font-size: 10px; }

        .logout {
            width: 100%;
            color: #ff777c;
            background: #ef343c10;
            border: 1px solid #ef343c30;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            text-align: left;
        }

        .main {
            margin-left: 255px;
            padding: 30px 36px 45px;
            max-width: 1800px;
        }

        .topbar {
    background: linear-gradient(135deg, #211b0c, #30250d);
    border: 1px solid #66501b;
    border-radius: 18px;
    padding: 24px 28px;
    box-shadow: 0 8px 30px rgba(212, 160, 23, 0.08);
}

        
.eyebrow {
    color: #d4a017 !important;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.page-title {
    color: #f5c542 !important;
    font-size: clamp(25px, 3vw, 32px);
    margin: 9px 0;
    letter-spacing: -1px;
}

.subtitle {
    color: #d6bd75 !important;
    font-size: 13px;
    line-height: 1.7;
}


        .top-actions { display: flex; align-items: center; gap: 10px; }

        .date-chip {
            border: 1px solid var(--border);
            background: var(--panel);
            padding: 12px 14px;
            border-radius: 10px;
            color: #ffd36b;
            font-size: 12px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 16px;
            border: 0;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s, opacity .2s;
        }

        .btn:hover { transform: translateY(-2px); opacity: .9; }
        .btn-red { color: white; background: linear-gradient(120deg, #fa444b, #c71825); box-shadow: 0 5px 18px #ef343c20; }
        .btn-dark { color: #ddd; background: #24242e; border: 1px solid var(--border); }

        .welcome {
            position: relative;
            overflow: hidden;
            padding: 28px;
            border-radius: 18px;
            background: linear-gradient(115deg, #3a1119, #1d1219 60%, #17151d);
            border: 1px solid #63212b;
            margin-bottom: 25px;
        }

        .welcome::after {
            content: "YJ";
            position: absolute;
            right: 30px;
            top: -32px;
            font-size: 170px;
            font-weight: 800;
            color: #ffffff08;
            pointer-events: none;
        }

        .welcome h2 { margin: 0 0 10px; font-size: 22px; }
        .welcome p { max-width: 520px; color: #c5aeb2; font-size: 13px; line-height: 1.8; margin: 0; }
        .welcome .btn { margin-top: 20px; position: relative; z-index: 1; }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 30px 0 17px;
        }

        .section-heading h2 { font-size: 16px; margin: 0; }
        .section-heading p { color: var(--muted); font-size: 11px; margin: 7px 0 0; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .stat-card {
            padding: 21px;
            background: linear-gradient(145deg, #191920, #131319);
            border: 1px solid var(--border);
            border-radius: 15px;
            min-width: 0;
            transition: transform .2s, border-color .2s;
        }

        .stat-card:hover { transform: translateY(-3px); border-color: #484854; }

        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .stat-label { color: var(--muted); font-size: 12px; }
        .stat-icon { width: 39px; height: 39px; display: grid; place-items: center; border-radius: 11px; font-size: 18px; }
        .icon-red { color: #ff6b71; background: #ef343c20; }
        .icon-yellow { color: #ffd36b; background: #fbbf2418; }
        .icon-green { color: #62e7b2; background: #36d39918; }
        .icon-blue { color: #78aaff; background: #4385ff18; }

        .stat-number { font-size: 30px; font-weight: 800; letter-spacing: -1px; margin: 20px 0 8px; }
        .stat-foot { color: var(--muted); font-size: 11px; }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 280px;
            gap: 18px;
            margin-top: 26px;
            align-items: start;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            min-width: 0;
        }

        .panel-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .panel-header h3 { font-size: 14px; margin: 0; }
        .panel-header p { font-size: 11px; color: var(--muted); margin: 6px 0 0; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 620px; }
        th { color: #888894; font-size: 10px; text-transform: uppercase; letter-spacing: .8px; font-weight: 600; }
        th, td { padding: 15px 18px; text-align: left; border-bottom: 1px solid #282831; }
        td { font-size: 11px; color: #dedee5; }
        tbody tr:hover { background: #ffffff04; }
        tbody tr:last-child td { border-bottom: 0; }

        .order-id { color: #ff777c; font-weight: 700; }
        .product-name { font-weight: 600; }
        .subtext { display: block; color: var(--muted); margin-top: 5px; font-size: 10px; }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 20px;
            padding: 6px 9px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .status.success { color: var(--green); background: #36d39912; }
        .status.pending { color: var(--yellow); background: #fbbf2412; }
        .status.failed, .status.cancelled { color: #ff777c; background: #ef343c12; }

        .table-footer {
            padding: 15px 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .table-footer span { color: var(--muted); font-size: 11px; }

        .quick-panel { padding: 20px; }
        .quick-panel h3 { margin: 0 0 7px; font-size: 14px; }
        .quick-panel > p { color: var(--muted); font-size: 11px; line-height: 1.7; margin: 0 0 18px; }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-top: 1px solid var(--border);
        }

        .quick-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #252530;
            border-radius: 11px;
            font-size: 17px;
        }

        .quick-link strong { display: block; font-size: 11px; }
        .quick-link small { display: block; margin-top: 5px; color: var(--muted); font-size: 10px; }
        .arrow { margin-left: auto; color: #777784; }

        .notice {
            margin-top: 17px;
            border: 1px solid #60491e;
            background: #fbbf240b;
            padding: 15px;
            border-radius: 12px;
        }

        .notice strong { color: #ffd36b; font-size: 11px; }
        .notice p { color: #b7a887; font-size: 10px; line-height: 1.7; margin-bottom: 0; }

        .balance-test-form { display: grid; gap: 10px; margin-top: 15px; }
        .balance-test-form label { color: var(--muted); font-size: 10px; }
        .balance-test-form input { width: 100%; margin-top: 6px; padding: 11px; border: 1px solid var(--border); border-radius: 9px; background: #101015; color: white; }
        .balance-test-form .btn { width: 100%; justify-content: center; }
        .flash.error { background: #ef343c14; border-color: #ef343c55; color: #ff9a9e; }

        .empty { text-align: center; padding: 30px; color: var(--muted); }
        .empty span { display: block; font-size: 28px; margin-bottom: 10px; }
        .flash { padding: 14px 16px; margin-bottom: 20px; border-radius: 10px; background: #36d39914; border: 1px solid #36d39940; color: #8df0c7; font-size: 12px; }
        .unlock-button { padding: 8px 10px; border: 1px solid #ef343c55; border-radius: 8px; background: #ef343c16; color: #ff9a9e; font-size: 10px; font-weight: 700; cursor: pointer; }
        .user-agent { display: block; max-width: 420px; overflow-wrap: anywhere; white-space: normal; }

        .mobile-menu {
            display: none;
            border: 1px solid var(--border);
            background: var(--panel);
            color: white;
            border-radius: 9px;
            padding: 10px 12px;
            cursor: pointer;
        }

        .overlay { display: none; }

        @media (max-width: 1200px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .content-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 760px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .overlay.show { display: block; position: fixed; inset: 0; background: #000a; z-index: 9; }
            .main { margin-left: 0; padding: 20px 15px 35px; }
            .mobile-menu { display: inline-block; }
            .topbar { align-items: flex-start; }
            .top-actions { flex-wrap: wrap; justify-content: flex-end; }
            .date-chip { display: none; }
            .welcome { padding: 22px; }
            .welcome::after { right: 8px; font-size: 115px; top: -5px; }
            .stats { gap: 10px; }
            .stat-card { padding: 15px; }
            .stat-number { font-size: 25px; }
            .stat-label { font-size: 10px; }
            .stat-icon { width: 32px; height: 32px; }
            .section-heading { margin-top: 24px; }
        }

        @media (max-width: 390px) {
            .stats { grid-template-columns: 1fr; }
            .topbar { gap: 10px; }
            .page-title { font-size: 24px; }
            .top-actions .btn { padding: 10px; font-size: 10px; }
        }
    </style>
</head>
<body class="admin-page">

<div class="layout">
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            <div class="brand-logo">
                @if ($siteLogoPath)
                    <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="Logo YJ Store">
                @else
                    YJ
                @endif
            </div>
            <div>
                <h2>YJ STORE</h2>
                <p>ADMINISTRATION PANEL</p>
            </div>
        </a>

        <div class="nav-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">▦</span> Dashboard
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link">
            <span class="nav-icon">▤</span> Kelola Pesanan
        </a>

        <a href="{{ route('admin.top-ups.index') }}" class="nav-link {{ request()->routeIs('admin.top-ups.*') ? 'active' : '' }}">
            <span class="nav-icon">↻</span> Top-up Saldo
        </a>

        <details class="nav-group {{ request()->routeIs('admin.products.*', 'admin.games.*', 'admin.category-icons.*') ? 'active' : '' }}"
            {{ request()->routeIs('admin.products.*', 'admin.games.*', 'admin.category-icons.*') ? 'open' : '' }}>
            <summary><span class="nav-icon">▣</span> Katalog</summary>
            <div class="nav-submenu">
                <a href="{{ route('admin.products.index') }}" class="nav-sublink {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Kelola Produk</a>
                <a href="{{ route('admin.games.index') }}" class="nav-sublink {{ request()->routeIs('admin.games.*') ? 'active' : '' }}">Game & Logo</a>
                <a href="{{ route('admin.category-icons.index') }}" class="nav-sublink {{ request()->routeIs('admin.category-icons.*') ? 'active' : '' }}">Ikon Kategori</a>
            </div>
        </details>

        <details class="nav-group {{ request()->routeIs('admin.appearance.*', 'admin.home-slides.*') ? 'active' : '' }}"
            {{ request()->routeIs('admin.appearance.*', 'admin.home-slides.*') ? 'open' : '' }}>
            <summary><span class="nav-icon">▧</span> Tampilan</summary>
            <div class="nav-submenu">
                <a href="{{ route('admin.appearance.show', 'brand') }}" class="nav-sublink {{ request()->routeIs('admin.appearance.show') && request()->route('page') === 'brand' ? 'active' : '' }}">Logo Website</a>
                <a href="{{ route('admin.appearance.show', 'home') }}" class="nav-sublink {{ request()->routeIs('admin.appearance.show') && request()->route('page') === 'home' ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('admin.appearance.show', 'forum') }}" class="nav-sublink {{ request()->routeIs('admin.appearance.show') && request()->route('page') === 'forum' ? 'active' : '' }}">Forum</a>
                <a href="{{ route('admin.appearance.show', 'ewallet') }}" class="nav-sublink {{ request()->routeIs('admin.appearance.show') && request()->route('page') === 'ewallet' ? 'active' : '' }}">E-Wallet</a>
                <a href="{{ route('admin.home-slides.index') }}" class="nav-sublink {{ request()->routeIs('admin.home-slides.*') ? 'active' : '' }}">Slide Home</a>
            </div>
        </details>

        <details class="nav-group {{ request()->routeIs('admin.roles.*', 'admin.chats.*', 'admin.login-lockouts.*') ? 'active' : '' }}"
            {{ request()->routeIs('admin.roles.*', 'admin.chats.*', 'admin.login-lockouts.*') ? 'open' : '' }}>
            <summary><span class="nav-icon">♙</span> Pengguna & Dukungan</summary>
            <div class="nav-submenu">
                <a href="{{ route('admin.roles.index') }}" class="nav-sublink {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Role & Status Akun</a>
                <a href="{{ route('admin.chats.index') }}" class="nav-sublink {{ request()->routeIs('admin.chats.*') ? 'active' : '' }}">Live Chat</a>
                <a href="{{ route('admin.dashboard') }}#login-lockouts" class="nav-sublink">Penguncian Login ({{ $loginLockouts->count() }})</a>
            </div>
        </details>

        <div class="nav-label">LAINNYA</div>

        <a href="{{ url('/') }}" class="nav-link">
            <span class="nav-icon">⌂</span> Lihat Toko
        </a>

        <div class="sidebar-bottom">
            <div class="admin-mini">
                <div class="avatar">
                    @if (auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="">
                    @else
                        {{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <strong>{{ auth()->user()->username }}</strong>
                    <small>Administrator</small>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">↪ &nbsp; Keluar dari Admin</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <div class="eyebrow">YJ Store</div>
                <h1 class="page-title">Dashboard Admin</h1>
            </div>

            <div class="top-actions">
                <button class="mobile-menu" type="button" onclick="toggleSidebar()">☰</button>
                <div class="date-chip">◷ &nbsp; {{ now()->translatedFormat('d M Y') }}</div>
                <a class="btn btn-red" href="{{ route('admin.orders.create') }}">＋ Pesanan Baru</a>
            </div>
        </header>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="section-heading">
            <div>
                <h2>Ringkasan Toko</h2>
                <p>Statistik berdasarkan data yang tersimpan di database.</p>
            </div>
        </div>

        <section class="stats">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total Pesanan</span>
                    <span class="stat-icon icon-red">▤</span>
                </div>
                <div class="stat-number">{{ number_format($totalPesanan) }}</div>
                <div class="stat-foot">Seluruh pesanan yang tercatat</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Menunggu Proses</span>
                    <span class="stat-icon icon-yellow">◷</span>
                </div>
                <div class="stat-number">{{ number_format($pesananPending) }}</div>
                <div class="stat-foot">Pesanan berstatus pending</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Pesanan Berhasil</span>
                    <span class="stat-icon icon-green">✓</span>
                </div>
                <div class="stat-number">{{ number_format($pesananBerhasil) }}</div>
                <div class="stat-foot">Pesanan berstatus success</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Transaksi Isi Saldo</span>
                    <span class="stat-icon icon-blue">↗</span>
                </div>
                <div class="stat-number">{{ number_format($totalTopUp) }}</div>
                <div class="stat-foot">Seluruh permintaan isi saldo</div>
            </div>
        </section>

        <div class="content-grid">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h3>Pesanan Terbaru</h3>
                        <p>10 pesanan terakhir dari pelanggan.</p>
                    </div>
                    <a class="btn btn-dark" href="{{ route('admin.orders.index') }}">Lihat Semua →</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesananTerbaru as $pesanan)
                                <tr>
                                    <td>
                                        <span class="order-id">{{ $pesanan->order_number }}</span>
                                        <span class="subtext">{{ $pesanan->created_at?->format('d/m/Y H:i') }}</span>
                                    </td>
                                    <td>{{ $pesanan->user->username ?? 'Pengguna' }}</td>
                                    <td>
                                        <span class="product-name">{{ $pesanan->product_name }}</span>
                                        <span class="subtext">{{ $pesanan->game_name }}</span>
                                    </td>
                                    <td>Rp{{ number_format($pesanan->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="status {{ $pesanan->status }}">
                                            {{ match ($pesanan->status) {
                                                'success' => 'Berhasil',
                                                'pending' => 'Menunggu',
                                                'failed' => 'Gagal',
                                                'cancelled' => 'Dibatalkan',
                                                default => ucfirst($pesanan->status),
                                            } }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty">
                                            <span>▤</span>
                                            Belum ada pesanan di YJ Store.
                                            <br><br>
                                            <a class="btn btn-red" href="{{ route('admin.orders.create') }}">
                                                Buat Pesanan
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span>Menampilkan maksimal 10 pesanan terbaru</span>
                    <a href="{{ route('admin.orders.index') }}" class="order-id">Buka daftar →</a>
                </div>
            </section>

            <aside>
                <section class="panel quick-panel">
                    <h3>Akses Cepat</h3>
                    <p>Pintasan untuk mengelola aktivitas toko.</p>

                    <a href="{{ route('admin.orders.index') }}" class="quick-link">
                        <span class="quick-icon">▤</span>
                        <span>
                            <strong>Kelola Pesanan</strong>
                            <small>Lihat dan ubah pesanan</small>
                        </span>
                        <span class="arrow">→</span>
                    </a>

                    <a href="{{ route('admin.orders.create') }}" class="quick-link">
                        <span class="quick-icon">＋</span>
                        <span>
                            <strong>Tambah Pesanan</strong>
                            <small>Buat pesanan baru</small>
                        </span>
                        <span class="arrow">→</span>
                    </a>

                    <a href="{{ route('admin.top-ups.index') }}" class="quick-link">
                        <span class="quick-icon">↻</span>
                        <span>
                            <strong>Top-up Saldo</strong>
                            <small>Lihat pembayaran isi saldo terbaru</small>
                        </span>
                        <span class="arrow">→</span>
                    </a>

                    <a href="{{ route('transaksi') }}" class="quick-link">
                        <span class="quick-icon">↗</span>
                        <span>
                            <strong>Riwayat Transaksi</strong>
                            <small>Lihat transaksi akun</small>
                        </span>
                        <span class="arrow">→</span>
                    </a>

                    <a href="{{ url('/') }}" class="quick-link">
                        <span class="quick-icon">⌂</span>
                        <span>
                            <strong>Buka Halaman Toko</strong>
                            <small>Lihat tampilan pelanggan</small>
                        </span>
                        <span class="arrow">→</span>
                    </a>
                </section>

                <section class="panel quick-panel" style="margin-top:17px">
                    <h3>Sesuaikan Saldo Pengguna</h3>
                    <p>Pilih akun pelanggan untuk menambah atau mengurangi saldo, atau akun admin sendiri untuk menambahkan saldo. Setiap perubahan tercatat di riwayat transaksi.</p>
                    <form action="{{ route('admin.balance.update') }}" method="POST" class="balance-test-form">
                        @csrf
                        @method('PUT')
                        <label for="balance-user">Akun tujuan saldo
                            <select
                                id="balance-user"
                                name="user_id"
                                required
                                style="width:100%;margin-top:6px;padding:11px;border:1px solid var(--border);border-radius:9px;background:#101015;color:white"
                            >
                                <option value="">Pilih akun</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                        @if ($user->id === auth()->id()) Akun admin saya — @endif{{ $user->username }} — {{ $user->email }} (Rp{{ number_format($user->balance, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label for="balance-direction">Tindakan
                            <select
                                id="balance-direction"
                                name="direction"
                                required
                                style="width:100%;margin-top:6px;padding:11px;border:1px solid var(--border);border-radius:9px;background:#101015;color:white"
                            >
                                <option value="credit" @selected(old('direction', 'credit') === 'credit')>Tambahkan saldo</option>
                                <option value="debit" @selected(old('direction') === 'debit')>Kurangi saldo</option>
                            </select>
                        </label>
                        <label for="balance-amount">Nominal (rupiah)
                            <input
                                id="balance-amount"
                                type="number"
                                name="amount"
                                min="1"
                                step="1"
                                value="{{ old('amount') }}"
                                placeholder="Contoh: 50000"
                                required
                            >
                        </label>
                        <button class="btn btn-red" type="submit">Simpan Perubahan Saldo</button>
                    </form>
                </section>

                <section class="notice">
                    <strong>⚠ Perhatian Pembayaran</strong>
                    <p>
                        Periksa bukti pembayaran sebelum mengonfirmasi transaksi
                        eksternal. Perubahan status di dashboard ini belum
                        terhubung dengan gateway pembayaran.
                    </p>
                </section>
            </aside>
        </div>

        <section class="panel" id="login-lockouts" style="margin-top:24px">
            <div class="panel-header">
                <div>
                    <h3>Penguncian Login Aktif</h3>
                    <p>Data perangkat dan jaringan berasal dari User-Agent serta IP yang dikirim browser.</p>
                </div>
            </div>
            <div class="table-wrap">
                <table style="min-width:1050px">
                    <thead>
                        <tr>
                            <th>Email Akun</th>
                            <th>Percobaan</th>
                            <th>Perangkat</th>
                            <th>Browser</th>
                            <th>IP</th>
                            <th>User-Agent</th>
                            <th>Dibuka Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loginLockouts as $lockout)
                            <tr>
                                <td><span class="order-id">{{ $lockout->email }}</span></td>
                                <td>{{ $lockout->failed_attempts }}</td>
                                <td>{{ $lockout->device }}</td>
                                <td>{{ $lockout->browser }}</td>
                                <td>{{ $lockout->ip_address ?? '—' }}</td>
                                <td><span class="subtext user-agent">{{ $lockout->user_agent ?? 'Tidak tersedia' }}</span></td>
                                <td>{{ \Illuminate\Support\Carbon::parse($lockout->locked_until)->format('d/m/Y H:i') }}</td>
                                <td>
                                    <form
                                        action="{{ route('admin.login-lockouts.unlock', $lockout->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Buka kunci login untuk {{ $lockout->email }}?')"
                                    >
                                        @csrf
                                        <button class="unlock-button" type="submit">Buka Kunci</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty">Tidak ada penguncian login aktif.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div style="text-align:center;color:#656572;font-size:10px;margin-top:35px;">
            © {{ date('Y') }} YJ Store · Admin Panel
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('show');
    }
</script>
    @include('partials.cookie-consent')


</body>
</html>