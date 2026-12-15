<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Profil - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    @vite(['resources/css/app.css'])
</head>
<body
    class="account-page"
    data-site-logo="{{ $siteLogoPath ? Storage::disk('public')->url($siteLogoPath) : '' }}"
    style="--home-balance-card-color: {{ $pageAppearance->get('home_balance_card_background_color', '#5f6569') }};"
>
    @include('partials.desktop-store-header')
    @include('partials.floating-points-link')
    <header class="account-header">
        <div>
            <a class="account-mobile-brand" href="{{ route('home') }}" aria-label="YJ Store - Beranda">
                <span class="account-mobile-brand-mark" aria-hidden="true">
                    @if ($siteLogoPath)
                        <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="">
                    @else
                        YJ
                    @endif
                </span>
                <span class="account-mobile-brand-copy">
                    <strong>YJ STORE</strong>
                    <small>Game &amp; Digital</small>
                </span>
            </a>
            <p class="account-greeting"><a href="{{ route('akun') }}">← Akun Saya</a></p>
            <h1>Informasi Profil</h1>
        </div>
        <div class="account-header-icon" aria-hidden="true">♙</div>
    </header>

    <main class="account-container account-settings-page">
        @if (session('success'))
            <div class="home-flash" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="catalog-error" role="alert">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <section class="account-menu-section account-settings-card">
            <div class="account-settings-intro">
                <span class="account-settings-icon" aria-hidden="true">✦</span>
                <div>
                    <h2>Data diri</h2>
                    <p>Kelola foto profil, username, email, dan nomor telepon yang terhubung ke akunmu.</p>
                </div>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="account-settings-form">
                @csrf
                @method('PUT')
                <div class="profile-photo-editor">
                    <div class="profile-photo-preview" id="profile-photo-preview">
                        @if (auth()->user()->profile_photo_url)
                            <img src="{{ auth()->user()->profile_photo_url }}" alt="Foto profil {{ auth()->user()->username }}">
                        @else
                            <span>{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="profile-photo-controls">
                        <label for="profile-photo">Foto profil</label>
                        <input id="profile-photo" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp">
                        <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        @if (auth()->user()->profile_photo_path)
                            <label class="profile-photo-remove" for="remove-profile-photo">
                                <input id="remove-profile-photo" type="checkbox" name="remove_profile_photo" value="1">
                                Hapus foto dan gunakan avatar bawaan
                            </label>
                        @endif
                    </div>
                </div>
                <label for="profile-username">Nama lengkap
                    <input id="profile-username" name="username" value="{{ old('username', auth()->user()->username) }}" minlength="3" maxlength="30" pattern="[A-Za-z0-9_-]{3,30}" autocomplete="username" autocapitalize="none" spellcheck="false" required>
                </label>
                <label for="profile-email">Email
                    <input id="profile-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" required>
                </label>
                <label for="profile-phone">Nomor telepon
                    <input id="profile-phone" type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" autocomplete="tel">
                </label>
                <button type="submit" class="balance-button">Simpan Perubahan</button>
            </form>
        </section>
    </main>

    <nav class="bottom-nav fixed inset-x-0 bottom-0 z-[100] flex justify-around border-t border-t-[rgba(255,255,255,.12)] bg-[rgba(12,14,20,.92)] pl-[max(8px,env(safe-area-inset-left))] pr-[max(8px,env(safe-area-inset-right))] pt-[11px] pb-[calc(11px+env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(0,0,0,.28)] backdrop-blur-[18px] max-[600px]:justify-evenly max-[600px]:pt-[9px] max-[600px]:pb-[calc(9px+env(safe-area-inset-bottom))] max-[360px]:px-[3px] min-[901px]:hidden" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">⌂</span><small class="text-[10px] max-[360px]:text-[9px]">Home</small></a>
        <a href="{{ route('transaksi') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">▤</span><small class="text-[10px] max-[360px]:text-[9px]">Transaksi</small></a>
        <a href="{{ route('forum') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">💬</span><small class="text-[10px] max-[360px]:text-[9px]">Forum</small></a>
        <a href="{{ route('chat') }}" class="nav-item flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1"><span class="nav-icon text-[23px] leading-[1.2]">♧</span><small class="text-[10px] max-[360px]:text-[9px]">Live Chat</small></a>
        <a href="{{ route('akun') }}" class="nav-item active flex min-w-[60px] flex-col items-center gap-1 text-[#b9bdc8] no-underline transition-colors duration-200 min-[601px]:flex-none max-[600px]:min-w-0 max-[600px]:flex-1" aria-current="page"><span class="nav-icon text-[23px] leading-[1.2]">♙</span><small class="text-[10px] max-[360px]:text-[9px]">Akun</small></a>
    </nav>
    <script>
        const photoInput = document.getElementById('profile-photo');
        const photoPreview = document.getElementById('profile-photo-preview');
        const removePhotoInput = document.getElementById('remove-profile-photo');

        photoInput.addEventListener('change', () => {
            const file = photoInput.files[0];
            if (!file) return;

            if (removePhotoInput) removePhotoInput.checked = false;
            const imageUrl = URL.createObjectURL(file);
            photoPreview.innerHTML = '';
            const image = document.createElement('img');
            image.src = imageUrl;
            image.alt = 'Pratinjau foto profil';
            photoPreview.appendChild(image);
            const releaseImageUrl = () => URL.revokeObjectURL(imageUrl);
            image.addEventListener('load', releaseImageUrl, { once: true });
            image.addEventListener('error', releaseImageUrl, { once: true });
        });
    </script>
    @include('partials.cookie-consent')

</body>
</html>
