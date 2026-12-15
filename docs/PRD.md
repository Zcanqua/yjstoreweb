# Product Requirements Document - YJ Store

## 1. Ringkasan Produk
YJ Store adalah aplikasi top-up game dan e-wallet yang memungkinkan pengguna memilih produk, melakukan checkout, mengelola saldo, melihat riwayat transaksi, bertukar poin, mengobrol dengan admin, serta menggunakan forum komunitas.

## 2. Pengguna
- Pengguna/pelanggan: mencari game, membeli produk, mengisi saldo, dan melihat riwayat.
- Administrator: mengelola game, produk, pesanan, pengguna, tampilan, top-up, dan obrolan.

## 3. Kebutuhan Fungsional
1. Pengguna dapat registrasi, login, logout, lupa password, dan login Google.
2. Pengguna dapat mencari dan memilih katalog game dan produk.
3. Pengguna dapat membuat checkout menggunakan saldo atau Midtrans.
4. Admin dapat membuat, mengubah, dan menonaktifkan data utama.
5. Sistem mencatat saldo, top-up, pesanan, dan penyesuaian secara terstruktur.
6. Pengguna dapat menukar poin menjadi voucher.
7. Pengguna dapat mengirim pesan forum dan obrolan kepada admin.
8. Admin dapat memproses pesanan, top-up, ban akun, dan pembatalan ban.
9. Pengguna dapat mengunduh struk transaksi.
10. REST API menyediakan autentikasi dan akses data terproteksi.

## 4. Kebutuhan Non-Fungsional
- Password dan PIN dienkripsi.
- Endpoint sensitif dilindungi autentikasi atau peran admin.
- Input divalidasi oleh server dengan response HTTP 422.
- Mutasi multi-tabel menggunakan transaksi database.
- Mutasi top-up, e-wallet, checkout, voucher, poin, dan notifikasi Midtrans menggunakan transaksi atomik serta `lockForUpdate`.
- Relasi digunakan dengan eager loading untuk mencegah N+1.
- Kueri daftar menggunakan paginasi.
- Endpoint daftar game dan pesanan menggunakan cursor pagination dengan ukuran halaman maksimal 100 dan urutan stabil.
- Tampilan mendukung layar 375px.
- Secret disimpan pada `.env`, bukan repository.
- Aplikasi wajib dijalankan melalui HTTPS saat produksi.

## 5. Wireframe Utama
- Beranda/katalog publik.
- Katalog dan detail top-up.
- Form checkout/transaksi.
- Riwayat transaksi dan struk.
- Akun/profil/poin.
- Dashboard dan CRUD admin.

## 6. Kontrak REST API
- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET /api/games`
- `GET /api/games/{game}`
- `GET /api/orders`
- `GET /api/orders/{order}`

Semua response menggunakan format `status`, `message`, dan `data` atau `errors`.
