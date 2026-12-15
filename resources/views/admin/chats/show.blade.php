<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat {{ $conversation->user->username }} | YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        body { min-height: 100vh; padding: 24px 16px; background: #000; color: #f5f6fa; font-family: Arial, sans-serif; }
        .admin-chat-wrap { max-width: 950px; margin: auto; }
        .admin-chat-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; }
        .admin-chat-head h1 { margin: 0 0 5px; font-size: 23px; }
        .admin-chat-head p { margin: 0; color: #818898; font-size: 12px; }
        .chat-back { color: #c7192b; text-decoration: none; font-size: 13px; font-weight: 700; }
        .admin-chat-panel { overflow: hidden; border: 1px solid #e7e9ef; border-radius: 16px; background: white; }
        .admin-chat-messages { height: min(60vh, 590px); min-height: 340px; padding: 20px; overflow-y: auto; background: #fcfcfd; }
        .admin-message { display: flex; margin-bottom: 16px; }
        .admin-message.user { justify-content: flex-start; }
        .admin-message.admin { justify-content: flex-end; }
        .admin-message-body { max-width: 78%; padding: 11px 14px; border-radius: 13px; background: white; border: 1px solid #e7e9ef; overflow-wrap: anywhere; }
        .admin-message.admin .admin-message-body { background: #e32636; border-color: #e32636; color: white; }
        .admin-message-name { display: block; margin-bottom: 6px; font-size: 10px; font-weight: 700; opacity: .75; }
        .admin-message-time { display: block; margin-top: 6px; font-size: 9px; opacity: .65; }
        .admin-chat-form { display: flex; gap: 10px; padding: 14px; border-top: 1px solid #eceef2; }
        .admin-chat-form input { flex: 1; min-width: 0; height: 44px; padding: 0 13px; border: 1px solid #e4e7ec; border-radius: 10px; font: inherit; }
        .admin-chat-form button, .close-chat { border: 0; border-radius: 10px; background: #e32636; color: white; padding: 0 16px; font-weight: 700; cursor: pointer; }
        .chat-alert { margin: 0 14px 12px; color: #b42318; font-size: 12px; }
        .chat-close-form { display: inline; }
        .close-chat { height: 38px; background: white; color: #b42318; border: 1px solid #f1b6bb; }
        @media (max-width: 560px) { body { padding: 12px 8px; } .admin-chat-head { align-items: flex-start; } .admin-chat-head h1 { font-size: 19px; } .admin-message-body { max-width: 90%; } .admin-chat-form { padding: 10px; } }
    </style>
</head>
<body class="admin-page">
<main
    class="admin-chat-wrap"
    id="admin-chat"
    data-messages-url="{{ route('admin.chats.messages', ['conversation' => $conversation], absolute: false) }}"
    data-reply-url="{{ route('admin.chats.reply', ['conversation' => $conversation], absolute: false) }}"
    data-last-id="{{ $conversation->messages->last()?->id ?? 0 }}"
>
    <header class="admin-chat-head">
        <div>
            <h1>{{ $conversation->user->username }}</h1>
            <p>{{ $conversation->user->email }} · <span id="chat-status">{{ $conversation->status === 'waiting' ? 'Menunggu admin' : ($conversation->status === 'closed' ? 'Ditutup' : 'Aktif') }}</span></p>
        </div>
        <div>
            <a class="chat-back" href="{{ route('admin.chats.index') }}">← Semua chat</a>
            @if ($conversation->status !== 'closed')
                <form class="chat-close-form" action="{{ route('admin.chats.close', $conversation) }}" method="POST">
                    @csrf
                    <button class="close-chat" type="submit">Tutup chat</button>
                </form>
            @endif
        </div>
    </header>

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif
    <section class="admin-chat-panel">
        <div class="admin-chat-messages" id="admin-chat-messages" aria-live="polite">
            @foreach ($conversation->messages as $message)
                <div class="admin-message {{ $message->sender_type === 'admin' ? 'admin' : 'user' }}" data-message-id="{{ $message->id }}">
                    <div class="admin-message-body">
                        <span class="admin-message-name">{{ $message->sender_type === 'admin' ? ($message->sender?->username ?? 'Admin') : $conversation->user->username }}</span>
                        {{ $message->body }}
                        <span class="admin-message-time">{{ $message->created_at->format('H:i') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
        <form class="admin-chat-form" id="admin-chat-form">
            <input id="admin-chat-input" maxlength="1000" placeholder="Tulis balasan ke pelanggan..." required>
            <button type="submit">Kirim</button>
        </form>
        <p class="chat-alert" id="admin-chat-error" role="status">Chat diperbarui otomatis setiap 3 detik.</p>
    </section>
</main>
<script>
(() => {
    const panel = document.getElementById('admin-chat');
    const list = document.getElementById('admin-chat-messages');
    const form = document.getElementById('admin-chat-form');
    const input = document.getElementById('admin-chat-input');
    const error = document.getElementById('admin-chat-error');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let lastId = Number(panel.dataset.lastId);
    let sending = false;

    function appendMessage(message) {
        if (document.querySelector('[data-message-id="' + message.id + '"]')) return;
        const row = document.createElement('div');
        row.className = 'admin-message ' + (message.sender_type === 'admin' ? 'admin' : 'user');
        row.dataset.messageId = message.id;
        const body = document.createElement('div');
        body.className = 'admin-message-body';
        const name = document.createElement('span');
        name.className = 'admin-message-name';
        name.textContent = message.sender_name;
        const text = document.createTextNode(message.body);
        const time = document.createElement('span');
        time.className = 'admin-message-time';
        time.textContent = message.time;
        body.append(name, text, time);
        row.appendChild(body);
        list.appendChild(row);
        list.scrollTop = list.scrollHeight;
        lastId = Math.max(lastId, Number(message.id));
    }

    async function refresh() {
        const url = new URL(panel.dataset.messagesUrl, window.location.origin);
        url.searchParams.set('after', lastId);
        const response = await fetch(url, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        });
        if (!response.ok) throw new Error('Tidak dapat memuat pesan baru.');
        const data = await response.json();
        data.messages.forEach(appendMessage);
        document.getElementById('chat-status').textContent =
            data.status === 'waiting' ? 'Menunggu admin' : (data.status === 'closed' ? 'Ditutup' : 'Aktif');
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message) return;
        if (sending) return;
        sending = true;
        const button = form.querySelector('button');
        button.disabled = true;
        error.textContent = 'Mengirim balasan...';
        try {
            const response = await fetch(panel.dataset.replyUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ message })
            });
            let data;
            try {
                data = await response.json();
            } catch {
                throw new Error('Server mengirim respons yang tidak dapat dibaca. Coba muat ulang halaman.');
            }
            if (!response.ok) throw new Error(data.message || 'Balasan gagal dikirim.');
            appendMessage(data.message);
            input.value = '';
            error.textContent = 'Chat diperbarui otomatis setiap 3 detik.';
            document.getElementById('chat-status').textContent = 'Aktif';
        } catch (exception) {
            error.textContent = exception.message;
        } finally {
            sending = false;
            button.disabled = false;
        }
    });

    list.scrollTop = list.scrollHeight;
    async function pollMessages() {
        try {
            await refresh();
            error.textContent = 'Chat diperbarui otomatis setiap 3 detik.';
        } catch {
            error.textContent = 'Koneksi terputus — balasan akan dimuat ulang otomatis.';
        } finally {
            window.setTimeout(pollMessages, 3000);
        }
    }

    pollMessages();
})();
</script>
    @include('partials.cookie-consent')

</body>
</html>
