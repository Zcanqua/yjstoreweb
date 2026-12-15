<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .yl-page {
            position: relative;
            display: flex;
            min-height: 100vh;
            min-height: 100svh;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 22px;
            padding: 34px 24px;
            background: transparent;
        }

        .yl-card,
        .yl-footer {
            position: relative;
            z-index: 1;
            width: min(100%, 1120px);
        }

        .yl-card {
            display: grid;
            grid-template-columns: 1fr;
            max-width: 520px;
            min-height: 0;
            overflow: hidden;
            border: 1px solid #fff;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 24px 70px #20243124;
        }

        .yl-form-area {
            display: flex;
            min-width: 0;
            flex-direction: column;
            justify-content: center;
            padding: clamp(30px, 5vw, 58px);
        }

        .yl-form-area h2 {
            margin: 0 0 8px;
            color: #202431;
            font-size: 28px;
        }

        .yl-subtitle {
            margin: 0 0 24px;
            color: #818898;
            font-size: 14px;
            line-height: 1.6;
        }

        .yl-field {
            margin-bottom: 16px;
        }

        .yl-field label {
            display: block;
            margin-bottom: 8px;
            color: #303544;
            font-size: 13px;
            font-weight: 700;
        }

        .yl-field input {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            padding: 14px 15px;
            border: 1px solid #eceef2;
            border-radius: 12px;
            outline: none;
            background: #fafbfc;
            color: #202431;
            font-family: inherit;
            font-size: 14px;
            transition: .2s;
        }

        .yl-field input:focus {
            border-color: #e32636;
            box-shadow: 0 0 0 3px #e3263615;
        }

        .yl-submit {
            width: 100%;
            margin-top: 5px;
            padding: 15px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            background: #c7192b;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .yl-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px #e3263633;
        }

        .yl-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: #818898;
            font-size: 12px;
        }

        .yl-divider::before,
        .yl-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #eceef2;
        }

        .yl-google {
            display: flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px;
            border: 1px solid #e3e5ea;
            border-radius: 11px;
            color: #303544;
            background: #fff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s, border-color .2s;
        }

        .yl-google:hover {
            border-color: #c8cbd3;
            background: #f8f9fb;
        }

        .yl-google svg {
            flex: none;
        }

        .yl-register {
            margin: 24px 0 0;
            color: #818898;
            text-align: center;
            font-size: 13px;
        }

        .yl-register a {
            color: #e32636;
            font-weight: 700;
            text-decoration: none;
        }

        .yl-error {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 10px;
            color: #a71928;
            background: #fff0f1;
            font-size: 13px;
            line-height: 1.6;
        }

        .yl-footer {
            display: grid;
            grid-template-columns: minmax(240px, 1.6fr) repeat(3, minmax(130px, 1fr));
            gap: 36px;
            padding: 30px 6px;
            color: #fff;
        }

        .yl-footer-brand {
            max-width: 390px;
        }

        .yl-footer h2 {
            margin: 0 0 13px;
            color: #fff;
            font-size: 14px;
            line-height: 1.4;
        }

        .yl-footer p,
        .yl-footer a {
            color: #d3d5dc;
            font-size: 12px;
            line-height: 1.7;
        }

        .yl-footer p {
            max-width: 370px;
            margin: 0;
        }

        .yl-footer-links {
            display: grid;
            align-content: start;
            justify-items: start;
            gap: 7px;
            padding-top: 3px;
        }

        .yl-footer-links a {
            text-decoration: none;
            transition: color .2s ease;
        }

        .yl-footer a:hover {
            color: #ff858a;
        }

        .yl-footer-bottom {
            grid-column: 1 / -1;
            padding: 15px 0 0;
            border-top: 1px solid #292c36;
            color: #a7abb7;
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .yl-page {
                justify-content: flex-start;
                gap: 18px;
                padding: 14px;
            }

            .yl-card {
                grid-template-columns: 1fr;
                max-width: 430px;
                min-height: 0;
            }

            .yl-form-area {
                padding: 28px 24px;
            }

            .yl-form-area h2 {
                font-size: 26px;
            }

            .yl-footer {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px 18px;
                padding: 22px;
            }

            .yl-footer-brand,
            .yl-footer-bottom {
                grid-column: 1 / -1;
            }

            .yl-footer-brand {
                max-width: none;
            }
        }
    </style>
