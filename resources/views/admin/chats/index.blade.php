<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Chat Admin | YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height: 100vh; padding: 32px 18px; background: #000; color: #f5f6fa; font-family: Arial, sans-serif; }
        .admin-chat-wrap { max-width: 1050px; margin: auto; }
        .admin-chat-head, .admin-chat-row { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .admin-chat-head { margin-bottom: 22px; }
        .admin-chat-head h1 { margin: 0 0 6px; font-size: 27px; }
        .admin-chat-head p, .chat-muted { margin: 0; color: #818898; font-size: 13px; }
        .admin-chat-card { overflow: hidden; border: 1px solid #e7e9ef; border-radius: 16px; background: white; }
        .admin-chat-row { padding: 18px 20px; border-bottom: 1px solid #eceef2; color: #202431; text-decoration: none; }
        .admin-chat-row:last-child { border-bottom: 0; }
        .admin-chat-row:hover { background: #fff8f8; }
        .admin-chat-row strong { display: block; margin-bottom: 5px; }
        .admin-chat-row small { display: block; color: #818898; }
        .chat-status { padding: 6px 9px; border-radius: 20px; background: #fff0f1; color: #c7192b; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .chat-status.active { background: #dcfce7; color: #166534; }
        .chat-empty { padding: 45px 20px; text-align: center; color: #818898; }
        .chat-back { color: #c7192b; text-decoration: none; font-size: 13px; font-weight: 700; }
        @media (max-width: 560px) { .admin-chat-row { align-items: flex-start; } .admin-chat-head { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body class="admin-page">
<main
    class="admin-chat-wrap"
    id="admin-chat-inbox"
    data-updates-url="{{ route('admin.chats.updates', absolute: false) }}"
    data-page="{{ $conversations->currentPage() }}"
>
    <header class="admin-chat-head">
        <div>
            <h1>Inbox Live Chat</h1>
            <p>Pesan pelanggan yang meminta bantuan langsung dari admin.</p>
        </div>
        <a class="chat-back" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </header>

    <p id="chat-refresh-status" class="chat-muted" role="status">Inbox diperbarui otomatis.</p>
    <section class="admin-chat-card" id="chat-conversations">
        @forelse ($conversations as $conversation)
            <a
                class="admin-chat-row"
                href="{{ route('admin.chats.show', $conversation, absolute: false) }}"
                data-conversation-id="{{ $conversation->id }}"
                data-status="{{ $conversation->status }}"
                data-message-count="{{ $conversation->messages_count }}"
            >
                <div>
                    <strong>{{ $conversation->user->username }} <span class="chat-muted">({{ $conversation->user->email }})</span></strong>
                    <small class="chat-preview">{{ $conversation->latestMessage?->body ?? 'Belum ada pesan' }}</small>
                    <small class="chat-meta">{{ $conversation->messages_count }} pesan · {{ $conversation->last_message_at?->diffForHumans() ?? 'Belum ada pesan' }}</small>
                </div>
                <span class="chat-status {{ $conversation->status === 'active' ? 'active' : '' }}">
                    {{ $conversation->status === 'waiting' ? 'Menunggu admin' : ($conversation->status === 'closed' ? 'Ditutup' : 'Aktif') }}
                </span>
            </a>
        @empty
            <div class="chat-empty">Belum ada percakapan. Pesan pelanggan akan muncul di sini.</div>
        @endforelse
    </section>

    <div style="margin-top:18px">{{ $conversations->links() }}</div>
</main>
<script>
(() => {
    const inbox = document.getElementById('admin-chat-inbox');
    const list = document.getElementById('chat-conversations');
    const status = document.getElementById('chat-refresh-status');

    function statusText(value) {
        return value === 'waiting' ? 'Menunggu admin' : (value === 'closed' ? 'Ditutup' : 'Aktif');
    }

    function renderConversation(conversation) {
        const link = document.createElement('a');
        link.className = 'admin-chat-row';
        link.href = conversation.url;
        link.dataset.conversationId = conversation.id;
        link.dataset.status = conversation.status;
        link.dataset.messageCount = conversation.messages_count;

        const content = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = conversation.user_name + ' (' + conversation.user_email + ')';
        const preview = document.createElement('small');
        preview.className = 'chat-preview';
        preview.textContent = conversation.last_message || 'Belum ada pesan';
        const meta = document.createElement('small');
        meta.className = 'chat-meta';
        meta.textContent = conversation.messages_count + ' pesan · ' + conversation.updated;
        content.append(name, preview, meta);

        const badge = document.createElement('span');
        badge.className = 'chat-status' + (conversation.status === 'active' ? ' active' : '');
        badge.textContent = statusText(conversation.status);
        link.append(content, badge);
        return link;
    }

    async function refreshInbox() {
        const url = new URL(inbox.dataset.updatesUrl, window.location.origin);
        url.searchParams.set('page', inbox.dataset.page);
        const response = await fetch(url, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        });
        if (!response.ok) throw new Error('Inbox tidak dapat diperbarui.');
        const data = await response.json();
        const fragment = document.createDocumentFragment();
        data.conversations.forEach(conversation => fragment.append(renderConversation(conversation)));
        if (data.conversations.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'chat-empty';
            empty.textContent = 'Belum ada percakapan. Pesan pelanggan akan muncul di sini.';
            fragment.append(empty);
        }
        list.replaceChildren(fragment);
        status.textContent = 'Inbox diperbarui otomatis.';
    }

    async function pollInbox() {
        try {
            await refreshInbox();
        } catch {
            status.textContent = 'Koneksi terputus — inbox mencoba diperbarui kembali.';
        } finally {
            window.setTimeout(pollInbox, 5000);
        }
    }

    pollInbox();
})();
</script>
    @include('partials.cookie-consent')

</body>
</html>
