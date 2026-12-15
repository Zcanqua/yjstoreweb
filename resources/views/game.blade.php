
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Up Game - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body
    class="game-page"
>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')

    </header>

    <main class="game-container">

        <section class="promo-section game-promo-section">
            <div class="promo-slider{{ $slides->contains(fn ($slide) => $slide->image_path) ? ' promo-slider-with-image' : '' }}">
                @forelse ($slides as $slide)
                    <article
                        class="promo-slide promo-one{{ $loop->first ? ' active' : '' }}"
                        @if ($slide->image_path)
                            style="background-image:url('{{ e(Storage::disk('public')->url($slide->image_path)) }}')"
                        @endif
                    >
                        @if ($slide->image_path)
                            <img class="promo-slide-image" src="{{ Storage::disk('public')->url($slide->image_path) }}" alt="">
                        @endif
                        <div class="promo-content">
                            @if ($slide->action_label && $slide->action_url)
                                <a class="promo-action" href="{{ $slide->action_url }}">{{ $slide->action_label }} <span>→</span></a>
                            @endif
                        </div>
                    </article>
                @empty
                    <article class="promo-slide promo-one active">
                        <div class="promo-content">
                            <span class="promo-tag">YJ STORE</span>
                            <h2>Top Up Lebih Mudah!</h2>
                            <p>Lengkapi kebutuhan gaming favoritmu.</p>
                            <a class="promo-action" href="{{ route('game') }}">Jelajahi game <span>→</span></a>
                        </div>
                        <div class="promo-art">🎮</div>
                    </article>

                    <article class="promo-slide promo-two">
                        <div class="promo-content">
                            <span class="promo-tag">PROMO</span>
                            <h2>Waktunya Berburu Promo!</h2>
                            <p>Nantikan penawaran menarik dari kami.</p>
                            <a class="promo-action" href="{{ route('game') }}">Lihat katalog <span>→</span></a>
                        </div>
                        <div class="promo-art">🎁</div>
                    </article>

                    <article class="promo-slide promo-three">
                        <div class="promo-content">
                            <span class="promo-tag">LIMITED ITEM</span>
                            <h2>Item Limited Roblox</h2>
                            <p>Jelajahi koleksi item Roblox pilihan.</p>
                            <a class="promo-action" href="{{ route('limited') }}">Jelajahi item <span>→</span></a>
                        </div>
                        <div class="promo-art">💎</div>
                    </article>
                @endforelse
            </div>

            @php($slideCount = $slides->isNotEmpty() ? $slides->count() : 3)
            @if ($slideCount > 1)
                <div class="slider-dots" aria-label="Navigasi banner">
                    @for ($index = 0; $index < $slideCount; $index++)
                        <button class="dot {{ $index === 0 ? 'active' : '' }}" type="button" aria-label="Banner {{ $index + 1 }}"></button>
                    @endfor
                </div>
            @endif
        </section>

        <section class="game-section" id="daftar-game">
            <div class="game-section-heading">
                <div>
                    <h2>Game Populer</h2>
                    <p>Pilihan game favorit para gamer</p>
                </div>
                <span class="game-count" id="game-count">{{ $games->count() }} Game</span>
            </div>

            <div class="game-grid" id="game-grid">
                @foreach ($games as $game)
                    <a href="{{ route('games.topup', $game->slug) }}"
                       class="game-card"
                       data-name="{{ strtolower($game->name . ' ' . $game->description . ' ' . $game->currency) }}">
                        <div class="game-cover">
                            @if ($game->logo_path)
                                <img src="{{ Storage::disk('public')->url($game->logo_path) }}" alt="Logo {{ $game->name }}">
                            @else
                                <span class="game-logo-placeholder" aria-hidden="true">{{ strtoupper(substr($game->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="game-card-info">
                            <h3>{{ $game->name }}</h3>
                            <p>{{ $game->description }}</p>
                            <span class="game-card-action">Lihat produk <b>›</b></span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="game-empty" id="game-empty" hidden>
                <span>🔎</span>
                <h3>Game tidak ditemukan</h3>
                <p>Coba kata kunci lain, bro.</p>
            </div>
        </section>

        <section class="game-help">
            <div class="game-help-icon">🎧</div>
            <div>
                <h3>Butuh bantuan?</h3>
                <p>Tim bantuan YJ Store siap membantu kamu.</p>
                <a href="{{ route('chat') }}">Hubungi Customer Service →</a>
            </div>
        </section>

    </main>

    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden">
        <a href="/" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">⌂</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Home</small>
        </a>

        <a href="/transaksi" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">▤</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Transaksi</small>
        </a>

        <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">💬</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Forum</small>
        </a>

        <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">♧</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Live Chat</small>
        </a>

        <a href="/akun" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1">
            <span class="nav-icon text-[23px] leading-[1.2]">♙</span>
            <small class="text-[10px] max-[360px]:text-[9px]">Akun</small>
        </a>
    </nav>

    <script>
        const slides = document.querySelectorAll('.promo-slide');
        const dots = document.querySelectorAll('.slider-dots .dot');

        let currentSlide = 0;
        let sliderTimer;

        function showSlide(index, direction = (index > currentSlide ? 1 : -1)) {
            if (index === currentSlide || !slides[index]) {
                return;
            }

            const previousSlide = slides[currentSlide];
            const nextSlide = slides[index];

            previousSlide.classList.remove('active');
            previousSlide.classList.add(direction > 0 ? 'is-leaving-previous' : 'is-leaving-next');
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add(direction > 0 ? 'is-entering-next' : 'is-entering-previous');
            nextSlide.offsetWidth;
            nextSlide.classList.remove('is-entering-next', 'is-entering-previous');
            nextSlide.classList.add('active');

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });

            currentSlide = index;
            window.setTimeout(() => {
                previousSlide.classList.remove('is-leaving-next', 'is-leaving-previous');
            }, 500);
        }

        function startSlider() {
            clearInterval(sliderTimer);

            if (slides.length < 2) {
                return;
            }

            sliderTimer = setInterval(() => {
                showSlide((currentSlide + 1) % slides.length, 1);
            }, 4000);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                startSlider();
            });
        });

        if (slides.length > 0) {
            showSlide(0);
            startSlider();
        }
    </script>

    <script>
        const searchInput = document.getElementById('storefront-game-search');
        const gameCards = document.querySelectorAll('.game-card');
        const gameCount = document.getElementById('game-count');
        const gameEmpty = document.getElementById('game-empty');
        const clearSearchButton = document.querySelector('.storefront-search-clear');

        function searchGames() {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            clearSearchButton.hidden = keyword.length === 0;

            gameCards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const title = card.querySelector('h3').textContent.toLowerCase();
                const visible = name.includes(keyword) || title.includes(keyword);

                card.hidden = !visible;

                if (visible) visibleCount++;
            });

            gameCount.textContent = visibleCount + ' Game';
            gameEmpty.hidden = visibleCount !== 0;

            const url = new URL(window.location.href);
            if (keyword) {
                url.searchParams.set('q', searchInput.value.trim());
            } else {
                url.searchParams.delete('q');
            }
            window.history.replaceState({}, '', url);
        }

        searchInput.addEventListener('input', searchGames);
        if (searchInput.value) {
            document.querySelector('.storefront-search').classList.add('is-open');
            document.querySelector('.storefront-search-toggle').setAttribute('aria-expanded', 'true');
            searchInput.tabIndex = 0;
            searchGames();
        }
    </script>
    @include('partials.cookie-consent')


</body>
</html>
