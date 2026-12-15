# YJ Store

Aplikasi top-up game dan e-wallet berbasis Laravel dengan katalog produk, saldo pengguna, checkout, Midtrans Sandbox, riwayat transaksi, forum, obrolan, serta panel administrasi.

## Demo Live

URL deployment produksi: **belum diisi oleh tim**

## Akun Demo

| Role | Email | Password | Keterangan |
|---|---|---|---|
| Administrator | `admin@demo.com` | `password123` | Dashboard, CRUD, pesanan, chat, top-up, dan peran |
| Pengguna | `user@demo.com` | `password123` | Katalog, checkout, saldo, profil, poin, dan chat |

Akun dibuat otomatis oleh `database/seeders/DatabaseSeeder.php`.

## Tim Pengembang

| Nama | NIM | Peran | Akun GitHub |
|---|---|---|---|
| Belum diisi | Belum diisi | Project Manager / Lead | Belum diisi |
| Belum diisi | Belum diisi | Frontend Developer | Belum diisi |
| Belum diisi | Belum diisi | Backend Developer | Belum diisi |
| Belum diisi | Belum diisi | Database Engineer | Belum diisi |
| Belum diisi | Belum diisi | API & Security Engineer | Belum diisi |

## Tech Stack

- Laravel 12
- Blade dan Tailwind CSS
- SQLite/MySQL
- Laravel Sanctum
- Midtrans Snap
- DomPDF
- Vite

## Instalasi Lokal

```bash
git clone <url-repository>
cd BELAJAR_LARAVEL
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Untuk penggunaan MySQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.

## Integrasi Midtrans

Isi `MIDTRANS_SERVER_KEY` dan `MIDTRANS_IS_PRODUCTION=false` pada `.env`, lalu jalankan Midtrans notification callback ke `/midtrans/notifications`.

## REST API

Endpoint utama tersedia di `/api`:

- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET /api/games`
- `GET /api/games/{game}`
- `GET /api/orders`
- `GET /api/orders/{order}`

Gunakan Bearer Token Sanctum pada endpoint yang dilindungi:

```http
Authorization: Bearer <token>
```

Endpoint daftar game dan pesanan mendukung cursor pagination. Mulai dengan `GET /api/games?per_page=20` atau `GET /api/orders?per_page=20`, lalu kirim nilai `data.next_cursor` sebagai parameter `cursor` untuk mengambil halaman berikutnya. `per_page` menerima nilai 1–100 dan urutan hasil stabil untuk menghindari data ganda/lewat saat berpindah halaman.

Postman Collection tersedia di `postman_collection.json`. Format respons sukses dan error mengikuti `status`, `message`, dan `data` atau `errors`.

## Pengujian

```bash
php artisan test
npm run build
```

## Dokumen Modul Tugas

- [Product Requirements Document](docs/PRD.md)
- [ERD 3NF](docs/ERD.md)
- [Template UAT Silang](docs/UAT_TEMPLATE.md)
- [Panduan Bukti Screenshot](docs/SCREENSHOTS_README.md)
- [Wireframe lima halaman utama](docs/WIREFRAMES.md)

Tema gelap dapat diaktifkan dari tombol bulan/matahari di header storefront; preferensi disimpan pada browser dengan key `yj-store-theme`.
