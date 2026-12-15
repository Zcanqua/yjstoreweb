<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Top-up Saldo - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { background:#111; color:#fff; font-family:Arial,sans-serif; }
        .container { max-width:1300px; margin:35px auto; padding:20px; }
        .top { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; }
        .panel { background:#202020; padding:20px; border-radius:14px; margin-top:24px; overflow-x:auto; }
        table { width:100%; min-width:1050px; border-collapse:collapse; }
        th,td { padding:13px; border-bottom:1px solid #393939; text-align:left; }
        th { color:#ff6868; }
        a { display:inline-block; padding:9px 12px; border-radius:7px; color:#fff; text-decoration:none; font-size:13px; }
        .secondary { background:#383838; }
        .success,.pending,.failed,.cancelled { display:inline-block; padding:6px 9px; border-radius:7px; }
        .success { background:#174d30; color:#a9ffc5; }
        .pending { background:#584517; color:#ffe29a; }
        .failed,.cancelled { background:#501e1e; color:#ffb2b2; }
        .muted { color:#aaa; font-size:12px; }
        .empty { padding:24px; text-align:center; color:#aaa; }
        .pagination { margin-top:20px; }
        .approve-form { margin-top:8px; }
        .approve-button { border:0; border-radius:7px; padding:8px 10px; background:#b7791f; color:#fff; font-weight:700; cursor:pointer; }
        .message { padding:12px; border-radius:8px; margin-top:16px; }
        .message-success { background:#174d30; color:#a9ffc5; }
        .message-error { background:#501e1e; color:#ffb2b2; }
    </style>
</head>
<body class="admin-page">
<main
    class="container"
    id="admin-top-ups"
    data-updates-url="{{ route('admin.top-ups.updates', absolute: false) }}"
    data-page="{{ $topUps->currentPage() }}"
>
    <header class="top">
        <div>
            <h1>Top-up Saldo</h1>
            <p>Riwayat isi saldo pelanggan. Status diperbarui otomatis.</p>
        </div>
        <a class="secondary" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    <p id="top-up-refresh-status" class="muted" role="status">Memuat status terbaru...</p>
    @if (session('success'))
        <div class="message message-success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="message message-error" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Referensi</th>
                    <th>Nominal</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Waktu Dibayar</th>
                    <th>Disetujui Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="top-up-rows">
                @forelse ($topUps as $topUp)
                    <tr>
                        <td>{{ $topUp->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            {{ $topUp->user->username }}
                            <div class="muted">{{ $topUp->user->email }}</div>
                        </td>
                        <td>{{ $topUp->payment_reference ?? '-' }}</td>
                        <td>Rp{{ number_format($topUp->amount, 0, ',', '.') }}</td>
                        <td>
                            {{ $topUp->payment_method }}
                            <div class="muted">
                                {{ match ($topUp->payment_channel) {
                                    'ewallet' => 'E-Wallet',
                                    'qris' => 'QRIS',
                                    'mbanking' => 'M-Banking / Transfer Bank',
                                    default => '—',
                                } }}
                            </div>
                        </td>
                        <td><span class="{{ $topUp->status }}">{{ match ($topUp->status) {
                            'success' => 'Berhasil',
                            'failed' => 'Gagal',
                            'cancelled' => 'Dibatalkan',
                            default => 'Menunggu',
                        } }}</span></td>
                        <td>{{ $topUp->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td>{{ $topUp->creditedBy?->username ?? '—' }}</td>
                        <td>
                            @if ($topUp->payment_method === 'Midtrans' && $topUp->status === 'pending')
                                <form
                                    action="{{ route('admin.top-ups.approve', $topUp) }}"
                                    method="POST"
                                    onsubmit="return confirm('Pastikan transaksi ini sudah berstatus settlement/berhasil di dashboard Midtrans. Persetujuan akan langsung menambahkan saldo dan tidak dapat dibatalkan. Lanjutkan?')"
                                >
                                    @csrf
                                    <button class="approve-button" type="submit">Setujui & Kreditkan</button>
                                </form>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="9">Belum ada top-up saldo.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">{{ $topUps->links() }}</div>
    </section>
</main>
<script>
(() => {
    const page = document.getElementById('admin-top-ups');
    const rows = document.getElementById('top-up-rows');
    const refreshStatus = document.getElementById('top-up-refresh-status');
    const channelLabels = {
        ewallet: 'E-Wallet',
        qris: 'QRIS',
        mbanking: 'M-Banking / Transfer Bank'
    };
    const statusLabels = {
        pending: 'Menunggu',
        success: 'Berhasil',
        failed: 'Gagal',
        cancelled: 'Dibatalkan'
    };

    function cell(primary, secondary) {
        const td = document.createElement('td');
        td.textContent = primary;
        if (secondary) {
            const detail = document.createElement('div');
            detail.className = 'muted';
            detail.textContent = secondary;
            td.append(detail);
        }
        return td;
    }

    function renderTopUp(topUp) {
        const row = document.createElement('tr');
        row.dataset.topUpId = topUp.id;
        row.append(
            cell(topUp.created_at),
            cell(topUp.user_name, topUp.user_email),
            cell(topUp.reference),
            cell('Rp' + new Intl.NumberFormat('id-ID').format(topUp.amount)),
            cell(topUp.payment_method, channelLabels[topUp.payment_channel] || '—')
        );

        const statusCell = document.createElement('td');
        const badge = document.createElement('span');
        badge.className = topUp.status;
        badge.textContent = statusLabels[topUp.status] || topUp.status;
        statusCell.append(badge);
        row.append(statusCell, cell(topUp.paid_at === '-' ? '—' : topUp.paid_at));
        row.append(cell(topUp.credited_by));

        const actionCell = document.createElement('td');
        if (topUp.approve_url) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = topUp.approve_url;
            form.className = 'approve-form';
            form.addEventListener('submit', event => {
                if (!window.confirm('Pastikan transaksi ini sudah berstatus settlement/berhasil di dashboard Midtrans. Persetujuan akan langsung menambahkan saldo dan tidak dapat dibatalkan. Lanjutkan?')) {
                    event.preventDefault();
                }
            });

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = document.querySelector('meta[name="csrf-token"]').content;
            const button = document.createElement('button');
            button.className = 'approve-button';
            button.type = 'submit';
            button.textContent = 'Setujui & Kreditkan';
            form.append(csrf, button);
            actionCell.append(form);
        } else {
            actionCell.textContent = '—';
        }
        row.append(actionCell);
        return row;
    }

    async function refreshTopUps() {
        const url = new URL(page.dataset.updatesUrl, window.location.origin);
        url.searchParams.set('page', page.dataset.page);
        const response = await fetch(url, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        });
        if (!response.ok) throw new Error('Daftar top-up tidak dapat diperbarui.');

        const data = await response.json();
        const fragment = document.createDocumentFragment();
        data.top_ups.forEach(topUp => fragment.append(renderTopUp(topUp)));
        if (data.top_ups.length === 0) {
            const row = document.createElement('tr');
            const empty = document.createElement('td');
            empty.className = 'empty';
            empty.colSpan = 9;
            empty.textContent = 'Belum ada top-up saldo.';
            row.append(empty);
            fragment.append(row);
        }
        rows.replaceChildren(fragment);
        refreshStatus.textContent = 'Status diperbarui otomatis setiap 5 detik.';
    }

    async function pollTopUps() {
        try {
            await refreshTopUps();
        } catch {
            refreshStatus.textContent = 'Koneksi terputus — status mencoba diperbarui kembali.';
        } finally {
            window.setTimeout(pollTopUps, 5000);
        }
    }

    pollTopUps();
})();
</script>
    @include('partials.cookie-consent')
</body>
</html>
