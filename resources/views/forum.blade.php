<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forum Game - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
    <style>
        .forum-page .forum-message-text {
            color: #3f485a !important;
            text-shadow: none !important;
        }
    </style>
</head>
@php
    $forumCategoryBackground = strtolower($forumAppearance->get('forum_category_background_color', '#ffffff'));
    $forumCategoryUsesDarkTheme = in_array($forumCategoryBackground, ['#fff', '#ffffff'], true);
@endphp
<body
    class="forum-page"
    style="
        --forum-header-background: {{ $forumAppearance->get('forum_header_color', '#c7192b') }};
        --forum-category-background: {{ $forumCategoryUsesDarkTheme ? 'rgba(17, 19, 26, .92)' : $forumAppearance->get('forum_category_background_color', '#ffffff') }};
        --forum-category-icon-background: {{ $forumAppearance->get('forum_category_icon_background_color', '#ffe2e5') }};
    "
>
    @include('partials.desktop-store-header')
    <main class="forum-container">
        @if ($selectedGame)
            <header class="forum-header forum-room-header">
                <div>
                    <a class="forum-back" href="{{ route('forum') }}">← Semua kategori</a>
                    <h1>{{ $selectedGame->name }}</h1>
                </div>
                <a class="forum-support-link" href="{{ route('chat') }}">Butuh bantuan? Hubungi CS</a>
            </header>
        @endif

        @if (! $selectedGame)
            <section class="forum-lobby" aria-label="Pilih kategori game">
                <div class="forum-lobby-heading">
                    <h1>Forum Game</h1>
                    <span class="forum-lobby-kicker">RUANG KOMUNITAS</span>
                    <p>Pilih game favoritmu untuk melihat obrolan dan masuk ke room komunitas.</p>
                </div>
                <div class="forum-category-grid">
                    @forelse ($categories as $game)
                        <a class="forum-category-card{{ $forumCategoryUsesDarkTheme ? ' theme-dark' : '' }}" href="{{ route('forum', ['game' => $game->slug]) }}">
                            <span class="forum-category-art" aria-hidden="true">
                                @if ($game->is_global && $globalForumIcon)
                                    <img src="{{ Storage::disk('public')->url($globalForumIcon) }}" alt="">
                                @elseif (! $game->is_global && $game->logo_path)
                                    <img src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="">
                                @elseif ($game->is_global)
                                    🌐
                                @else
                                    @switch($game->slug)
                                        @case('mobile-legends') ⚔️ @break
                                        @case('free-fire') 🔥 @break
                                        @case('roblox') 🧱 @break
                                        @case('pubg-mobile') 🎯 @break
                                        @case('genshin-impact') ✨ @break
                                        @default 🎮
                                    @endswitch
                                @endif
                            </span>
                            <span class="forum-category-copy">
                                <strong>{{ $game->name }}</strong>
                            </span>
                            <span class="forum-category-arrow" aria-hidden="true">→</span>
                        </a>
                    @empty
                        <p class="forum-empty-categories">Belum ada kategori game aktif.</p>
                    @endforelse
                </div>
            </section>
        @else
            <section class="forum-chat" aria-label="Forum {{ $selectedGame->name }}">
                <div class="forum-chat-heading">
                    <div class="forum-game-icon" aria-hidden="true">
                        @if ($selectedGame->is_global && $globalForumIcon)
                            <img src="{{ Storage::disk('public')->url($globalForumIcon) }}" alt="">
                        @elseif (! $selectedGame->is_global && $selectedGame->logo_path)
                            <img src="{{ Storage::disk('public')->url($selectedGame->logo_path) }}" alt="">
                        @else
                            {{ $selectedGame->is_global ? '🌐' : '🎮' }}
                        @endif
                    </div>
                    <div>
                        <h2>{{ $selectedGame->name }}</h2>
                        <p>{{ $selectedGame->is_global ? 'Ruang diskusi lintas game' : 'Ruang diskusi publik' }} · {{ $messages->count() }} pesan terbaru</p>
                    </div>
                    <span class="forum-live"><i></i> Online</span>
                </div>

                <div
                    class="forum-messages"
                    id="forum-messages"
                    data-game="{{ $selectedGame->slug }}"
                    data-last-id="{{ $messages->last()?->id ?? 0 }}"
                    data-messages-url="{{ route('forum.messages') }}"
                    data-send-url="{{ route('forum.messages.store') }}"
                    aria-live="polite"
                >
                    @forelse ($messages as $message)
                        <article class="forum-message" data-message-id="{{ $message->id }}">
                            <div class="forum-avatar" aria-hidden="true">
                                @if ($message->user?->profile_photo_url)
                                    <img src="{{ $message->user->profile_photo_url }}" alt="">
                                @else
                                    {{ strtoupper(substr($message->user?->username ?? 'Y', 0, 1)) }}
                                @endif
                            </div>
                            <div class="forum-message-content">
                                <div class="forum-message-meta">
                                    <strong>{{ $message->user?->username ?? 'Pengguna YJ Store' }}</strong>
                                    <time>{{ $message->created_at->format('H:i') }}</time>
                                </div>
                                <p class="forum-message-text" style="color:#111827 !important;-webkit-text-fill-color:#111827 !important;text-shadow:none !important">{{ $message->body }}</p>
                            </div>
                        </article>
                    @empty
                        <div class="forum-empty" id="forum-empty">
                            <span aria-hidden="true">💬</span>
                            <strong>Mulai obrolan di {{ $selectedGame->name }}</strong>
                            <p>Jadilah yang pertama berbagi tips atau bertanya di kategori ini.</p>
                        </div>
                    @endforelse
                </div>

                <form class="forum-compose" id="forum-form">
                    <label class="sr-only" for="forum-message-input">Tulis pesan forum</label>
                    <input id="forum-message-input" type="text" maxlength="1000" placeholder="Tulis pesan untuk semua pengguna..." autocomplete="off" required>
                    <button id="forum-send-button" type="submit">Kirim <span aria-hidden="true">➤</span></button>
                </form>
                <p class="forum-note" id="forum-status" role="status">Jaga obrolan tetap sopan. Jangan bagikan password, PIN, atau kode OTP.</p>
            </section>
        @endif
    </main>

    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">⌂</span><small class="text-[10px] max-[360px]:text-[9px]">Home</small></a>
        <a href="{{ route('game') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">🎮</span><small class="text-[10px] max-[360px]:text-[9px]">Game</small></a>
        <a href="{{ route('forum') }}" class="nav-item active" aria-current="page"><span class="nav-icon text-[23px] leading-[1.2]">💬</span><small>Forum</small></a>
        <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♧</span><small class="text-[10px] max-[360px]:text-[9px]">CS</small></a>
        <a href="{{ route('akun') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♙</span><small class="text-[10px] max-[360px]:text-[9px]">Akun</small></a>
    </nav>

    @if ($selectedGame)
        <script>
            (() => {
                const panel = document.getElementById('forum-messages');
                const form = document.getElementById('forum-form');
                const input = document.getElementById('forum-message-input');
                const status = document.getElementById('forum-status');
                const button = document.getElementById('forum-send-button');
                const token = document.querySelector('meta[name="csrf-token"]').content;
                let lastId = Number(panel.dataset.lastId);
                let sending = false;

                function appendMessage(message) {
                    if (panel.querySelector(`[data-message-id="${message.id}"]`)) return;

                    const row = document.createElement('article');
                    row.className = 'forum-message';
                    row.dataset.messageId = message.id;

                    const avatar = document.createElement('div');
                    avatar.className = 'forum-avatar';
                    if (message.photo_url) {
                        const photo = document.createElement('img');
                        photo.src = message.photo_url;
                        photo.alt = '';
                        avatar.appendChild(photo);
                    } else {
                        avatar.textContent = message.sender_name.trim().charAt(0).toUpperCase() || 'Y';
                    }

                    const content = document.createElement('div');
                    content.className = 'forum-message-content';
                    const meta = document.createElement('div');
                    meta.className = 'forum-message-meta';
                    const name = document.createElement('strong');
                    name.textContent = message.sender_name;
                    const time = document.createElement('time');
                    time.textContent = message.time;
                    const body = document.createElement('p');
                    body.className = 'forum-message-text';
                    body.style.setProperty('color', '#111827', 'important');
                    body.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                    body.style.setProperty('text-shadow', 'none', 'important');
                    body.textContent = message.body;

                    meta.append(name, time);
                    content.append(meta, body);
                    row.append(avatar, content);
                    panel.querySelector('#forum-empty')?.remove();
                    panel.appendChild(row);
                    panel.scrollTop = panel.scrollHeight;
                    lastId = Math.max(lastId, Number(message.id));
                }

                async function loadMessages() {
                    const url = new URL(panel.dataset.messagesUrl, window.location.origin);
                    url.searchParams.set('game', panel.dataset.game);
                    url.searchParams.set('after', lastId);
                    const response = await fetch(url, {
                        cache: 'no-store',
                        headers: { Accept: 'application/json' }
                    });
                    if (!response.ok) throw new Error('Tidak dapat memuat pesan forum.');
                    let data;
                    try {
                        data = await response.json();
                    } catch {
                        throw new Error('Server mengirim respons yang tidak dapat dibaca.');
                    }
                    data.messages.forEach(appendMessage);
                }

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const message = input.value.trim();
                    if (!message || sending) return;

                    sending = true;
                    button.disabled = true;
                    status.textContent = 'Mengirim pesan...';
                    try {
                        const response = await fetch(panel.dataset.sendUrl, {
                            method: 'POST',
                            headers: {
                                Accept: 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({ game: panel.dataset.game, message })
                        });
                        let data;
                        try {
                            data = await response.json();
                        } catch {
                            throw new Error('Server mengirim respons yang tidak dapat dibaca.');
                        }
                        if (!response.ok) {
                            throw new Error(data.message || 'Pesan tidak dapat dikirim.');
                        }
                        appendMessage(data.message);
                        input.value = '';
                        status.textContent = 'Pesan terkirim. Jaga obrolan tetap sopan dan jangan bagikan data rahasia.';
                    } catch (error) {
                        status.textContent = error.message || 'Pesan gagal dikirim. Coba lagi.';
                    } finally {
                        sending = false;
                        button.disabled = false;
                        input.focus();
                    }
                });

                window.setInterval(() => {
                    loadMessages().catch((error) => {
                        status.textContent = error.message;
                    });
                }, 3000);
                panel.scrollTop = panel.scrollHeight;
            })();
        </script>
    @endif
    @include('partials.cookie-consent')

</body>
</html>
