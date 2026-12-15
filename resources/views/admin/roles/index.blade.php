<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Role Admin | YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        * { box-sizing: border-box; }
        body { min-height:100vh; margin:0; padding:32px 18px; background:#000; color:#f6f6f8; font-family:Arial,sans-serif; }
        .roles-admin { max-width:1100px; margin:auto; }
        .roles-head { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:22px; }
        .roles-head h1 { margin:0 0 7px; }
        .roles-head p { margin:0; color:#92929f; font-size:13px; }
        .roles-link { color:#ff656b; text-decoration:none; font-size:13px; }
        .roles-panel { overflow-x:auto; border:1px solid #2b2b36; border-radius:15px; background:#15151c; }
        .roles-notice,.roles-alert,.roles-error { margin-bottom:16px; padding:13px 15px; border-radius:10px; font-size:13px; }
        .roles-notice { border:1px solid #60491e; background:#fbbf240b; color:#e7d49e; }
        .roles-alert { border:1px solid #237147; background:#10251a; color:#a5f3c3; }
        .roles-error { border:1px solid #ef343c55; background:#ef343c14; color:#ff9da1; }
        .roles-table { width:100%; min-width:700px; border-collapse:collapse; text-align:left; }
        .roles-table th,.roles-table td { padding:15px 18px; border-bottom:1px solid #2b2b36; vertical-align:middle; }
        .roles-table th { color:#92929f; font-size:11px; text-transform:uppercase; letter-spacing:.6px; }
        .roles-table td { font-size:13px; }
        .roles-table tr:last-child td { border-bottom:0; }
        .role-badge { display:inline-block; padding:6px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .role-admin { background:#ef343c20; color:#ff858a; }
        .role-user { background:#24242e; color:#c5c5ce; }
        .role-actions { display:flex; justify-content:flex-end; align-items:center; flex-wrap:wrap; gap:7px; }
        .role-form { display:flex; }
        .role-button { padding:9px 12px; border:0; border-radius:8px; background:#ef343c; color:#fff; font-weight:700; cursor:pointer; }
        .role-button.revoke { border:1px solid #454551; background:#24242e; color:#ddd; }
        .role-button.ban { border:1px solid #8e252b; background:#3a1519; color:#ff9da1; }
        .role-button.unban { border:1px solid #237147; background:#10251a; color:#a5f3c3; }
        .role-self { color:#92929f; font-size:11px; }
        .user-status { display:inline-block; padding:6px 9px; border-radius:20px; background:#10251a; color:#a5f3c3; font-size:11px; font-weight:700; }
        .user-status.banned { background:#3a1519; color:#ff9da1; }
        .pagination { padding:16px; }
        @media(max-width:650px) {
            body { padding:20px 10px; }
            .roles-table th,.roles-table td { padding:11px 8px; }
            .roles-table th:nth-child(2),.roles-table td:nth-child(2) { display:none; }
            .roles-table td { font-size:12px; }
            .role-actions { justify-content:flex-start; }
            .role-button { padding:8px; font-size:10px; }
        }
    </style>
</head>
<body class="admin-page">
<main class="roles-admin">
    <header class="roles-head">
        <div>
            <h1>Kelola Role Admin & Pengguna</h1>
            <p>Atur akses admin dan status akun pengguna dengan aman.</p>
        </div>
        <a class="roles-link" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    <div class="roles-notice">
        Akun yang dijadikan admin dapat mengelola toko. Admin terakhir tidak dapat diturunkan role-nya. Pengguna yang diblokir tidak dapat login sampai blokir dibuka; akun admin dan akun yang sedang digunakan tidak dapat diblokir.
    </div>
    @if (session('success'))<div class="roles-alert" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="roles-error" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <section class="roles-panel">
        <table class="roles-table">
            <thead>
                <tr>
                    <th>Nama akun</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align:right">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                {{ $user->role === 'admin' ? 'Admin' : 'Pengguna' }}
                            </span>
                        </td>
                        <td>
                            <span class="user-status {{ $user->is_banned ? 'banned' : '' }}">
                                {{ $user->is_banned ? 'Diblokir' : 'Aktif' }}
                            </span>
                        </td>
                        <td>
                            @if ($user->id === auth()->id())
                                <span class="role-self">Akun Anda</span>
                            @else
                                <div class="role-actions">
                                    <form class="role-form" action="{{ route('admin.roles.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="role" value="{{ $user->role === 'admin' ? 'user' : 'admin' }}">
                                        <button class="role-button {{ $user->role === 'admin' ? 'revoke' : '' }}" type="submit">
                                            {{ $user->role === 'admin' ? 'Cabut Admin' : 'Jadikan Admin' }}
                                        </button>
                                    </form>
                                    @if ($user->role === 'user')
                                        @if ($user->is_banned)
                                            <form class="role-form" action="{{ route('admin.users.unban', $user) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="role-button unban" type="submit">Buka Blokir</button>
                                            </form>
                                        @else
                                            <form class="role-form" action="{{ route('admin.users.ban', $user) }}" method="POST" onsubmit="return confirm('Blokir akun ini? Pengguna tidak dapat login sampai blokir dibuka.')">
                                                @csrf
                                                <button class="role-button ban" type="submit">Blokir</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada akun pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $users->links() }}</div>
    </section>
</main>
    @include('partials.cookie-consent')

</body>
</html>