</head>
<body
    class="auth-page"
    data-site-logo="{{ $siteLogoPath ? Storage::disk('public')->url($siteLogoPath) : '' }}"
>

<div class="yl-page">
    <main class="yl-card">
        <section class="yl-form-area">
            <h2>Buat akun baru</h2>
            <p class="yl-subtitle">Lengkapi data untuk mulai menggunakan YJ Store.</p>

            @if ($errors->any())
                <div class="yl-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form id="registerForm" action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="yl-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Buat username unik" minlength="3" maxlength="30" pattern="[A-Za-z0-9_-]{3,30}" autocomplete="username" autocapitalize="none" spellcheck="false" required>
                </div>

                <div class="yl-field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                </div>

                <div class="yl-field">
                    <label for="phone">Nomor HP</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" autocomplete="tel" pattern="[0-9+ -]{9,16}" required>
                </div>

                <div class="yl-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" autocomplete="new-password" required>
                </div>

                <div class="yl-field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" minlength="8" autocomplete="new-password" required>
                </div>

                <div class="yl-field">
                    <label for="transaction_pin">PIN transaksi (6 digit)</label>
                    <input type="password" id="transaction_pin" name="transaction_pin" placeholder="Buat PIN transaksi" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" required>
                </div>

                <div class="yl-field">
                    <label for="transaction_pin_confirmation">Konfirmasi PIN transaksi</label>
                    <input type="password" id="transaction_pin_confirmation" name="transaction_pin_confirmation" placeholder="Ulangi PIN transaksi" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" required>
                </div>

                <button type="submit" class="yl-submit">Buat Akun →</button>
            </form>

            <div class="yl-divider">atau daftar menggunakan</div>

            <a href="{{ route('google.redirect') }}" class="yl-google">
                <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 3.04 13.22l7.98 6.19C12.91 13.72 18.01 9.5 24 9.5z" transform="translate(0 4)"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.72 5.99c4.51-4.16 7.07-10.28 7.07-17.64z"/>
                    <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.12.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.53 10.78l8-6.19z" transform="translate(1 0)"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.81l-7.72-5.99c-2.14 1.45-4.89 2.3-8.19 2.3-5.99 0-11.09-4.22-12.98-9.91l-8 6.19C6.49 42.62 14.62 48 24 48z"/>
                </svg>
                Daftar dengan Google
            </a>

            <p class="yl-register">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk sekarang</a>
            </p>
        </section>
    </main>

    <footer class="yl-footer">
        <section class="yl-footer-brand">
            <h2>YJ Store</h2>
            <p>Tempat top up game dan layanan digital dengan proses praktis dan aman.</p>
        </section>
        <nav class="yl-footer-links" aria-label="Sitemap">
            <h2>Sitemap</h2>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('privacy') }}">Kebijakan Privasi</a>
            <a href="{{ route('game') }}">Daftar Game</a>
        </nav>
        <nav class="yl-footer-links" aria-label="Akses cepat">
            <h2>Akses Cepat</h2>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
            <a href="{{ route('password.otp.show') }}">Lupa Password</a>
        </nav>
        <nav class="yl-footer-links" aria-label="Layanan">
            <h2>Layanan</h2>
            <a href="{{ route('game') }}">Top Up Game</a>
            <a href="{{ route('ewallet') }}">Top Up E-Wallet</a>
            <a href="{{ route('chat') }}">Customer Support</a>
        </nav>
        <div class="yl-footer-bottom">© {{ date('Y') }} YJ Store. Semua hak dilindungi.</div>
    </footer>
</div>
@include('partials.cookie-consent')
</body>
</html>
