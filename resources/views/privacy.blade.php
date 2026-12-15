<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - YJ Store</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}?v={{ filemtime(public_path('asset/style.css')) }}">
    <style>
        .privacy-page { width:min(92%,850px); margin:32px auto 100px; padding:28px; border:1px solid #eceef2; border-radius:18px; background:white; }
        .privacy-page h1 { margin:0 0 8px; }
        .privacy-page h2 { margin:24px 0 8px; font-size:17px; }
        .privacy-page p, .privacy-page li { color:#596171; line-height:1.75; font-size:14px; }
        .privacy-page ul { padding-left:20px; }
        .privacy-back { display:inline-block; margin-bottom:18px; color:#c7192b; text-decoration:none; font-weight:700; }
    </style>
</head>
<body>
    @include('partials.desktop-store-header')
<main class="privacy-page">
    <a class="privacy-back" href="{{ route('akun') }}">← Kembali ke akun</a>
    <h1>Kebijakan Privasi YJ Store</h1>
    <p>Dokumen ini menjelaskan secara ringkas data yang dipakai oleh aplikasi YJ Store. Lengkapi informasi badan usaha, alamat kontak, dan ketentuan hukum sebelum layanan dipublikasikan.</p>

    <h2>Data yang kami simpan</h2>
    <p>Data akun seperti nama, email, nomor telepon, game favorit, detail pesanan, serta pesan dukungan disimpan untuk menjalankan layanan. PIN transaksi disimpan dalam bentuk hash, bukan sebagai teks yang dapat dibaca.</p>

    <h2>Pembayaran</h2>
    <p>Pembayaran eksternal diproses oleh Midtrans. Informasi pembayaran dikirim ke penyedia untuk membuat transaksi dan menerima notifikasi status. Jangan mengirim password akun game, PIN, atau kode OTP melalui chat.</p>

    <h2>Foto dan pesan dukungan</h2>
    <p>Foto produk dan logo game disimpan pada penyimpanan aplikasi. Pesan live chat dapat dilihat oleh pemilik percakapan dan admin yang memiliki akses.</p>

    <h2>Keamanan, penyimpanan, dan hak pengguna</h2>
    <p>Kami membatasi akses melalui autentikasi dan role admin, serta menggunakan koneksi HTTPS pada deployment produksi. Pengguna dapat memperbarui profil atau menghubungi admin untuk meminta koreksi maupun penghapusan data, sesuai kewajiban retensi transaksi yang berlaku.</p>

    <h2>Hubungi kami</h2>
    <p>Untuk pertanyaan privasi, gunakan fitur <a href="{{ route('chat') }}">live chat</a>. Versi kebijakan ini perlu ditinjau dan disesuaikan oleh pemilik layanan sebelum digunakan sebagai dokumen legal.</p>
</main>
    @include('partials.cookie-consent')

</body>
</html>
