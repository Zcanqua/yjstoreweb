<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f8fb">
    <title>{{ $stage === 'password' ? 'Buat Password Baru' : ($stage === 'verify' ? 'Verifikasi OTP' : 'Lupa Password') }} - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        :root { color-scheme:light; }
        * { box-sizing:border-box; }
        body { min-height:100vh; min-height:100svh; display:grid; place-items:center; margin:0; padding:34px 24px; color:#172033; font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        .otp-shell { width:min(100%,490px); }
        .otp-brand { display:flex; align-items:center; justify-content:center; gap:10px; margin-bottom:22px; color:#FFFFFF; font-size:14px; font-weight:800; letter-spacing:.02em; }
        .otp-logo { display:grid; width:38px; height:38px; place-items:center; border-radius:12px; background:linear-gradient(145deg,#f04452,#be1729); color:#fff; font-size:15px; box-shadow:0 7px 18px #c7192b30; }
        .otp-logo img { width:100%; height:100%; border-radius:inherit; object-fit:contain; }
        .otp-card { padding:36px; border:1px solid #e8ebf2; border-radius:24px; background:#fff; box-shadow:0 24px 70px #202c4517; }
        .otp-back { display:inline-flex; align-items:center; gap:8px; color:#697386; text-decoration:none; font-size:13px; font-weight:650; transition:color .2s; }
        .otp-back:hover { color:#c7192b; }
        .otp-eyebrow { margin:27px 0 8px; color:#c7192b; font-size:11px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
        .otp-card h1 { margin:0; font-size:29px; letter-spacing:-.04em; line-height:1.2; }
        .otp-intro { margin:11px 0 23px; color:#758094; font-size:14px; line-height:1.7; }
        .otp-progress { display:flex; align-items:center; gap:9px; margin:0 0 26px; }
        .otp-step { display:flex; align-items:center; gap:7px; color:#9aa3b2; font-size:11px; font-weight:700; white-space:nowrap; }
        .otp-step-number { display:grid; width:25px; height:25px; place-items:center; border:1px solid #e1e5ed; border-radius:50%; font-size:11px; }
        .otp-step.active { color:#c7192b; }
        .otp-step.active .otp-step-number,.otp-step.done .otp-step-number { border-color:#c7192b; background:#c7192b; color:#fff; }
        .otp-step.done { color:#526074; }
        .otp-progress-line { flex:1; height:1px; min-width:12px; background:#e6e9ef; }
        .otp-message { display:flex; gap:10px; margin:0 0 20px; padding:13px 14px; border:1px solid; border-radius:12px; font-size:13px; line-height:1.55; }
        .otp-status { border-color:#ccebd8; background:#f0fbf4; color:#17663a; }
        .otp-error { display:block; margin-bottom:20px; border-color:#f4d0d2; background:#fff5f5; color:#9a2630; }
        .otp-error div + div { margin-top:4px; }
        .otp-form { display:grid; gap:16px; }
        .otp-form label { display:grid; gap:8px; color:#3e485b; font-size:12px; font-weight:750; }
        .otp-form input { width:100%; min-height:49px; padding:12px 14px; border:1px solid #dfe4ec; border-radius:11px; background:#fff; color:#182236; font:inherit; font-size:14px; transition:border-color .2s,box-shadow .2s; }
        .otp-form input::placeholder { color:#aab1be; }
        .otp-form input:focus { border-color:#dc3948; outline:0; box-shadow:0 0 0 4px #e3263615; }
        .otp-form input[readonly] { background:#f7f8fb; color:#657084; }
        .otp-form .otp-code { text-align:center; font-size:24px; font-weight:800; letter-spacing:.42em; }
        .otp-button { display:flex; align-items:center; justify-content:center; gap:9px; min-height:50px; margin-top:3px; border:0; border-radius:12px; background:linear-gradient(100deg,#e83d4c,#bd172a); color:#fff; font:inherit; font-size:14px; font-weight:800; cursor:pointer; box-shadow:0 8px 18px #c7192b24; transition:transform .2s,box-shadow .2s; }
        .otp-button:hover { transform:translateY(-1px); box-shadow:0 11px 24px #c7192b32; }
        .otp-hint { display:flex; align-items:flex-start; gap:8px; margin:15px 0 0; color:#7c8798; font-size:11px; line-height:1.6; }
        .otp-secondary { margin:17px 0 0; color:#798394; text-align:center; font-size:12px; line-height:1.6; }
        .otp-secondary button { padding:0; border:0; background:none; color:#c7192b; font:inherit; font-weight:750; cursor:pointer; }
        .otp-footer { margin:18px 0 0; color:#919aaa; text-align:center; font-size:11px; }
        @media(max-width:480px) { body { padding:20px 14px; background-attachment:scroll; } .otp-card { padding:26px 21px; border-radius:20px; } .otp-card h1 { font-size:26px; } .otp-progress { gap:6px; } .otp-step { gap:5px; font-size:10px; } .otp-step-number { width:23px; height:23px; } }
    </style>
</head>
<body class="auth-page">
<div class="otp-shell">
    <div class="otp-brand">
        <span class="otp-logo">
            @if ($siteLogoPath)
                <img src="{{ Storage::disk('public')->url($siteLogoPath) }}" alt="Logo YJ Store">
            @else
                YJ
            @endif
        </span>
        <span>YJ STORE</span>
    </div>
    <main class="otp-card">
        <a class="otp-back" href="{{ route('login') }}" aria-label="Kembali ke halaman login">
            <span aria-hidden="true">←</span> Kembali ke Login
        </a>

        <p class="otp-eyebrow">Pemulihan akun</p>
        <h1>
            @if ($stage === 'password')
                Buat password baru
            @elseif ($stage === 'verify')
                Cek email kamu
            @else
                Lupa password?
            @endif
        </h1>
        <p class="otp-intro">
            @if ($stage === 'password')
                Email kamu sudah terverifikasi. Buat password baru yang kuat untuk mengamankan akun.
            @elseif ($stage === 'verify')
                Masukkan kode 6 digit yang kami kirim ke <strong>{{ $email }}</strong> untuk melanjutkan.
            @else
                Tenang, kami akan membantu memulihkan akunmu. Masukkan email terdaftar untuk menerima kode verifikasi.
            @endif
        </p>

        <div class="otp-progress" aria-label="Tahapan pemulihan akun">
            <div class="otp-step {{ $stage === 'request' ? 'active' : 'done' }}">
                <span class="otp-step-number">{{ $stage === 'request' ? '1' : '✓' }}</span>
                <span>Email</span>
            </div>
            <span class="otp-progress-line"></span>
            <div class="otp-step {{ $stage === 'verify' ? 'active' : ($stage === 'password' ? 'done' : '') }}">
                <span class="otp-step-number">{{ $stage === 'password' ? '✓' : '2' }}</span>
                <span>Verifikasi</span>
            </div>
            <span class="otp-progress-line"></span>
            <div class="otp-step {{ $stage === 'password' ? 'active' : '' }}">
                <span class="otp-step-number">3</span>
                <span>Password</span>
            </div>
        </div>

        @if (session('status'))
            <div class="otp-message otp-status" role="status">
                <span aria-hidden="true">✓</span><span>{{ session('status') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="otp-message otp-error" role="alert">
                <span aria-hidden="true">!</span>
                <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif

        @if ($stage === 'request')
            <form class="otp-form" action="{{ route('password.otp.send') }}" method="POST">
                @csrf
                <label for="request-email">Email akun
                    <input id="request-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required autofocus>
                </label>
                <button class="otp-button" type="submit">Kirim kode verifikasi <span aria-hidden="true">→</span></button>
            </form>
            <p class="otp-hint"><span aria-hidden="true">ⓘ</span><span>Kode berlaku selama 10 menit. Jika belum masuk, periksa folder spam.</span></p>
        @elseif ($stage === 'verify')
            <form class="otp-form" action="{{ route('password.otp.verify') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <label for="otp">Kode verifikasi
                    <input class="otp-code" id="otp" type="text" name="otp" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" placeholder="000000" required autofocus>
                </label>
                <button class="otp-button" type="submit">Verifikasi kode <span aria-hidden="true">→</span></button>
            </form>
            <p class="otp-hint"><span aria-hidden="true">ⓘ</span><span>Kode hanya dapat digunakan sekali dan kedaluwarsa dalam 10 menit.</span></p>
            <div class="otp-secondary">
                Belum menerima email?
                <form action="{{ route('password.otp.send') }}" method="POST" style="display:inline">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button type="submit">Kirim ulang kode</button>
                </form>
            </div>
        @else
            <form class="otp-form" action="{{ route('password.otp.reset') }}" method="POST">
                @csrf
                <label for="password">Password baru
                    <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required autofocus>
                </label>
                <label for="password-confirmation">Konfirmasi password baru
                    <input id="password-confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ulangi password baru" required>
                </label>
                <button class="otp-button" type="submit">Simpan password baru <span aria-hidden="true">→</span></button>
            </form>
            <p class="otp-hint"><span aria-hidden="true">ⓘ</span><span>Gunakan minimal 8 karakter. Verifikasi email berlaku selama 10 menit.</span></p>
        @endif
    </main>
    <p class="otp-footer">© {{ date('Y') }} YJ Store · Pemulihan akun yang aman</p>
</div>
    @include('partials.cookie-consent')

</body>
</html>
