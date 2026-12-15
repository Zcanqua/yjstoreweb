<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body class="yc-page">
@include('partials.desktop-store-header')
<div class="yc-app">
    <main class="yc-main">
        <header class="yc-topbar">
            <div>
                <a href="{{ route('home') }}" class="yc-mobile-back">←</a>
                <h1>Live Chat</h1>
            </div>
            <a href="{{ route('home') }}" class="yc-home-button">← Kembali</a>
        </header>

        <section class="yc-chat-layout">
            <div
                class="yc-chat-panel"
                id="yc-chat"
                data-messages-url="{{ route('chat.messages', absolute: false) }}"
                data-send-url="{{ route('chat.messages.store', absolute: false) }}"
                data-last-id="{{ $conversation?->messages->last()?->id ?? 0 }}"
                data-status="{{ $conversation?->status ?? 'open' }}"
                data-logo-url="{{ $siteLogoPath ? Storage::disk('public')->url($siteLogoPath) : '' }}"
                data-user-photo-url="{{ auth()->user()->profile_photo_url ?? '' }}"
            >
                <div class="yc-chat-header">
                    <div class="yc-agent-avatar large">
                        @if ($siteLogoPath)
                            <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                        @else
                            YJ
                        @endif
                    </div>
                    <div class="yc-chat-agent">
                        <strong>YJ Store Support</strong>
                        <span id="yc-status-label"><i class="yc-green-dot"></i> Siap membantu</span>
                    </div>
                    <span class="yc-chat-badge">BANTUAN</span>
                </div>

                <div class="yc-messages" id="yc-messages" aria-live="polite">
                    @forelse ($conversation?->messages ?? [] as $message)
                        <div class="yc-message-row {{ $message->sender_type === 'user' ? 'yc-user-row' : '' }}" data-message-id="{{ $message->id }}">
                            <div class="yc-message-avatar">
                                @if ($message->sender_type === 'user')
                                    @if ($message->sender?->profile_photo_url)
                                        <img class="yc-profile-photo" src="{{ $message->sender->profile_photo_url }}" alt="">
                                    @else
                                        K
                                    @endif
                                @elseif ($siteLogoPath)
                                    <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                                @else
                                    YJ
                                @endif
                            </div>
                            <div class="yc-message-content">
                                <div class="yc-sender">{{ $message->sender_type === 'user' ? 'Kamu' : ($message->sender?->username ?? 'Admin YJ Store') }}</div>
                                <div class="yc-bubble {{ $message->sender_type === 'user' ? 'yc-sent' : 'yc-received' }}">{{ $message->body }}</div>
                                <span class="yc-time">{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="yc-empty-message" id="yc-welcome">
                            Halo, {{ auth()->user()->username }}! 👋 Tulis pesan di sini atau minta dihubungkan dengan admin.
                        </div>
                    @endforelse
                </div>

                <div class="yc-quick-area">
                    <span class="yc-quick-label">BANTUAN CEPAT</span>
                    <div class="yc-quick-buttons">
                        <button type="button" data-message="Bagaimana cara melakukan top up game?">🎮 Cara top up</button>
                        <button type="button" data-message="Bagaimana cara mengisi saldo YJ Store?">💳 Isi saldo</button>
                        <button type="button" data-message="Bagaimana cara mengecek transaksi?">🧾 Cek transaksi</button>
                        <button type="button" class="yc-admin-request" data-message="Saya ingin dihubungkan ke admin.">👤 Hubungkan ke admin</button>
                    </div>
                </div>

                <form class="yc-input-area" id="yc-chat-form">
                    <input
                        id="yc-message-input"
                        type="text"
                        maxlength="1000"
                        placeholder="Tulis pesan kamu di sini..."
                        autocomplete="off"
                        aria-label="Tulis pesan"
                        required
                    >
                    <button type="submit" id="yc-send-button">
                        <span>Kirim</span> <span aria-hidden="true">➤</span>
                    </button>
                </form>
                <p class="yc-input-note" id="yc-chat-error" role="status">Jangan kirim password, PIN, atau kode OTP.</p>
            </div>
        </section>
    </main>
</div>

<nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
    <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">⌂</span><small class="text-[10px] max-[360px]:text-[9px]">Home</small></a>
    <a href="{{ route('game') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">🎮</span><small class="text-[10px] max-[360px]:text-[9px]">Game</small></a>
    <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">💬</span><small class="text-[10px] max-[360px]:text-[9px]">Forum</small></a>
    <a href="{{ route('chat') }}" class="nav-item active flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1" aria-current="page"><span class="nav-icon text-[23px] leading-[1.2]">♧</span><small>CS</small></a>
    <a href="{{ route('akun') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♙</span><small class="text-[10px] max-[360px]:text-[9px]">Akun</small></a>
</nav>

<script>
(() => {
    const panel = document.getElementById('yc-chat');
    const logoUrl = panel.dataset.logoUrl;
    const userPhotoUrl = panel.dataset.userPhotoUrl;
    const form = document.getElementById('yc-chat-form');
    const input = document.getElementById('yc-message-input');
    const messages = document.getElementById('yc-messages');
    const statusLabel = document.getElementById('yc-status-label');
    const errorLabel = document.getElementById('yc-chat-error');
    const sendButton = document.getElementById('yc-send-button');
    const token = document.querySelector('meta[name="csrf-token"]').content;
    let lastId = Number(panel.dataset.lastId);
    let sending = false;

    function updateStatus(status) {
        panel.dataset.status = status;
        const labels = {
            open: 'Belum ada pesan',
            waiting: 'Menunggu balasan admin',
            active: 'Terhubung dengan admin',
            closed: 'Percakapan ditutup — kirim pesan untuk menghubungi kembali'
        };
        statusLabel.textContent = labels[status] || 'Admin YJ Store';
    }

    function addMessage(message) {
        if (document.querySelector('[data-message-id="' + message.id + '"]')) return;

        const isUser = message.sender_type === 'user';
        const row = document.createElement('div');
        row.className = 'yc-message-row' + (isUser ? ' yc-user-row' : '');
        row.dataset.messageId = message.id;

        const avatar = document.createElement('div');
        avatar.className = 'yc-message-avatar';
        const photoUrl = isUser ? (message.photo_url || userPhotoUrl) : logoUrl;
        if (photoUrl) {
            const photo = document.createElement('img');
            if (isUser) photo.className = 'yc-profile-photo';
            photo.src = photoUrl;
            photo.alt = '';
            avatar.append(photo);
        } else {
            avatar.textContent = isUser ? 'K' : 'YJ';
        }

        const content = document.createElement('div');
        content.className = 'yc-message-content';

        const sender = document.createElement('div');
        sender.className = 'yc-sender';
        sender.textContent = isUser ? 'Kamu' : message.sender_name;

        const bubble = document.createElement('div');
        bubble.className = 'yc-bubble ' + (isUser ? 'yc-sent' : 'yc-received');
        bubble.textContent = message.body;

        const time = document.createElement('span');
        time.className = 'yc-time';
        time.textContent = message.time;

        content.append(sender, bubble, time);
        row.append(avatar, content);
        messages.appendChild(row);
        document.getElementById('yc-welcome')?.remove();
        messages.scrollTop = messages.scrollHeight;
        lastId = Math.max(lastId, Number(message.id));
    }

    async function fetchMessages() {
        const url = new URL(panel.dataset.messagesUrl, window.location.origin);
        url.searchParams.set('after', lastId);
        const response = await fetch(url, {
            cache: 'no-store',
            headers: { Accept: 'application/json' }
        });
        if (!response.ok) throw new Error('Gagal memuat pesan chat.');
        const data = await response.json();
        data.messages.forEach(addMessage);
        updateStatus(data.status);
    }

    async function sendMessage(text) {
        const message = text.trim();
        if (!message || sending) return;

        sending = true;
        sendButton.disabled = true;
        errorLabel.textContent = 'Mengirim pesan...';

        try {
            const response = await fetch(panel.dataset.sendUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ message })
            });
            let data;
            try {
                data = await response.json();
            } catch {
                throw new Error('Server mengirim respons yang tidak dapat dibaca. Coba muat ulang halaman.');
            }
            if (!response.ok) {
                throw new Error(data.message || 'Pesan gagal dikirim. Silakan coba lagi.');
            }

            addMessage(data.message);
            updateStatus(data.status);
            input.value = '';
            errorLabel.textContent = 'Jangan kirim password, PIN, atau kode OTP.';
        } catch (error) {
            errorLabel.textContent = error.message;
        } finally {
            sending = false;
            sendButton.disabled = false;
            input.focus();
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        sendMessage(input.value);
    });

    document.querySelectorAll('.yc-quick-buttons button').forEach(button => {
        button.addEventListener('click', () => sendMessage(button.dataset.message));
    });

    updateStatus(panel.dataset.status);
    messages.scrollTop = messages.scrollHeight;
    async function pollMessages() {
        try {
            await fetchMessages();
        } catch {
            statusLabel.textContent = 'Koneksi terputus — mencoba kembali';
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
