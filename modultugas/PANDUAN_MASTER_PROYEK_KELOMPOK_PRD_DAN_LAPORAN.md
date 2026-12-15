# 🏆 MASTER DOKUMEN: PANDUAN PROYEK KELOMPOK, SPESIFIKASI PRD & LAPORAN AKHIR
## Mata Kuliah: Pemrograman Web 2 (Studi Kasus Proyek Web Fullstack Berkelanjutan)
### Edisi Master Knowledge Base (Kompilasi 3-in-1 untuk Knowledge Gem & Acuan Mahasiswa)

---

> **Tentang Dokumen Master Ini:**  
> Dokumen ini adalah **penggabungan resmi (*3-in-1 Master Consolidation*)** dari tiga pilar panduan proyek kelompok Pemrograman Web 2:
> 1. **BAGIAN 1: PANDUAN RESMI TUGAS KELOMPOK PROYEK WEB FULLSTACK (TK-01)** — Siklus 4 Fase (Pra-Koding, 4 Minggu Coding, Presentasi, Pasca-Presentasi), 8 Studi Kasus, 5 Peran, UAT Silang, Mitigasi Arsitektur Kritis (N+1, OOM, Rollback), serta Rubrik Penilaian Inti 100 + Bonus 15.
> 2. **BAGIAN 2: PANDUAN & CONTOH BENCHMARK PRODUCT REQUIREMENTS DOCUMENT (PRD)** — Standar Rekayasa Perangkat Lunak Fase A (M-Pra1 & M-Pra2), Format 7 Pilar PRD, User Story, MoSCoW, Acceptance Criteria, serta Contoh Full PRD Nyata Studi Kasus *ElectroHub*.
> 3. **BAGIAN 3: PANDUAN & CONTOH BENCHMARK LAPORAN AKHIR PROYEK** — Standar Tipografi Ilmiah (A4, 4-3-3-3, Spasi 1.5), Anatomi Lengkap Laporan BAB I–V, Tabel Black Box & UAT, serta Contoh Full Laporan Nyata Portofolio.
>
> 💡 *Dokumen gabungan ini dirancang khusus agar dapat diunggah sebagai satu berkas tunggal ke dalam basis pengetahuan (Knowledge) Custom Gem Google Gemini tanpa melebihi batas kuota 10 berkas!*

---

# 📑 DAFTAR ISI DOKUMEN MASTER
* [BAGIAN 1: PANDUAN RESMI TUGAS KELOMPOK PROYEK WEB FULLSTACK](#-bagian-1-panduan-resmi-tugas-kelompok-proyek-web-fullstack)
* [BAGIAN 2: PANDUAN STANDAR & CONTOH LENGKAP PRD (PRODUCT REQUIREMENTS DOCUMENT)](#-bagian-2-panduan-standar--contoh-lengkap-prd)
* [BAGIAN 3: PEDOMAN & CONTOH TOLOK UKUR LAPORAN LENGKAP](#-bagian-3-pedoman--contoh-tolok-ukur-laporan-lengkap)

---


---
---

# 🚀 BAGIAN 1: PANDUAN RESMI TUGAS KELOMPOK PROYEK WEB FULLSTACK
*(Sumber Asli: Tugas-Kelompok_ProyekWebFullstack.md)*

---

# 🚀 TUGAS KELOMPOK: Proyek Web Fullstack Berbasis Studi Kasus Nyata

> **Mata Kuliah:** Pemrograman Web 2  
> **Bobot:** Tugas Kelompok (Proyek Akhir Semester)  
> **Siklus Pengerjaan:**  
> • **Fase A (Pra-Pengkodingan):** Analisis Proses Bisnis, Kebutuhan Sistem, ERD, & Wireframe UI  
> • **Fase B (Pengkodingan Murni):** 4 Minggu Sprint (Sprint 1 s/d Sprint 4)  
> • **Fase C (Sesi Presentasi):** 21 – 31 Desember 2026 (Demo Aplikasi Live & Tanya Jawab)  
> • **Fase D (Pasca-Presentasi):** Penyempurnaan & Pengumpulan Laporan Akhir (PDF)  
> **Jalur & Waktu Pengumpulan:**  
> • **Pra-Presentasi (Wajib H-1):** Google Spreadsheet Kelas (URL Repo, URL Live Web & Akun Demo) + Google Drive Kelas (Slide & UAT Silang) agar Dosen dan mahasiswa lain dapat langsung mencoba aplikasi.  
> • **Pasca-Presentasi (Maks. 7 Hari):** Google Classroom (Laporan Akhir PDF Lengkap memuat revisi sidang).

---

## 1. 🗺️ POSISI DALAM ROADMAP MATA KULIAH

```
[Lat-1 s/d Lat-3: Frontend Portofolio] → [Lat-4a/4b: Backend & DB] → [Lat-5a/5b: REST API]
                                         ↓
                        [Lat-6: Fetch API] → [Lat-7: Admin CRUD] → [Lat-8: Deployment]
                                         ↓
          ⭐ TUGAS KELOMPOK: FULLSTACK PROJECT (Real Case Study) ⭐
          ┌────────────────────────────────────────────────────────┐
          │ Fase A: Pra-Koding (Analisis & Perancangan Sistem)     │
          │ Fase B: 4 Minggu Koding Murni (Sprint 1 s/d Sprint 4)  │
          │ Fase C: Presentasi & Sidang Demo Website Live          │
          │ Fase D: Pasca-Presentasi (Penyusunan Laporan Akhir)   │
          └────────────────────────────────────────────────────────┘
```

Tugas ini adalah **puncak penerapan mandiri dan kolaboratif** seluruh kompetensi yang telah dipelajari. Latihan Portofolio Individu berfungsi sebagai **standar acuan minimum (*baseline competence*)**, sedangkan Tugas Kelompok adalah **panggung implementasi tingkat lanjut (*advanced real-world engineering*)**.

> [!TIP]
> ### 🤖 Tool Pendamping: "Gem Asisten Praktikum Web 2" (AI Mentor Kelompok)
> Untuk membantu kalian mengonfirmasi logika, memeriksa alur sistem, mengaudit kode dari masalah performa (*N+1, OOM, transaksi rollback*), hingga mengecek kepatuhan checklist sebelum dinilai oleh Dosen, kalian dapat berkonsultasi intensif dengan **Gem Asisten Praktikum Web 2**.  
> Gem ini dapat membaca berkas kode, diagram ERD, sketsa wireframe, serta screenshot error kalian dan memberikan bimbingan terarah agar proyek tidak melenceng dari standar kelas!

---

## 2. 📋 TABEL METADATA TUGAS

| Atribut | Detail |
|:---|:---|
| **Kode Tugas** | `TK-01` |
| **Nama Branch Utama** | `main` / `master` |
| **Branch Pengembangan** | `dev`, `feature/[nama-fitur]` |
| **Jenis Tugas** | Proyek Kelompok Kolaboratif |
| **Anggota per Kelompok** | 3 – 5 Orang |
| **Framework CSS (Frontend)** | **Wajib Framework Modern:** Tailwind CSS / DaisyUI / Flowbite / Preline UI / Chakra UI *(Pilih salah satu)*.<br>⛔ **DILARANG KERAS MENGGUNAKAN BOOTSTRAP 3/4/5!** |
| **Backend Framework** | **Bebas (Polyglot Stack):** Laravel (10 / 11 / 12+) / Express.js (Node.js) / NestJS / FastAPI / Django / CodeIgniter 4 / Go *(Pilih salah satu)* |
| **Database Lifecycle** | • **Lokal (Development):** MySQL / PostgreSQL / SQLite<br>• **Cloud (Production):** Supabase / Railway / Aiven / Neon / PlanetScale *(Wajib Online)* |
| **Hosting Aplikasi** | Vercel / Railway / Render / Netlify / Fly.io / Shared Hosting *(Wajib HTTPS & Online)* |
| **Pengumpulan Pra-Presentasi** | **Wajib H-1 Sebelum Tampil:** Mengisi **Google Spreadsheet Kelas** (Tab `Tugas_Kelompok`) dengan URL Repo GitHub, URL Live Website, dan Akun Demo Testing, serta mengunggah Slide & Berkas UAT Silang di Google Drive Kelas agar Dosen dan mahasiswa lain dapat mencoba aplikasi kalian! |
| **Jadwal Presentasi** | **21 – 31 Desember 2026** (Mendemonstrasikan Website Live & Tanya Jawab Kode) |
| **Pengumpulan Pasca-Presentasi** | **Google Classroom:** Mengunggah file PDF Laporan Akhir Lengkap (BAB I–V) paling lambat 7 hari setelah presentasi (memuat hasil revisi dan catatan sidang). |
| **Output Wajib** | Repository GitHub (Public) + URL Live Website + Formulir UAT Silang + Laporan Akhir (PDF) |
| **Prasyarat** | Sedang/telah menempuh Latihan Portofolio (Lat-4a ke atas) |

---

## 3. 🎯 TUJUAN PEMBELAJARAN

Setelah menyelesaikan tugas ini, mahasiswa mampu:

1. **Merancang & mengimplementasikan** aplikasi web fullstack end-to-end berdasarkan kebutuhan nyata.
2. **Berkolaborasi secara profesional** menggunakan Git branching strategy (GitHub Flow / Git Flow).
3. **Membangun REST API** yang bersih, terstruktur, dan terdokumentasi (Postman Collection).
4. **Mengintegrasikan minimal 1 API eksternal** (payment gateway, maps, cuaca, AI, SMS/email, dll.) ke dalam aplikasi.
5. **Menerapkan standar keamanan industri** meliputi autentikasi JWT/Sanctum, validasi input, proteksi CSRF, dan pengelolaan environment variable.
6. **Mematuhi clean code principle** melalui struktur folder yang rapi, penamaan konsisten, dan dokumentasi kode.
7. **Mendokumentasikan & mempresentasikan** proyek secara profesional kepada Dosen dan Asisten Praktikum.

---

## 4. 💡 PILIHAN STUDI KASUS (WAJIB PILIH 1)

> [!IMPORTANT]
> Satu studi kasus hanya boleh dipakai oleh **satu kelompok** dalam satu kelas. Daftarkan pilihan ke Dosen terlebih dahulu.

| No | Studi Kasus | Deskripsi Singkat | Tingkat Kesulitan |
|:--:|:---|:---|:---:|
| A | 🛒 **Toko Online (E-Commerce Mini)** | Katalog produk, keranjang, checkout, riwayat order | ⭐⭐⭐ |
| B | 💰 **Pencatat Keuangan Pribadi/Kelompok** | Catat pemasukan/pengeluaran, kategori, laporan grafik | ⭐⭐ |
| C | 📋 **Sistem Manajemen Tugas (Task Manager)** | Project board, assign task, deadline, progress tracking | ⭐⭐⭐ |
| D | 🏥 **Sistem Reservasi/Booking** | Jadwal, slot waktu, konfirmasi, notifikasi | ⭐⭐⭐ |
| E | 📚 **Perpustakaan / Manajemen Koleksi** | Katalog buku/aset, peminjaman, pengembalian, denda | ⭐⭐ |
| F | 🍽️ **Sistem Pemesanan Makanan/Kantin** | Menu digital, order per meja/user, status dapur | ⭐⭐⭐ |
| G | 🏡 **Marketplace Properti / Kos-Kosan** | Listing properti, filter pencarian, detail, kontak | ⭐⭐ |
| H | **Studi Kasus Usulan Kelompok** | Harus diajukan dan disetujui Dosen lebih dahulu | ⭐⭐–⭐⭐⭐ |

---

## 5. 👥 PEMBAGIAN PERAN & KONTRIBUSI TIM

> [!NOTE]
> Pembagian peran ini **tidak berarti seseorang hanya mengerjakan bagiannya saja**. Kolaborasi dan saling bantu tetap dianjurkan. Namun setiap anggota memiliki **area tanggung jawab utama** yang akan diuji saat presentasi.

### Penyesuaian Jumlah Anggota

| Jumlah Anggota | Penyesuaian Peran |
|:---:|:---|
| **5 Orang** | Masing-masing memegang 1 peran penuh |
| **4 Orang** | Peran **Backend** dan **Database Engineer** digabung menjadi 1 orang (Full-Stack Backend) |
| **3 Orang** | Peran **Backend + Database** digabung (1 orang), dan **API & Security** digabung ke **PM/Lead** (1 orang), sehingga tetap ada 1 orang **Frontend** |

> [!IMPORTANT]
> Meski peran digabung, **seluruh deliverable dari peran yang digabung tetap wajib dipenuhi**. Penggabungan peran bukan alasan untuk menghilangkan fitur atau deliverable.

---

### Struktur Tim (5 Peran Utama)

```
┌────────────────────────────────────────────────────────────────┐
│                      TIM PROYEK (3–5 Orang)                    │
├──────────────┬─────────────────────────────────────────────────┤
│  Peran       │  Tanggung Jawab Utama                           │
├──────────────┼─────────────────────────────────────────────────┤
│ 👑 PM/Lead   │ Koordinasi, arsitektur proyek, review PR        │
│ 🎨 Frontend  │ UI/UX, halaman publik, integrasi Fetch API      │
│ ⚙️ Backend   │ Model, Controller, Routing, Business Logic      │
│ 🗄️ Database  │ Skema DB, Migrasi, Seeder, Query Optimization  │
│ 🔗 API & Sec │ REST API, Auth, API Eksternal, Keamanan         │
└──────────────┴─────────────────────────────────────────────────┘
```

---

### 📌 Detail Tanggung Jawab Per Peran

#### 👑 Peran 1: Project Manager / Tech Lead
**Jumlah:** 1 Orang

**Tanggung Jawab:**
- Membuat dan mengelola **repository GitHub** (inisialisasi, branch protection rules, `.gitignore`, `README.md` awal)
- Menyusun **arsitektur proyek** (folder structure, stack yang dipilih, ERD awal)
- Mengelola **GitHub Projects / Issues** sebagai papan manajemen tugas tim
- Melakukan **Code Review & merge Pull Request** dari anggota lain
- Menyusun **laporan akhir** (cover, pendahuluan, penutup, daftar kontribusi)
- Mengkoordinasikan **deployment** aplikasi ke hosting online
- Memimpin **sesi presentasi** kelompok

**Deliverable yang Diperiksa:**
- Repository GitHub dengan history commit yang aktif dari seluruh anggota
- File `README.md` yang lengkap (deskripsi, cara install, screenshot, URL live)
- GitHub Issues / Projects board yang terisi
- Pull Request yang di-review dan di-merge dengan komentar
- File `CONTRIBUTIONS.md` mencatat kontribusi tiap anggota

---

#### 🎨 Peran 2: Frontend Developer
**Jumlah:** 1 Orang

**Tanggung Jawab:**
- Membangun seluruh **halaman publik** dan antarmuka pengguna (UI)
- Implementasi **framework CSS pilihan** (Tailwind CSS / Bootstrap 5) secara konsisten
- Membangun **halaman autentikasi** (Login, Register, Lupa Password)
- Implementasi **Fetch API / Axios** untuk komunikasi dinamis dengan backend
- Memastikan tampilan **responsif** (mobile-friendly)
- Implementasi **UX yang baik**: loading state, error handling di UI, toast notification

**Deliverable yang Diperiksa:**
- Minimal 5 halaman tampilan yang rapi dan responsif
- Implementasi Fetch API yang berjalan (data dinamis dari backend)
- Konsistensi penggunaan framework CSS
- Tidak ada error JavaScript di browser console saat demo
- Komponen UI yang reusable (navbar, card, modal)

---

#### ⚙️ Peran 3: Backend Developer
**Jumlah:** 1 Orang

**Tanggung Jawab:**
- Membangun **Model** (Eloquent ORM / sesuai framework yang dipilih)
- Membangun **Controller** dengan business logic yang bersih
- Mendefinisikan **Routes** (web dan/atau API)
- Implementasi **Validation** request di setiap endpoint
- Implementasi **Middleware** (auth, role)
- Menulis **unit/feature test** (minimal 3 test case)

**Deliverable yang Diperiksa:**
- Minimal 4 buah Model dengan relasi yang tepat
- Controller mengikuti prinsip **Single Responsibility**
- Validasi input di semua form/endpoint
- Response API yang konsisten (format JSON standar: `status`, `message`, `data`)
- Tidak ada logika bisnis di dalam file routes

---

#### 🗄️ Peran 4: Database Engineer
**Jumlah:** 1 Orang

**Tanggung Jawab:**
- Mendesain **ERD (Entity Relationship Diagram)** yang dinormalisasi (minimal 3NF)
- Membuat seluruh file **Migration** database
- Membuat **Seeder** untuk data contoh (dummy data) yang realistis
- Mendokumentasikan **schema database** di laporan
- Mengoptimalkan query dengan **indeks yang tepat**
- Mengelola koneksi ke **database online** (cloud database)
- Memastikan tidak ada **N+1 Query Problem** (gunakan eager loading)

**Deliverable yang Diperiksa:**
- ERD yang tercetak/ter-render di laporan
- File migration yang berjalan bersih (`php artisan migrate --seed`)
- Database terhubung ke layanan cloud (bukan `localhost` saja)
- Minimal 4 tabel relasional (hasMany, belongsTo, dll.)
- Contoh query optimizer: penggunaan `with()` / index di migration

---

#### 🔗 Peran 5: API & Security Engineer
**Jumlah:** 1 Orang

**Tanggung Jawab:**
- Membangun dan mendokumentasikan seluruh **REST API endpoint** (Postman Collection)
- Implementasi **Autentikasi** (Laravel Sanctum / JWT / Passport / sesuai stack)
- Mengintegrasikan minimal **1 API Eksternal** (lihat daftar di bawah)
- Memastikan file `.env` **tidak ter-push** ke GitHub
- Audit keamanan: validasi input, proteksi SQL Injection, XSS
- Menyiapkan file `.env.example` sebagai template konfigurasi

**Pilihan API Eksternal (wajib implementasi minimal 1):**

| Kategori | Layanan | Kegunaan |
|:---|:---|:---|
| Email | Mailtrap / Mailgun / SMTP Gmail | Notifikasi email (konfirmasi, reset password) |
| Maps | Google Maps API / Leaflet.js (OpenStreetMap) | Peta lokasi (toko, properti, dll.) |
| Payment | Midtrans Sandbox / Duitku Sandbox | Simulasi pembayaran |
| AI/Chatbot | Gemini API / OpenAI API | Rekomendasi / chatbot bantuan |
| Storage | Cloudinary / Supabase Storage | Upload dan simpan gambar produk/aset |
| Cuaca | OpenWeatherMap | Informasi cuaca (relevan studi kasus tertentu) |
| Notifikasi | Firebase FCM / Pusher | Real-time notification |

**Deliverable yang Diperiksa:**
- File Postman Collection (`.json`) di-commit ke repository
- Semua endpoint terproteksi dengan token (Bearer Token)
- Bukti integrasi API Eksternal berjalan (screenshot / demo langsung)
- File `.env` **tidak ada** di repository (hanya `.env.example`)
- Penjelasan mekanisme autentikasi saat presentasi

---

## 6. 🏗️ STANDAR TEKNIS WAJIB

### 6.1 Standar Repository GitHub

```
nama-repo-kelompok/
├── .github/
│   └── PULL_REQUEST_TEMPLATE.md
├── app/                    # (atau src/ tergantung framework)
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── tests/
├── .env.example            ✅ WAJIB ADA
├── .gitignore              ✅ WAJIB ADA (.env harus masuk di sini)
├── README.md               ✅ WAJIB ADA
├── CONTRIBUTIONS.md        ✅ WAJIB ADA
└── postman_collection.json ✅ WAJIB ADA
```

### 6.2 Format `README.md` yang Wajib

```markdown
# [Nama Aplikasi]

> [Deskripsi singkat 1-2 kalimat mengenai aplikasi]

## 🌐 Demo Live
[URL aplikasi yang sudah di-deploy, contoh: https://nama-proyek.vercel.app]

## 🔑 Akun Demo Pengujian (WAJIB ADA)
> Mohon gunakan akun testing berikut untuk menguji fitur-fitur di aplikasi tanpa harus mendaftar dari awal:

| No | Role / Hak Akses | Email / Username | Password | Keterangan Akses |
|:--:|:---|:---|:---|:---|
| 1 | **Administrator** | `admin@demo.com` | `password123` | Akses penuh dashboard admin, kelola data, dan laporan |
| 2 | **User Biasa / Pelanggan** | `user@demo.com` | `password123` | Akses belanja, checkout pesanan, dan profil pengguna |
| 3 | **Kasir / Staff (Opsional)** | `staff@demo.com` | `password123` | Akses transaksi kasir / status pesanan |

> ⚠️ **Catatan Penting untuk Tim:**
> Pastikan akun-akun di atas sudah dibuat otomatis melalui **Database Seeder** (`php artisan db:seed`) dan sudah bisa digunakan langsung di website live!

## 👥 Tim Pengembang
| Nama | NIM | Peran Utama | Akun GitHub |
|------|-----|-------------|-------------|
| ... | ... | Project Manager | @username |
| ... | ... | Frontend Developer | @username |
| ... | ... | Backend Developer | @username |
| ... | ... | Database Engineer | @username |
| ... | ... | API & Security | @username |

## 🛠️ Tech Stack
- **Frontend:** HTML5, Tailwind CSS / Bootstrap 5, Vanilla JavaScript (Fetch API)
- **Backend:** Laravel / Express.js / CI4
- **Database:** MySQL / PostgreSQL (Hosting di Supabase / Railway / Aiven)
- **Deployment:** Vercel / Railway / Render

## ⚙️ Cara Install & Menjalankan di Komputer Lokal
1. Clone repo: `git clone https://github.com/...`
2. Salin environment: `cp .env.example .env`
3. Install package: `composer install` dan `npm install`
4. Generate key: `php artisan key:generate`
5. Jalankan migrasi & seeder: `php artisan migrate --seed`
6. Jalankan server: `php artisan serve` dan `npm run dev`

## 📸 Tangkapan Layar Aplikasi (Screenshot) Wajib

> Mahasiswa wajib menyertakan **minimal 8 tangkapan layar (screenshot)** dari website live di dalam folder `docs/screenshots/` repository dan menampilkannya di `README.md` ini:

| No | Nama Tangkapan Layar | File Gambar | Penjelasan Isi Gambar |
|:--:|:---|:---|:---|
| 1 | **Beranda / Katalog Utama** | `docs/screenshots/01_beranda_desktop.png` | Tampilan utuh halaman publik di layar komputer (header, banner, katalog data). |
| 2 | **Tampilan Mobile (HP)** | `docs/screenshots/02_tampilan_mobile.png` | Bukti tampilan responsif di layar smartphone (375px), menu burger terbuka rapi. |
| 3 | **Halaman Autentikasi** | `docs/screenshots/03_login_validasi.png` | Halaman login/register saat memunculkan pesan peringatan error validasi. |
| 4 | **Dashboard Manajemen / Admin** | `docs/screenshots/04_dashboard_admin.png` | Antarmuka panel admin yang memuat ringkasan data, tabel utama, dan tombol aksi. |
| 5 | **Formulir Tambah / Edit Data** | `docs/screenshots/05_form_crud.png` | Formulir input data baru atau modal pengeditan data utama aplikasi. |
| 6 | **Fitur Transaksi / Modul Inti** | `docs/screenshots/06_fitur_utama.png` | Alur inti studi kasus (misal: keranjang & invoice belanja, pencatat transaksi keuangan, atau form booking). |
| 7 | **Pengujian REST API Internal (Postman)** | `docs/screenshots/07_rest_api_postman.png` | Bukti pengujian endpoint API backend sendiri di Postman (menampilkan status 200/201, Bearer token, dan data JSON asli dari database). |
| 8 | **Integrasi API Eksternal** | `docs/screenshots/08_api_eksternal.png` | Bukti layanan luar berjalan (misal: simulasi bayar Midtrans, email masuk Mailtrap, peta lokasi Leaflet, dll.). |

### 💡 Panduan Langkah Mengambil & Memasang Screenshot:
1. **Cara Mengambil Screenshot Bersih di Windows:**
   * Tekan tombol `Windows + Shift + S` pada keyboard.
   * Blok area layar browser yang ingin difoto, lalu paste (`Ctrl + V`) ke aplikasi Paint atau langsung simpan.
2. **Cara Screenshot Tampilan Layar HP (Mobile View):**
   * Buka website di Google Chrome, tekan tombol `F12`.
   * Klik ikon ponsel/tablet di pojok kiri atas jendela DevTools (`Ctrl + Shift + M`).
   * Pilih tipe perangkat **iPhone SE** atau atur lebar ke **375px**, lalu ambil screenshot.
3. **Cara Menyimpan dan Menampilkan di GitHub:**
   * Buat folder `docs/screenshots/` di dalam folder proyek kalian.
   * Simpan file gambar dengan format PNG atau JPG.
   * Masukkan ke dalam Git: `git add docs/screenshots/`, lalu commit dan push.
   * Tautkan ke dalam `README.md` menggunakan format markdown:  
     `![Tampilan Beranda](docs/screenshots/01_beranda_desktop.png)`
```

### 6.3 Strategi Git Branching (GitHub Flow)

```
main (production-ready, protected)
  └── dev (integrasi semua fitur)
        ├── feature/auth-login       (Peran 5)
        ├── feature/product-crud     (Peran 3)
        ├── feature/frontend-home    (Peran 2)
        ├── feature/database-schema  (Peran 4)
        └── feature/api-external     (Peran 5)
```

> [!WARNING]
> **Dilarang keras** melakukan `push` langsung ke branch `main`. Semua perubahan wajib melalui **Pull Request** dan di-review minimal oleh 1 anggota lain.

### 6.4 Standar Response API

Semua endpoint API wajib merespons dalam format JSON yang konsisten:

```json
// Sukses
{
  "status": "success",
  "message": "Data berhasil diambil.",
  "data": { ... }
}

// Gagal / Error
{
  "status": "error",
  "message": "Pesan error yang informatif.",
  "errors": { ... }
}
```

### 6.5 Standar Keamanan Minimal

| No | Aspek | Implementasi Wajib |
|:--:|:---|:---|
| 1 | **Secret Management** | `.env` tidak di-push, ada `.env.example` |
| 2 | **Autentikasi** | Token-based (Sanctum/JWT) untuk semua endpoint sensitif |
| 3 | **Validasi Input** | Semua field di-validasi di sisi server |
| 4 | **SQL Injection** | Gunakan ORM/Query Builder, bukan raw SQL |
| 5 | **Password Hashing** | `bcrypt` / `argon2`, **bukan** MD5 atau plaintext |
| 6 | **CORS** | Konfigurasi CORS yang tepat di backend |
| 7 | **HTTPS** | Hosting wajib menggunakan HTTPS |

---

## 7. ⏱️ ROADMAP MILESTONE LENGKAP: 4 FASE PROYEK

Proyek kelompok dirancang dengan memisahkan secara tegas antara **tahap analisis/desain**, **tahap pengkodingan murni selama 4 minggu**, **tahap sidang presentasi**, dan **tahap finalisasi laporan**.

```
┌────────────────────────────────────────────────────────────────────────┐
│ FASE A: PRA-PENGKODINGAN (Analisis Kebutuhan & Perancangan Sistem)     │
│ • M-Pra1: Studi Kasus, Proses Bisnis & Analisis Kebutuhan (FR & NFR)  │
│ • M-Pra2: Perancangan Arsitektur, ERD Database 3NF, Wireframe, & Git   │
├────────────────────────────────────────────────────────────────────────┤
│ FASE B: 4 MINGGU PENGKODINGAN MURNI (Development Sprint)               │
│ • Minggu 1 (Sprint 1): Setup Framework, Cloud DB (Supabase), Migration │
│ • Minggu 2 (Sprint 2): Core Backend, REST API CRUD, Validasi & Auth    │
│ • Minggu 3 (Sprint 3): Slicing UI Modern, Fetch API & API Eksternal    │
│ • Minggu 4 (Sprint 4): Cloud Deploy, Security, & UAT Silang Kelompok   │
├────────────────────────────────────────────────────────────────────────┤
│ FASE C: SESI PRESENTASI & SIDANG DEMO LIVE (21 – 31 Desember 2026)     │
│ • Demonstrasi Website Live, Postman Collection, & Uji Pemahaman Kode   │
├────────────────────────────────────────────────────────────────────────┤
│ FASE D: PASCA-PRESENTASI (Penyusunan & Pengumpulan Laporan Akhir)      │
│ • Finalisasi Dokumen Laporan BAB I–V Memuat Catatan Revisi Sidang      │
└────────────────────────────────────────────────────────────────────────┘
```

---

### 🅰️ FASE A: PRA-PENGKODINGAN (Penyusunan Product Requirements Document / PRD)
*(Dikerjakan sebelum sprint pengkodingan dimulai — tidak memotong kuota 4 minggu coding)*

> [!TIP]
> **Standar & Contoh Rujukan PRD:**  
> Seluruh deliverable Fase A (M-Pra1 & M-Pra2) wajib dikemas ke dalam satu dokumen resmi bernama **Product Requirements Document (PRD)**. Gunakan panduan anatomi 7 bab dan contoh konkret utuhnya di:  
> 📄 **[PANDUAN_DAN_CONTOH_PRD_PROYEK.md](PANDUAN_DAN_CONTOH_PRD_PROYEK.md)**

#### 📌 Milestone Pra-1 (M-Pra1): Analisis Kebutuhan Sistem & Proses Bisnis (Bab 1–4 PRD)
- [ ] Kelompok dibentuk (3–5 orang), pembagian peran disepakati, dan 1 studi kasus didaftarkan ke Dosen.
- [ ] Menyusun **Alur Proses Bisnis** aplikasi (diagram alir / Flowchart / Activity Diagram).
- [ ] Merumuskan **Profil Pengguna Sasaran (User Personas)**: Menentukan peran pembeli/user dan administrator.
- [ ] Merumuskan **Kebutuhan Fungsional (Functional Requirements / FR)**: Minimal 8 fitur fungsional spesifik yang dituliskan menggunakan format standar *User Story* (*As a [Role], I want to [Action], So that [Benefit]*) lengkap dengan matriks prioritas MoSCoW dan *Acceptance Criteria* yang terukur.
- [ ] Merumuskan **Kebutuhan Non-Fungsional (Non-Functional Requirements / NFR)**: Keamanan (Sanctum/Anti-XSS/Rate Limiting), performa (Eager Loading N+1, OOM prevention, debouncing), integritas data (`DB::transaction` rollback), dan responsivitas mobile (375px).

#### 📌 Milestone Pra-2 (M-Pra2): Perancangan Arsitektur, ERD Database & Wireframe UI (Bab 5–7 PRD)
- [ ] Merancang **Entity Relationship Diagram (ERD)** yang telah dinormalisasi (minimal 3NF, minimal 4 entitas/tabel berelasi dengan tipe data, batasan foreign key, dan kamus data yang jelas).
- [ ] Merancang **Kontrak Spesifikasi RESTful API**: Menyusun tabel metode HTTP, endpoint, format request payload, dan struktur response JSON standar (`status/message/data`).
- [ ] Merancang **Wireframe / Mockup Antarmuka Pengguna (UI)** minimal 5 halaman utama (Beranda Publik, Halaman List/Katalog, Halaman Detail, Halaman Form Transaksi/Input, dan Dashboard Admin).
- [ ] PM membuat **Repository GitHub (Public)**, menambahkan seluruh anggota tim sebagai kolaborator, membuat branch `dev`, dan menginisialisasi **GitHub Projects / Issues Board** untuk membagi kartu tugas tim.
- [ ] **Konsultasi & Pengesahan PRD:** Mengunggah draf PRD ke **Gem Asisten Praktikum Web 2** untuk diaudit (cek kelengkapan FR, NFR, ERD, dan kontrak API), lalu menyerahkannya ke Dosen untuk mendapatkan persetujuan tertulis sebelum mulai mengoding di Fase B.

---

### 🅱️ FASE B: 4 MINGGU PENGKODINGAN MURNI (Development Sprint)

#### 📅 Minggu 1 (Sprint 1) — Setup Framework, Cloud DB & Migration (Hari 1–7)
- [ ] Setup project framework backend (Laravel 10/11/12+ / Node.js / Python) di branch `dev`.
- [ ] Konfigurasi koneksi ke **Cloud Database online** (Supabase / Railway / Aiven / Neon).
- [ ] Database Engineer: Membuat seluruh berkas migration tabel fisik sesuai ERD yang disetujui.
- [ ] Database Engineer: Membuat Seeder realistis (akun admin, akun user, dan sampel data transaksi).
- [ ] Seluruh anggota melakukan clone repository, setup environment `.env`, dan mengeksekusi migrasi ke Cloud Database.

**🛑 GATE CHECKPOINT 1 (Akhir Minggu 1):**

> ### 🛑 GATE CHECKPOINT 1: Verifikasi Setup & Database Cloud
> | No | Komponen Uji | Cara / Perintah Cek | Indikator Lolos 🟢 | Solusi Jika Gagal 🔴 |
> |:--:|:---|:---|:---|:---|
> | 1 | **Repository GitHub** | Buka URL repo di browser penyamaran | Repository Public, ada `.gitignore`, `.env.example`, `README.md` | Ubah visibilitas repo ke Public, push `.gitignore` |
> | 2 | **Koneksi Database Cloud** | Jalankan `php artisan migrate:fresh --seed` (atau script ORM) | Tabel fisik dan data seeder sukses terbuat di remote Cloud DB tanpa error timeout | Cek port connection pooler (misal Supabase port 6543 vs 5432), cek variabel `.env` |
> | 3 | **Kolaborasi Multi-Device** | Semua anggota menjalankan aplikasi di laptop masing-masing | Semua anggota berhasil terhubung ke Cloud Database yang sama | Pastikan IP remote database diizinkan (*allow from anywhere 0.0.0.0/0*) |
> | 4 | **Integritas ERD** | Cek relasi foreign key di database cloud GUI | Minimal 4 tabel saling berelasi dengan batasan `CASCADE` yang tepat | Perbaiki urutan migration agar tabel induk dibuat lebih dahulu |
>
> ⛔ **JANGAN LANJUTKAN KE MINGGU 2 JIKA SELURUH ANGGOTA BELUM BISA TERHUBUNG KE DATABASE CLOUD!**

---

#### 📅 Minggu 2 (Sprint 2) — Core Backend, RESTful API & Validasi (Hari 8–14)
- [ ] Backend Developer: Membangun Model Eloquent dengan proteksi `$fillable` dan definisi relasi (`hasMany`, `belongsTo`, `belongsToMany`).
- [ ] API Engineer: Membangun API Resource Controller untuk seluruh operasi CRUD utama.
- [ ] Backend Developer: Menerapkan **FormRequest Validation** ketat dengan pesan kustom berbahasa Indonesia (HTTP 422 jika gagal).
- [ ] API & Security Engineer: Mengonfigurasi autentikasi token (Sanctum/JWT) serta endpoint `/api/login`, `/api/register`, dan `/api/logout`.
- [ ] Backend: Membungkus mutasi multi-tabel dalam **Database Transaction (`DB::transaction`)** untuk mencegah data korup.
- [ ] API Engineer: Mendokumentasikan dan mengekspor **Postman Collection v2.1**.

**🛑 GATE CHECKPOINT 2 (Akhir Minggu 2):**

> ### 🛑 GATE CHECKPOINT 2: Verifikasi Core Backend & RESTful API
> | No | Komponen Uji | Cara / Perintah Cek | Indikator Lolos 🟢 | Solusi Jika Gagal 🔴 |
> |:--:|:---|:---|:---|:---|
> | 1 | **CRUD API Response** | Kirim request GET/POST via Postman | Respons JSON terstruktur standar (`status`, `message`, `data`) dengan status code `200` atau `201` | Periksa return statement di controller, pastikan format JSON konsisten |
> | 2 | **Validasi Server-Side** | Kirim body JSON kosong ke endpoint POST/PUT | Server merespons **HTTP 422 Unprocessable Content** dengan rincian pesan error per field | Pasang FormRequest / fungsi validasi, hindari validasi hanya di frontend |
> | 3 | **Autentikasi Token** | Akses endpoint rahasia tanpa Bearer Token di Postman | Server menolak dengan **HTTP 401 Unauthorized**; jika diberi token, akses diizinkan | Pasang middleware auth (misal `auth:sanctum`), periksa header `Authorization` |
> | 4 | **Proteksi N+1 Query** | Periksa query log kueri relasi di controller | Menggunakan Eager Loading (`with()`), tidak ada loop query berulang | Ganti pemanggilan lazy loading dalam loop dengan `Model::with('relasi')->get()` |
>
> ⛔ **JANGAN LANJUTKAN KE MINGGU 3 JIKA ENDPOINT API BELUM MERESPONS SESUAI SPESIFIKASI DI POSTMAN!**

---

#### 📅 Minggu 3 (Sprint 3) — Frontend UI, Fetch API & API Eksternal (Hari 15–21)
- [ ] Frontend Developer: Slicing minimal 5 halaman antarmuka pengguna menggunakan **framework CSS modern (Tailwind CSS / DaisyUI / Flowbite) — Dilarang Bootstrap**.
- [ ] Frontend Developer: Mengintegrasikan **Fetch API (`async/await`)** ke seluruh endpoint backend untuk menampilkan data dinamis.
- [ ] Frontend Developer: Menerapkan UX yang baik: animasi loading spinner, feedback alert toast, dan teknik **Debounce** pada kolom pencarian data.
- [ ] API & Security Engineer: Mengintegrasikan **minimal 1 API Eksternal** (Payment Gateway Midtrans, RajaOngkir, Google Maps, OpenWeather, Email API Mailtrap, dll.).
- [ ] Backend & Frontend: Mengonfigurasi header **CORS** agar frontend dan backend dapat bertukar data tanpa diblokir browser.

**🛑 GATE CHECKPOINT 3 (Akhir Minggu 3):**

> ### 🛑 GATE CHECKPOINT 3: Verifikasi Integrasi Frontend & API Eksternal
> | No | Komponen Uji | Cara / Perintah Cek | Indikator Lolos 🟢 | Solusi Jika Gagal 🔴 |
> |:--:|:---|:---|:---|:---|
> | 1 | **Tampilan UI Modern** | Buka 5 halaman web di browser | Tampilan rapi, konsisten, menggunakan Tailwind/DaisyUI, responsif mobile (375px) tanpa scrollbar horizontal | Perbaiki grid/flexbox, bersihkan style CSS yang bocor |
> | 2 | **Integrasi Fetch Dinamis** | Tambah data di form UI frontend | Data tersimpan ke Cloud DB dan langsung tampil di UI tanpa reload halaman penuh | Buka Inspect Element tab Network/Console, periksa error CORS atau JSON syntax |
> | 3 | **Layanan API Eksternal** | Jalankan fitur pihak ketiga di browser | API eksternal merespons nyata (misal: popup snap Midtrans muncul / email simulasi terkirim / peta ter-render) | Cek API Key di `.env`, periksa kuota sandbox / provider API |
> | 4 | **Autentikasi di Sisi Klien** | Login di web ➡️ simpan token ➡️ logout | Token tersimpan aman di `localStorage`/cookie, halaman protected terlindungi dari pengunjung liar | Pasang logika proteksi rute di JavaScript (redirect ke `/login` jika token nihil) |
>
> ⛔ **JANGAN LANJUTKAN KE MINGGU 4 JIKA APLIKASI BELUM BERJALAN END-TO-END SECARA UTUH DI LOCALHOST!**

---

#### 📅 Minggu 4 (Sprint 4) — Deployment Cloud, Security Hardening & UAT Silang (Hari 22–30)
- [ ] PM & Tim: Deploy frontend dan backend ke layanan cloud online (Vercel / Railway / Render / Fly.io / cPanel) dengan HTTPS aktif.
- [ ] PM: Mengonfigurasi variabel lingkungan produksi (*Environment Variables*) di dashboard hosting online.
- [ ] Seluruh Tim: Melakukan **Audit Kinerja Google Lighthouse** (skor Performance minimal 70) dan **Audit Keamanan** (memastikan `/.env` berstatus 403/404 Forbidden).
- [ ] API Engineer: Memastikan berkas `postman_collection.json` terbaru sudah di-push ke root repository GitHub.
- [ ] PM: Memperbarui berkas `README.md` (wajib memuat tabel **Akun Demo Testing**) dan `CONTRIBUTIONS.md`.
- [ ] **UAT Silang Antar-Kelompok (*Peer Testing*):** Menyerahkan URL live ke kelompok mitra penguji untuk mengisi lembar penerimaan pengguna (UAT Sheet).

**🛑 GATE CHECKPOINT 4 (Akhir Minggu 4):**

> ### 🛑 GATE CHECKPOINT 4 (Akhir Minggu 4): Verifikasi Kesiapan Deployment, Keamanan, & Presentasi
> | No | Komponen Uji | Cara / Perintah Cek | Indikator Lolos (Lampu Hijau 🟢) | Solusi Jika Gagal (Lampu Merah 🔴) |
> |:--:|:---|:---|:---|:---|
> | 1 | **Status URL Live Production** | Buka URL publik website (Vercel/Railway) di browser HP luar jaringan kampus | Halaman terbuka sempurna (HTTP 200), tidak ada layar putih, styling Tailwind terkompilasi rapi | Periksa build logs di dashboard hosting, cek konfigurasi root directory & base URL |
> | 2 | **Koneksi Database Cloud Live** | Lakukan aksi Tambah/Ubah data di website live, cek dashboard Cloud DB | Data baru benar-benar tersimpan di database online, bukan tersimpan di laptop developer | Periksa variabel `DB_HOST`, `DB_PORT`, `DB_PASSWORD` di menu Environment Variables hosting |
> | 3 | **Proteksi Berkas Kunci (`.env`)** | Ketik di browser: `https://[url-website-live]/.env` | Muncul respon **403 Forbidden** atau **404 Not Found** (kunci rahasia terkunci rapat) | Periksa web server root (`/public`), jangan letakkan file `.env` di dalam folder public |
> | 4 | **Artefak Git & Dokumentasi** | Periksa branch `main` di repository GitHub kelompok | Terdapat file `postman_collection.json`, `README.md` memuat URL live & tabel akun demo, serta `CONTRIBUTIONS.md` | Commit berkas artefak yang kurang dan push ke branch `main` |
> | 5 | **Kelulusan UAT Silang** | Periksa formulir UAT Silang pada Bagian 8.2 | Diisi lengkap oleh kelompok penilai mitra dengan status minimal 90% skenario Lolos | Perbaiki bug kritis yang dilaporkan oleh kelompok penguji sebelum presentasi |
>
> ⛔ **JANGAN MAJU KE SESI PRESENTASI JIKA SALAH SATU INDIKATOR DI ATAS MASIH MERAH!**

---

### 🎤 FASE C: SESI PRESENTASI & SIDANG DEMO LIVE (21 – 31 DESEMBER 2026)
- Setiap kelompok tampil secara bergantian di hadapan **Dosen dan Asisten Praktikum** (durasi total 25–30 menit).
- **Mendemonstrasikan Website Live:** Menguji fitur utama, alur transaksi, respons validasi, dan integrasi API eksternal langsung pada URL produksi online.
- **Sesi Tanya Jawab Individu:** Setiap anggota tim wajib menjawab pertanyaan teknis seputar baris kode, fungsi, dan commit yang dikerjakannya (penentuan nilai individu berbasis *ceiling* nilai kelompok).
- **Pencatatan Masukan Dosen:** Tim mencatat seluruh saran arsitektur, temuan *corner-case bug*, dan rekomendasi perbaikan dari Dosen untuk disempurnakan pada laporan akhir.

---

### 📝 FASE D: PASCA-PRESENTASI (Penyusunan & Pengumpulan Laporan Akhir)
- Dilakukan **SETELAH** sesi presentasi selesai (diberikan tenggat waktu maksimal 7 hari pasca-presentasi).
- Tim menyusun dokumen **Laporan Akhir Lengkap (BAB I s/d BAB V + Lampiran)** dengan memasukkan hasil uji UAT, tangkapan layar sistem live, serta catatan refleksi hasil sidang presentasi.
- Mengunggah berkas Laporan Akhir (PDF) ke Google Classroom dan memperbarui link URL Live serta GitHub di Google Spreadsheet kelas.

---

## 8. 🧪 FORMULIR PENGUJIAN APLIKASI WEB (TESTING SHEET & UAT SILANG)

Pengujian dibagi secara profesional menjadi 2 bagian: **Pengujian Fungsional Internal (Black Box)** yang dilakukan oleh tim pengembang sendiri, dan **Pengujian Penerimaan Pengguna (User Acceptance Testing / UAT Silang)** yang dilakukan secara independen oleh kelompok mahasiswa lain.

> [!IMPORTANT]
> Sebelum maju presentasi, **seluruh anggota kelompok WAJIB melakukan pengujian mandiri (*self-testing*)** terhadap website live mereka.
> Hasil pengujian pada formulir di bawah ini **WAJIB dicantumkan di Laporan Akhir (BAB IV) dan Slide Presentasi**.
> 
> Saat sesi presentasi, **Dosen dan Asisten Praktikum akan memvalidasi langsung** apakah fitur-fitur yang dicentang "Lolos 🟢" benar-benar berjalan sesuai kenyataan!

---

### 8.1 Tabel Pengujian Fungsional (Black Box Testing)

Setiap kelompok wajib menguji skenario fungsional berikut pada website live dan **melampirkan tangkapan layar (screenshot) sebagai bukti nyata** di BAB IV Laporan Akhir:

| No | Modul / Fitur | Skenario Pengujian (Aksi yang Dicoba) | Data Uji (Input / Kredensial) | Hasil yang Diharapkan (Expected Result) | Hasil Aktual | Status | Bukti Screenshot (BAB IV) |
|:--:|:---|:---|:---|:---|:---|:---:|:---|
| **1** | **Autentikasi: Login Sukses** | Memasukkan username/email dan password yang benar dari akun demo | Username: `admin@demo.com`<br>Password: `password123` | Berhasil login, token tersimpan di browser, diarahkan ke dashboard | Masuk ke dashboard | 🟢 Lolos | **Gambar 4.1:** Layar dashboard & tab LocalStorage memuat token |
| **2** | **Autentikasi: Login Gagal** | Memasukkan password yang salah | Username: `admin@demo.com`<br>Password: `salah123` | Muncul pesan error peringatan merah di form login, tidak bisa masuk | Muncul alert merah | 🟢 Lolos | **Gambar 4.2:** Form login dengan pesan error merah |
| **3** | **Hak Akses: Proteksi Halaman** | Membuka URL admin langsung di browser tab penyamaran (incognito) | URL: `https://.../admin/dashboard` | Browser menolak dan langsung redirect ke halaman login | Redirect ke `/login` | 🟢 Lolos | **Gambar 4.3:** URL ditolak & kembali ke halaman login |
| **4** | **CRUD: Tambah Data Baru** | Mengisi form input tambah data utama dan klik Simpan | Semua kolom diisi data valid | Notifikasi sukses muncul, data baru langsung muncul di tabel tanpa reload penuh | Data masuk ke list | 🟢 Lolos | **Gambar 4.4:** Form input & data baru tampil di tabel |
| **5** | **CRUD: Validasi Input Kosong** | Mengosongkan kolom wajib dan klik Simpan | Form dibiarkan kosong | Muncul pesan error HTTP 422 di bawah input yang kosong (form tidak terkirim) | Muncul teks error | 🟢 Lolos | **Gambar 4.5:** Tab Network HTTP 422 & teks merah di form |
| **6** | **CRUD: Ubah Data (Edit)** | Mengubah salah satu kolom data lama dan klik Update | Mengubah nama/harga | Data di tabel terbarui secara real-time | Data berubah | 🟢 Lolos | **Gambar 4.6:** Modal edit & tabel dengan data terbarui |
| **7** | **CRUD: Hapus / Soft Delete** | Mengklik tombol Hapus pada salah satu baris data | Klik tombol 'Hapus' & konfirmasi | Muncul pop-up konfirmasi, data hilang dari tabel, tersimpan `deleted_at` di DB | Data terhapus | 🟢 Lolos | **Gambar 4.7:** Pop-up konfirmasi & data terhapus |
| **8** | **REST API Internal (Backend)** | Menguji endpoint API milik sendiri di Postman dengan Bearer Token | `GET /api/products` atau `POST /api/orders` | Respon JSON standar (`status`, `message`, `data`) berisi data asli database cloud | Respon 200/201 JSON | 🟢 Lolos | **Gambar 4.8:** Jendela Postman status 200 & data JSON DB |
| **9** | **Integrasi API Eksternal** | Menjalankan fitur yang memanggil API pihak ketiga | Trigger tombol (bayar/kirim email/cek peta) | Berhasil merespons data dari layanan luar (misal: notifikasi email masuk/peta tampil) | Fitur luar jalan | 🟢 Lolos | **Gambar 4.9:** Layar pop-up Midtrans / Email Mailtrap / Peta |
| **10** | **Autentikasi: Logout** | Mengklik tombol Logout di navbar/sidebar | Klik Logout | Token di browser dihapus, halaman diarahkan kembali ke halaman depan/login | Berhasil logout | 🟢 Lolos | **Gambar 4.10:** Layar login kembali & token terhapus |

---

### 8.2 👥 FORMULIR PENGUJIAN PENERIMAAN PENGGUNA (USER ACCEPTANCE TESTING / UAT SILANG)

> [!IMPORTANT]
> **Definisi UAT Standar Industri:** UAT bukanlah pengujian oleh tim pengembang sendiri, melainkan pengujian oleh **pengguna akhir (*end-user*) atau pihak independen**.  
> Pada Minggu ke-4, setiap kelompok **WAJIB melakukan UAT Silang (*Peer-Group Testing*)**:
> * Kelompok kalian akan menguji aplikasi live milik **Kelompok Mitra** yang ditunjuk.
> * Sebaliknya, perwakilan Kelompok Mitra akan menguji aplikasi live milik kalian.
> * Hasil formulir UAT Silang di bawah ini **WAJIB ditandatangani/divalidasi oleh perwakilan penguji dan dilampirkan di BAB IV Laporan Akhir**.

#### Informasi Pengujian UAT Silang:
* **Kelompok Pengembang (Pembuat Web) :** Kelompok [Nomor] — [Nama Aplikasi]
* **Kelompok Mitra Penguji (Pihak Penguji) :** Kelompok [Nomor Kelompok Mitra]
* **Nama Perwakilan Penguji               :** [Nama Lengkap Mahasiswa Penguji] (NPM: [NPM])
* **Tanggal Pelaksanaan UAT Silang        :** [Tanggal di Akhir Minggu 4 / Sprint 4]
* **URL Website Live yang Diuji           :** `https://...`

#### Tabel Lembar Skenario UAT Silang:

| No | Skenario Perjalanan Pengguna (*User Journey*) | Langkah Aksi Penguji Mitra | Kriteria Penerimaan (*Acceptance Criteria*) | Hasil Aktual Pengamatan Penguji | Status | Catatan / Masukan Penguji Mitra |
|:--:|:---|:---|:---|:---|:---:|:---|
| **UAT-1** | **Eksplorasi Katalog & Kemudahan Navigasi** | Membuka beranda di HP/laptop, mencoba menu navigasi, dan mengetik di search bar | Tampilan modern (Tailwind), pencarian berjeda halus (*debounced*), tidak ada lag, navigasi intuitif | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis saran kemudahan penggunaan] |
| **UAT-2** | **Alur Registrasi & Validasi Input** | Mencoba mendaftar akun baru dengan mengosongkan password, lalu daftar dengan data valid | Muncul pesan error ramah jika data salah, dan berhasil mendaftar jika data benar | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis saran pengalaman pengguna] |
| **UAT-3** | **Alur Transaksi Inti Bisnis** | Menjalankan fitur utama (misal: pesan produk, booking jadwal, buat tugas, catat kas) | Transaksi tersimpan ke Cloud DB, data muncul di riwayat tanpa refresh, notifikasi toast muncul | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis saran fungsionalitas] |
| **UAT-4** | **Pengalaman Fitur API Eksternal** | Menekan tombol bayar / cek ongkir / kirim email / lihat peta | Muncul respons pihak ketiga (popup Midtrans/email Mailtrap/peta Google) tanpa crash | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis kendala eksternal jika ada] |
| **UAT-5** | **Manajemen Panel Admin (CRUD)** | Login dengan akun demo admin, mencoba tambah dan edit salah satu data | Admin bisa mengelola data dengan mudah, validasi form aktif, data terbarui secara real-time | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis saran tampilan dashboard] |
| **UAT-6** | **Uji Ketahanan & Keamanan Dasar** | Mencoba membuka URL rahasia admin tanpa login & mencoba membuka `/.env` | Ditolak oleh sistem (redirect ke login / HTTP 403 Forbidden), data rahasia tidak bocor | [Tulis hasil pengamatan] | 🟢 Diterima<br>🔴 Ditolak | [Tulis evaluasi keamanan] |

> **Pernyataan Kelayakan Penguji Mitra:**  
> *"Berdasarkan hasil pengujian di atas, kami menyatakan bahwa sistem ini: **[ ] LAYAK / [ ] PERLU PERBAIKAN SEBELUM PRESENTASI** untuk didemonstrasikan di hadapan Dosen dan Asisten Praktikum."*  
> **Tanda Tangan / Validasi Penguji Mitra:** `[Nama Mahasiswa Penguji Mitra]`

---

### 8.3 Tabel Pengujian Kinerja & Non-Fungsional

Uji juga performa dan kenyamanan aplikasi kalian dengan standar berikut:

| No | Parameter Uji | Cara / Alat Pengujian | Kriteria Lolos (Lampu Hijau 🟢) | Hasil Aktual Kelompok | Bukti Screenshot (BAB IV) |
|:--:|:---|:---|:---|:---:|:---|
| **1** | **Responsivitas HP** | Buka URL live di smartphone atau Inspect Element Chrome mode HP (375px) | Tidak ada teks kepotong, tidak ada geser samping (*horizontal scrollbar*), menu burger berfungsi | [Tulis hasil uji] | **Gambar 4.11:** Tampilan layar HP 375px rapi tanpa scrollbar samping |
| **2** | **Kecepatan Web** | Jalankan audit Google Lighthouse di Chrome DevTools pada halaman utama | Skor Performance minimal 70, Accessibility minimal 80 | Skor: __ / 100 | **Gambar 4.12:** Lingkaran skor hasil audit Google Lighthouse |
| **3** | **Proteksi Secret** | Buka URL: `[URL_Live_Web]/.env` di tab incognito browser | Muncul error 403 Forbidden atau 404 Not Found (file rahasia tidak boleh terbuka) | [Tulis status HTTP] | **Gambar 4.13:** Layar browser status 403/404 saat akses `/.env` |
| **4** | **Pencegahan Double Submit** | Klik tombol simpan transaksi/checkout 3 kali secara cepat | Tombol otomatis nonaktif (*disabled*) dan muncul animasi loading, data tidak dobel | [Tulis hasil uji] | **Gambar 4.14:** Tombol berubah warna redup (disabled) saat proses kirim |

---

### 8.4 📖 PANDUAN LANGKAH DEMI LANGKAH CARA MELAKUKAN PENGUJIAN (SOP TESTING)

> [!TIP]
> Ikuti panduan praktis langkah demi langkah berikut agar seluruh anggota tim bisa mempraktikkannya sendiri di laptop masing-masing dan mengambil screenshot pembuktiannya untuk Laporan Bab IV:

#### 1. Cara Menguji Login & Simpan Token (Uji No. 1)
1. Buka website live kalian di browser, klik menu **Login**.
2. Masukkan username/email dan password akun demo pengujian yang benar.
3. Tekan tombol `F12` pada keyboard untuk membuka **Developer Tools**.
4. Klik tab **Application** (di Chrome) -> Di bilah sebelah kiri, klik panah kecil pada **Local Storage** -> Klik alamat website kalian.
5. **Cek Hasil:** Jika berhasil, harus ada baris data dengan key bernama `token` yang berisi deretan karakter panjang acak (Bearer Token). Jika token ada dan layar berpindah ke dashboard, beri centang **🟢 Lolos**.
6. **Ambil Bukti Screenshot:** Ambil tangkapan layar yang menampilkan dashboard dan tab Application DevTools yang memperlihatkan adanya token tersebut (untuk **Gambar 4.1**).

> 🔒 **Pertanyaan Keamanan: Apakah Aman Kode Token Ini Muncul di DevTools / F12?**
> * **Jawabannya: SANGAT AMAN DAN WAJAR!**
> * Token ini ibarat **"Kunci Kamar Hotel"** atau **"Karcis Parkir"** yang memang dipegang oleh pengunjung di sakunya (browser laptopnya sendiri). Wajar jika pengunjung bisa melihat kunci kamarnya sendiri saat membuka sakunya (menekan F12).
> * Token ini hanya bisa digunakan untuk mengakses data milik akun demo tersebut, dan server backend selalu memvalidasi masa berlaku token.
> * *Catatan untuk Laporan:* Karena ini akun demo testing di lingkungan praktikum, memunculkan token ini di screenshot laporan sangat aman dan justru menjadi bukti bahwa sistem autentikasi kalian benar-benar berjalan!

#### 2. Cara Menguji Proteksi Halaman Rahasia (Uji No. 3)
1. Buka tab baru di browser dalam mode **Incognito / Penyamaran** (`Ctrl + Shift + N`) agar riwayat login kalian benar-benar bersih.
2. Salin dan tempel alamat URL dashboard admin kalian langsung ke bilah alamat (contoh: `https://namaprojek.vercel.app/admin/dashboard`), lalu tekan **Enter**.
3. **Cek Hasil:** Website yang aman **wajib menolak** kamu dan otomatis mengarahkanmu kembali ke halaman login (`/login`). Jika halaman admin tetap bisa dibuka tanpa login, artinya sistem keamanan rute kalian masih bocor!
4. **Ambil Bukti Screenshot:** Ambil foto browser incognito saat ter-redirect kembali ke halaman login (untuk **Gambar 4.3**).

#### 3. Cara Menguji Validasi Formulir Kosong / HTTP 422 (Uji No. 5)
1. Buka halaman formulir (misal: form Tambah Barang, form Registrasi, atau form Checkout).
2. Biarkan semua kotak input kosong melompong (jangan diketik apapun).
3. Buka jendela `F12` -> Klik tab **Network**.
4. Klik tombol **Simpan / Bayar / Submit**.
5. **Cek Hasil:**
   * Di tab *Network*, cari baris request yang baru saja terkirim. Statusnya harus berwarna merah dengan angka **`422 Unprocessable Content`**.
   * Di tampilan layar pengguna, harus muncul teks peringatan berwarna merah di bawah kotak yang kosong (misal: *"Kolom nama wajib diisi"*).
6. **Ambil Bukti Screenshot:** Ambil foto layar yang menampilkan teks peringatan merah sekaligus tab Network yang bertuliskan status 422 (untuk **Gambar 4.5**).

#### 4. Cara Menguji RESTful API Internal Backend via Postman (Uji No. 8)
1. Buka aplikasi **Postman**.
2. Masukkan URL endpoint API kalian, misal: `https://api-proyek.railway.app/api/products` dengan method `GET`.
3. Di tab **Headers**, pastikan ada `Accept: application/json`.
4. Jika endpoint membutuhkan login, buka tab **Authorization** -> pilih Type: **Bearer Token** -> masukkan token yang didapat dari login.
5. Klik tombol biru **Send**.
6. **Cek Hasil:**
   * Status di pojok kanan atas menunjukkan **`200 OK`** (atau `201 Created` jika tambah data).
   * Bagian *Body* di bawah menampilkan format data JSON asli yang bersumber dari database cloud (bukan data tiruan hardcode).
7. **Ambil Bukti Screenshot:** Ambil foto layar Postman lengkap dengan URL, status 200 OK, dan isi JSON datanya (untuk **Gambar 4.8**).

#### 5. Cara Menguji Hapus Data / Soft Delete (Uji No. 7)
1. Buka halaman daftar data di panel admin.
2. Klik tombol **Hapus** pada salah satu baris data contoh.
3. Pastikan muncul jendela pop-up konfirmasi: *"Apakah Anda yakin ingin menghapus data ini?"*.
4. Klik tombol "Ya, Hapus".
5. **Cek Hasil:** Data tersebut harus seketika menghilang dari tabel tampilan layar tanpa perlu kalian me-refresh halaman browser. Buka database cloud kalian: pastikan baris data tersebut sebenarnya masih ada di database, tetapi kolom `deleted_at` sudah terisi waktu penghapusan.
6. **Ambil Bukti Screenshot:** Ambil foto pop-up konfirmasi dan tabel setelah data terhapus (untuk **Gambar 4.7**).

#### 6. Cara Menguji Tampilan Responsif Layar HP (Uji No. 1 Kinerja)
1. Buka halaman utama website kalian di Google Chrome.
2. Tekan tombol keyboard `F12` untuk membuka Developer Tools.
3. Tekan tombol `Ctrl + Shift + M` (ikon bergambar ponsel dan tablet di pojok kiri atas jendela DevTools).
4. Pada kotak drop-down ukuran di bagian atas layar, pilih **iPhone SE** atau atur manual lebarnya menjadi **375 px**.
5. **Cek Hasil:**
   * Coba gulir (*scroll*) mouse ke bawah: seluruh teks dan kartu harus tersusun rapi 1 kolom ke bawah.
   * Coba geser mouse ke kanan dan kiri: **HARAM ADA geser samping (*horizontal scrollbar*)**!
   * Klik tombol menu burger (garis tiga di pojok kanan atas): menu navigasi harus membuka dan menutup dengan lancar.
6. **Ambil Bukti Screenshot:** Ambil foto layar laptop kalian saat menampilkan simulasi ukuran 375px tersebut (untuk **Gambar 4.11**).

#### 7. Cara Menguji Kecepatan Website dengan Google Lighthouse (Uji No. 2 Kinerja)
1. Pada jendela Developer Tools (`F12`), cari tab bernama **Lighthouse** di deretan menu atas.
2. Centang kategori: **Performance** dan **Accessibility**.
3. Pilih perangkat: **Mobile** atau **Desktop**.
4. Klik tombol biru bertuliskan **Analyze page load** (Tunggu proses analisis berjalan sekitar 20–30 detik).
5. **Cek Hasil:** Chrome akan memunculkan lingkaran skor dari 0 sampai 100. Catat angka skor yang didapat ke dalam tabel laporan kalian!
6. **Ambil Bukti Screenshot:** Ambil foto lingkaran skor hijau/oranye yang dihasilkan Lighthouse (untuk **Gambar 4.12**).

#### 8. Cara Menguji Kebocoran Kunci Rahasia / .env Leak (Uji No. 3 Kinerja)
1. Buka tab baru di browser.
2. Ketikkan alamat website live kalian, lalu tambahkan tulisan `/.env` di bagian paling ujung URL:  
   *Contoh:* `https://namaprojek.vercel.app/.env`
3. Tekan **Enter**.
4. **Cek Hasil:** Halaman harus menampilkan pesan error **`403 Forbidden`** atau **`404 Not Found`**.
5. **Ambil Bukti Screenshot:** Ambil foto halaman browser yang menampilkan penolakan 403 / 404 tersebut (untuk **Gambar 4.13**).

#### 9. Cara Menguji Pencegahan Tombol Dobel / Double Submit (Uji No. 4 Kinerja)
1. Buka halaman checkout atau form tambah data transaksi.
2. Isi formulir dengan data yang valid.
3. Tekan tombol "Bayar Sekarang" atau "Simpan" sebanyak 3 kali secara sangat cepat berturut-turut (*klik-klik-klik* seperti orang panik).
4. **Cek Hasil:** Setelah klik pertama, tombol tersebut harus seketika berubah warna (menjadi redup / abu-abu), kursor mouse tidak bisa mengkliknya lagi (*disabled*), dan muncul teks "Memproses..." atau animasi loading.
5. **Ambil Bukti Screenshot:** Ambil foto tombol saat sedang dalam keadaan dinonaktifkan/loading (untuk **Gambar 4.14**).

---

## 9. 📦 ATURAN PENGUMPULAN & DISTRIBUSI BERKAS

### 9.1 Siklus & Batas Waktu Pengumpulan

> [!IMPORTANT]
> **Pemisahan Pengumpulan Pra-Presentasi vs Pasca-Presentasi:**  
> Untuk menjaga agar mahasiswa fokus 100% pada kesiapan aplikasi live sebelum maju presentasi, **berkas pengujian, kode, dan slide dikumpulkan SEBELUM presentasi**, sedangkan **Laporan Akhir (PDF) disusun dan dikumpulkan SETELAH presentasi** agar dapat menyerap catatan revisi Dosen.

| Tahap | Waktu / Deadline | Berkas yang Wajib Dikumpulkan |
|:---|:---:|:---|
| **1. Pra-Pengkodingan** | Akhir Fase A | Pendaftaran kelompok, studi kasus, proses bisnis, ERD & Wireframe disetujui Dosen |
| **2. Kesiapan Sidang Presentasi** | **Wajib H-1 Sebelum Jadwal Presentasi** | • **Google Spreadsheet Kelas (Tab `Tugas_Kelompok`):** URL Repo GitHub (Public), URL Live Website aktif, dan Akun Demo Testing (Admin & User) agar Dosen dan mahasiswa lain dapat langsung mencoba web kalian.<br>• **Google Drive Kelas:** Slide Presentasi (.pdf/.pptx) & Lembar UAT Silang yang sudah diuji oleh kelompok mitra. |
| **3. Sesi Presentasi & Tanya Jawab** | **21 – 31 Desember 2026** | Demonstrasi langsung website live & verifikasi kode per individu di hadapan Dosen dan Asisten Praktikum |
| **4. Pengumpulan Laporan Akhir** | **Maksimal 7 Hari Pasca-Presentasi** | File PDF Laporan Akhir Lengkap (BAB I–V) yang sudah disempurnakan berdasarkan feedback sidang di Google Classroom |

---

### 9.2 Folder Bersama Google Drive Kelas (Sebelum Presentasi)

> [!TIP]
> Agar seluruh mahasiswa dalam satu kelas bisa saling melihat, belajar dari karya teman, dan mencoba website kelompok lain saat sesi UAT Silang, setiap kelompok **WAJIB membuat sub-folder** di dalam **Folder Google Drive Kelas** yang disediakan oleh Dosen paling lambat H-1 sebelum jadwal presentasi.

#### Format Penamaan Folder di Google Drive:
```
Kelompok_[NoUrut]_[NamaKelompok]_[NamaStudiKasus]
```
*Contoh:* `Kelompok_01_TokoBerkah_TokoOnlineMini`

#### Berkas Wajib di Dalam Sub-Folder Google Drive:
```
📁 Kelompok_01_TokoBerkah_TokoOnlineMini/
├── 📊 Slide_Presentasi_Kelompok_01.pdf (atau .pptx)
├── 🧪 Lembar_UAT_Silang_Kelompok_01.pdf (Hasil uji dari kelompok mitra)
├── 📝 LINK_WEBSITE_DAN_REPO.txt
└── 📄 Laporan_Akhir_Kelompok_01.pdf (Diunggah pasca-presentasi)
```

> **Contoh isi file `LINK_WEBSITE_DAN_REPO.txt`:**
> ```text
> ========================================================
> PROYEK PEMROGRAMAN WEB 2 - KELOMPOK 01
> ========================================================
> Nama Tim          : Tim Toko Berkah
> Studi Kasus       : Toko Online Pakaian Muslim
>
> 🌐 URL Website Live: https://tokoberkah.vercel.app
> 🐙 Link GitHub Repo : https://github.com/ahmaddani/pweb2-tokoberkah
>
> 🔑 AKUN DEMO PENGUJIAN:
> 1. Akun Admin : admin@demo.com | password123
> 2. Akun User  : user@demo.com  | password123
> ========================================================
> ```

---

### 9.3 Pengumpulan Resmi Pasca-Presentasi di Google Classroom

Setiap perwakilan kelompok mengumpulkan submission tugas di Google Classroom paling lambat 7 hari setelah presentasi:
1. **Link Repository GitHub** (Public, branch `main`).
2. **Link URL Live Web** (Produksi online aktif).
3. **File Laporan Akhir (PDF)** dengan format nama:  
   `Laporan_TK01_Kelompok[Nomor]_[NamaAplikasi].pdf`

---

### 9.4 Checklist Lengkap Kesiapan Sidang Presentasi

```
[ ] Repository berstatus PUBLIC (tidak 404 saat dibuka orang lain)
[ ] README.md lengkap di root folder (ada URL live, tim, tech stack, cara install, screenshot)
[ ] README.md memuat tabel Akun Demo Testing (Username/Email & Password semua role aktif)
[ ] File .env TIDAK ADA di repository GitHub (hanya .env.example)
[ ] File postman_collection.json ADA di root repository GitHub
[ ] File CONTRIBUTIONS.md ADA di repository GitHub mencatat riwayat peran
[ ] URL Live Web dapat diakses normal dari perangkat HP tanpa VPN
[ ] Database Cloud online aktif dan dapat menyimpan mutasi data baru
[ ] Lembar UAT Silang sudah diisi oleh perwakilan kelompok mitra penguji
[ ] Sub-folder di Google Drive Kelas sudah dibuat dan memuat Slide & LINK_WEBSITE_DAN_REPO.txt
[ ] Seluruh anggota tim memiliki riwayat commit nyata di GitHub
```

---

## 10. 🎤 PANDUAN PRESENTASI

**Jadwal:** 21 – 31 Desember 2026 (urutan per kelompok ditentukan oleh Dosen dan Asisten Praktikum)  
**Durasi:** 15–20 menit presentasi + 10 menit tanya jawab

> [!IMPORTANT]
> Kelompok yang **belum mengunggah link website live dan slide di Google Drive Kelas** sebelum jadwal tampil **tidak diizinkan presentasi** dan dianggap gugur.

**Urutan Presentasi yang Disarankan:**

```
1. [PM/Lead, 2 menit]       → Perkenalan tim, latar belakang studi kasus, stack teknologi
2. [DB Engineer, 3 menit]   → Presentasi ERD 3NF, skema Cloud Database, relasi tabel
3. [Backend Dev, 3 menit]   → Penjelasan arsitektur Controller, mitigasi N+1, demo Postman API
4. [API & Security, 3 menit]→ Demo integrasi API eksternal, mekanisme auth token & transaksi
5. [Frontend Dev, 3 menit]  → Demo website live di browser/HP, integrasi Fetch dinamis
6. [PM/Lead, 2 menit]       → Kesimpulan, tantangan tim, pembelajaran
7. [Semua, 10 menit]        → Sesi tanya jawab & verifikasi kode dari Dosen dan Asisten
```

---

## 10a. ⚖️ SISTEM PENILAIAN

### Konsep Utama: Nilai Kelompok = Batas Atas Nilai Individu

> [!IMPORTANT]
> **Nilai kelompok** dinilai dari kualitas produk/aplikasi secara keseluruhan. Nilai ini menjadi **batas maksimum** yang bisa diraih setiap anggota.
>
> **Nilai individu** ditentukan dari seberapa besar kontribusi nyata dan pemahaman yang didemonstrasikan saat presentasi. Nilainya **tidak mungkin melebihi nilai kelompok**, tetapi **bisa lebih kecil** jika kontribusi atau pemahaman individu tersebut minim.

---

## 11. ✅ CHECKLIST EVALUASI MANDIRI & PANDUAN AKSESIBILITAS PENGUJI

### 11.1 🔍 Panduan Aksesibilitas Penguji (Wajib Disiapkan oleh Kelompok)

Agar Dosen, Asisten Praktikum, serta rekan mahasiswa penguji UAT silang dapat menguji dan mengevaluasi karya kalian dengan lancar tanpa hambatan teknis, setiap kelompok **WAJIB menyediakan 4 aksesibilitas berikut di repository dan website live**:

1. **Tabel Akun Demo Testing di `README.md`:**  
   Wajib mencantumkan tabel akun demo aktif di bagian paling atas `README.md` mencakup seluruh role sistem:
   ```markdown
   ## 🔑 Akun Demo Pengujian (Testing Credentials)
   | Role / Hak Akses | Email / Username | Password | Keterangan Akses |
   |:---|:---|:---|:---|
   | **Super Admin** | `admin@demo.com` | `password123` | Akses penuh dashboard CRUD |
   | **Pengguna Biasa** | `user@demo.com` | `password123` | Akses transaksi, keranjang & riwayat |
   ```
2. **Berkas Postman Collection di Root Repository:**  
   File `postman_collection.json` wajib diletakkan di direktori utama (*root*) repositori agar penguji dapat meng-import koleksi endpoint API kalian ke Postman dalam 1 klik.
3. **Pendaftaran di Google Spreadsheet Kelas (Wajib H-1 Sebelum Presentasi):**  
   Perwakilan kelompok wajib mengisi tab **`Tugas_Kelompok`** pada Google Spreadsheet kelas berisi: URL Repository GitHub (Public), URL Website Live, dan link sub-folder Google Drive Kelas.
4. **Bebas Login Wall di Halaman Utama (Public Landing):**  
   Halaman beranda (`/`) harus dapat diakses publik tanpa memaksa penguji langsung login, sehingga katalog publik dan responsivitas web dapat diuji seketika.

---

### 11.2 Tabel Evaluasi Mandiri: Komponen Inti Wajib (Total = 100 Poin)

> Tabel ini menilai **Komponen Inti / Wajib** yang mutlak harus dipenuhi oleh setiap kelompok sebagai standar kelulusan.  
> **Ingat:** Nilai kelompok menjadi batas atas (*ceiling*) nilai individu masing-masing anggota.

| No | Komponen Evaluasi Inti (Wajib) | Kondisi Ideal Kelulusan | Poin | Ceklis |
|:--:|:---|:---|:---:|:---:|
| **A. REPOSITORY & KOLABORASI** | | | **15** | |
| 1 | Repository GitHub Public | URL dapat diakses publik tanpa login/undangan | 3 | [ ] |
| 2 | Branch Strategy Diterapkan | Ada branch `dev` + minimal 2 `feature/` branch | 3 | [ ] |
| 3 | Pull Request Aktif & Review | Minimal 5 PR yang di-merge dengan komentar review | 3 | [ ] |
| 4 | Commit Merata Tiap Individu | Semua anggota punya minimal 5 commit bermakna sesuai perannya | 3 | [ ] |
| 5 | README & CONTRIBUTIONS Lengkap | README memuat tabel akun demo, CONTRIBUTIONS mencatat peran akurat | 3 | [ ] |
| **B. DATABASE & BACKEND** | | | **25** | |
| 6 | ERD Ternormalisasi (3NF) | ERD ada di laporan, minimal 4 entitas, relasi foreign key jelas | 5 | [ ] |
| 7 | Migration & Seeder di Cloud DB | `migrate:fresh --seed` sukses berjalan di Cloud DB (Supabase/Aiven) | 5 | [ ] |
| 8 | Model & Relasi ORM | Minimal 4 Model berelasi benar tanpa N+1 Problem | 5 | [ ] |
| 9 | Validasi Server-Side Ketat | Semua endpoint divalidasi di backend, respon HTTP 422 jika gagal | 5 | [ ] |
| 10 | Response JSON Terstandarisasi | Format `status/message/data` konsisten di seluruh controller | 5 | [ ] |
| **C. RESTFUL API & KEAMANAN** | | | **25** | |
| 11 | Autentikasi Token Aktif | Login menghasilkan token (Sanctum/JWT), endpoint sensitif terproteksi | 7 | [ ] |
| 12 | Postman Collection v2.1 | Berkas `.json` ada di root repo, mendokumentasikan semua rute API | 5 | [ ] |
| 13 | Integrasi Minimal 1 API Eksternal | Minimal 1 layanan pihak ketiga (Midtrans/Maps/Email/dll) aktif di web live | 8 | [ ] |
| 14 | Secret Protection (.env Aman) | File `.env` tidak ada di repo, akses `[URL]/.env` berstatus 403/404 | 5 | [ ] |
| **D. FRONTEND & UI/UX MODERN** | | | **20** | |
| 15 | Minimal 5 Halaman UI Modern | Menggunakan Tailwind CSS / DaisyUI / Flowbite (**Dilarang Bootstrap**) | 5 | [ ] |
| 16 | Responsif Mobile-Friendly | Tampilan rapi di smartphone (375px) tanpa scrollbar horizontal | 5 | [ ] |
| 17 | Integrasi Fetch API Dinamis | Data tersaji real-time dari API Cloud DB tanpa hardcode | 5 | [ ] |
| 18 | Pengalaman Pengguna (UX) | Ada feedback visual: loading spinner, notifikasi toast, error ramah | 5 | [ ] |
| **E. DEPLOYMENT, UAT & DOKUMENTASI** | | | **15** | |
| 19 | Website Live Berjalan Normal | URL live HTTPS aktif dan dapat didemokan lancar saat presentasi | 7 | [ ] |
| 20 | Lembar UAT Silang Lengkap | Telah diuji oleh kelompok mitra penguji dan dilampirkan di Laporan | 5 | [ ] |
| 21 | Laporan Akhir Pasca-Presentasi | File PDF lengkap (BAB I–V) dikumpulkan maksimal 7 hari pasca-sidang | 3 | [ ] |
| | | **TOTAL KOMPONEN INTI WAJIB** | **100** | |

---

### 11.3 🌟 Tabel Komponen Nilai Tambah / Poin Plus (Bonus Score Hingga +15 Poin)

> [!NOTE]
> Fitur-fitur di bawah ini **TIDAK WAJIB ADA**. Namun, jika kelompokmu berhasil mengimplementasikannya dengan baik, tim penguji (Dosen dan Asisten Praktikum) akan memberikan **Poin Bonus Tambahan** yang mendongkrak nilai kelompok dan nilai individu:

| No | Fitur Nilai Tambah (Opsional) | Kriteria Implementasi Standar Industri | Poin Bonus | Ceklis |
|:--:|:---|:---|:---:|:---:|
| **+1** | **Debounced Live Search & Filter** | Mengimplementasikan teknik `debounce(func, 400)` pada input pencarian/filter di frontend untuk mencegah spam kueri ke Cloud DB. | **+3 Poin** | [ ] |
| **+2** | **Database Transaction & Rollback** | Membungkus mutasi data multi-tabel dalam blok `DB::beginTransaction()` dan `DB::rollBack()` di controller transaksi. | **+3 Poin** | [ ] |
| **+3** | **Cursor Pagination / Infinite Scroll** | Menggunakan `cursorPaginate()` untuk penarikan data bertahap anti-OOM pada data berukuran besar. | **+3 Poin** | [ ] |
| **+4** | **Multi-Integrasi API Eksternal** | Mengintegrasikan **lebih dari 1 API eksternal** yang berbeda (misal: Payment Gateway Midtrans + WhatsApp Gateway / Maps). | **+3 Poin** | [ ] |
| **+5** | **Dark Mode Switcher & Micro-Interactions** | Menyediakan tombol pengubah tema (Light/Dark Mode) yang tersimpan di localStorage serta animasi micro-interaction halus via Tailwind. | **+3 Poin** | [ ] |
| | | **TOTAL MAKSIMUM POIN BONUS** | **+15 Poin** | |

---

---

## 12. 📄 SISTEMATIKA & FORMAT BAKU LAPORAN AKHIR PROYEK

> [!TIP]
> **Standar Rujukan Laporan:**  
> Agar tidak bingung mengenai gaya bahasa, kedalaman teknis, dan cara penyusunan tabel pengujian, mahasiswa **wajib menjadikan Dokumen Contoh Full Laporan Website Portofolio (`PANDUAN_DAN_CONTOH_LAPORAN_PORTOFOLIO.md`) sebagai tolok ukur (*benchmark*) utama**. Struktur laporan proyek kelompok mengadopsi sistematika yang sama persis.

Laporan disusun dalam format **PDF resmi (maksimal 50 halaman)** dengan susunan bab terstandarisasi:

```
SISTEMATIKA LAPORAN PROYEK AKHIR WEB FULLSTACK
├── HALAMAN JUDUL (COVER) & IDENTITAS LENGKAP (Studi Kasus, Kelas, Nama & NPM Anggota Tim)
├── LEMBAR PENGESAHAN KELOMPOK / PERNYATAAN KEASLIAN KARYA
├── KATA PENGANTAR & DAFTAR ISI
│
├── BAB I: PENDAHULUAN
│   ├── 1.1 Latar Belakang Studi Kasus & Urgensi Solusi Web
│   ├── 1.2 Rumusan Masalah
│   ├── 1.3 Tujuan Pengembangan Aplikasi
│   └── 1.4 Profil Tim & Matriks Tanggung Jawab Anggota
│
├── BAB II: ANALISIS & PERANCANGAN SISTEM (M-Pra1 & M-Pra2)
│   ├── 2.1 Analisis Proses Bisnis (Flowchart / Activity Diagram Alur Sistem)
│   ├── 2.2 Analisis Kebutuhan Sistem
│   │   ├── 2.2.1 Kebutuhan Fungsional (Minimal 8 Fitur Utama)
│   │   └── 2.2.2 Kebutuhan Non-Fungsional (Keamanan, Performa, Responsivitas)
│   ├── 2.3 Perancangan Basis Data (ERD Ternormalisasi 3NF & Kamus Data)
│   ├── 2.4 Arsitektur Sistem & Spesifikasi RESTful API
│   └── 2.5 Perancangan Antarmuka Pengguna (Wireframe UI 5 Halaman)
│
├── BAB III: IMPLEMENTASI SISTEM & KODE PROGRAM (Sprint 1–3)
│   ├── 3.1 Struktur Direktori Proyek & Stack Teknologi Terpilih
│   ├── 3.2 Konfigurasi Lingkungan (.env) & Koneksi Cloud Database
│   ├── 3.3 Implementasi Migration, Seeder, & Model ORM
│   ├── 3.4 Implementasi RESTful API Controller, Validasi, & Transaksi Database
│   ├── 3.5 Implementasi Antarmuka Frontend (Tailwind CSS/Modern UI) & Fetch API
│   └── 3.6 Implementasi Integrasi Layanan Pihak Ketiga (API Eksternal)
│
├── BAB IV: HASIL PENGUJIAN & EVALUASI SISTEM (Sprint 4)
│   ├── 4.1 Lingkungan Pengujian (URL Live, Kredensial Akun Demo Testing)
│   ├── 4.2 Hasil Pengujian Fungsional Internal (Tabel Black Box Testing + Screenshot)
│   ├── 4.3 Hasil Pengujian Penerimaan Pengguna (Tabel UAT Silang dari Kelompok Mitra)
│   ├── 4.4 Pengujian Kinerja & Responsivitas (Audit Google Lighthouse & Mobile 375px)
│   ├── 4.5 Pengujian Keamanan Sistem (Validasi Form 422, Rate Limiting, Proteksi .env)
│   └── 4.6 Catatan Evaluasi & Hasil Diskusi Sesi Sidang Presentasi
│
├── BAB V: PENUTUP
│   ├── 5.1 Kesimpulan Capaian Proyek
│   ├── 5.2 Kendala Teknis & Solusi Penanganan
│   └── 5.3 Saran Pengembangan Sistem Lanjutan
│
└── LAMPIRAN WAJIB
    ├── Lampiran 1: Tautan Repositori GitHub Publik & URL Live Deployment
    ├── Lampiran 2: Dokumentasi Postman Collection v2.1 (.json export)
    ├── Lampiran 3: Matriks Kontribusi Anggota (Salinan Berkas CONTRIBUTIONS.md)
    └── Lampiran 4: Log Commit GitHub Tiap Anggota Tim
```

---

## 🔬 13. KAMUS "BAHASA SEDERHANA" & BEDAH TEKNIS PROYEK

> [!TIP]
> Banyak istilah pemrograman terdengar rumit padahal konsep aslinya sangat dekat dengan kehidupan sehari-hari. Bagian ini menjelaskan istilah-istilah kunci dengan **analogi sederhana sehari-hari (makna umum)** dan **bagaimana cara pakainya di aplikasi kalian (makna spesifik per proyek)**.

---

### 1. 🗑️ Soft Delete (Hapus Semu)

* **Makna Umum (Analogi Sehari-hari):**
  Bayangkan kalian membuang berkas kertas ke **Tong Sampah di bawah meja (*Recycle Bin*)**, bukan dibakar sampai jadi abu (*Shift + Delete* permanen). Berkasnya tidak lagi terlihat di atas meja, tapi sewaktu-waktu masih bisa diambil lagi kalau ternyata ada yang mencari.
* **Makna Spesifik di Proyek Kalian:**
  * **Di Kasus Toko Online / Keuangan:** Jangan pernah menghapus data barang/transaksi secara permanen (`DELETE FROM products`). Kalau barang itu dihapus dari database, nanti riwayat nota pesanan pelanggan yang pernah beli barang itu tahun lalu akan rusak atau error (*Record Not Found*).
  * **Solusi Teknis:** Kita hanya menambahkan kolom tanggal `deleted_at`. Selama kolom `deleted_at` berisi tanggal, aplikasi menganggap barang itu "sudah tidak dijual lagi" dan tidak ditampilkan di katalog, tapi data aslinya tetap aman tersimpan di database.
  * **Di Laravel:** Cukup tambahkan `use SoftDeletes;` di dalam Model.

---

### 2. 🛑 HTTP 422 Unprocessable Entity (Formulir Ditolak Petugas)

* **Makna Umum (Analogi Sehari-hari):**
  Bayangkan kalian menyerahkan formulir pendaftaran ke petugas loket bank. Suratnya jelas dan terbaca rapi (bukan kertas robek), tapi petugas menolak dan mengembalikannya ke kalian sambil berkata: *"Mas, kolom nomor HP wajib diisi angka minimal 10 digit, dan tanggal lahirnya tidak boleh di masa depan ya."*
* **Makna Spesifik di Proyek Kalian:**
  * Komputer backend paham format data yang dikirim oleh frontend (JSON terbaca), tetapi isi datanya **melanggar aturan bisnis / validasi**.
  * **Contoh di Kasus Toko Online / Task Manager:** Pengguna menekan tombol "Bayar", tapi field `jumlah_beli` diisi angka `0` atau minus, atau kolom `email` diisi tulisan tanpa tanda `@`.
  * **Tanggung Jawab Frontend:** Saat backend menjawab dengan kode `422`, jangan biarkan layar diam saja! Tampilkan pesan merah di bawah kotak input: *"Jumlah beli minimal 1 buah"*.

---

### 3. 🎟️ Bearer Token (Gelang Tiket Konser / Kartu Akses Hotel)

* **Makna Umum (Analogi Sehari-hari):**
  Saat kalian menonton konser musik, kalian antre di loket tiket utama, menunjukkan KTP, lalu diberi **gelang kertas berhologram di pergelangan tangan**. Setelah itu, setiap kali kalian mau bolak-balik masuk area panggung, ke toilet VIP, atau beli minuman di dalam, kalian **tidak perlu lagi antre dan menunjukkan KTP**, cukup angkat tangan dan tunjukkan gelang tersebut kepada satpam penjaga pintu.
* **Makna Spesifik di Proyek Kalian:**
  * **Proses Login:** Pengguna memasukkan email & password ke `POST /api/login`. Jika cocok, backend memberikan "gelang digital" berupa deretan karakter acak panjang (misal: `1|abcde12345...`).
  * **Penyimpanan:** Gelang ini disimpan oleh Frontend di memori browser bernama `localStorage.setItem('token', data.token)`.
  * **Pemakaian:** Setiap kali Frontend meminta data rahasia (misal: lihat keranjang belanja atau riwayat transaksi), Frontend menyelipkan gelang ini di bagian amplop surat (Header HTTP) dengan format:  
    `Authorization: Bearer 1|abcde12345...`
  * Satpam backend (Middleware `auth:sanctum`) tinggal mencocokkan gelang tersebut. Jika cocok, pintu data dibukakan!

---

### 4. 🛒 Eager Loading vs N+1 Query Problem (Belanja Sekali Jalan vs Bolak-Balik Warung)

* **Makna Umum (Analogi Sehari-hari):**
  Ibu menyuruhmu membeli 10 macam bumbu dapur di warung:
  * **Cara Bodoh (N+1 Query):** Kamu jalan ke warung beli cabai, lalu pulang ke rumah. Jalan lagi ke warung beli garam, pulang lagi. Begitu terus sampai kamu bolak-balik 10 kali! Capek dan buang-buang bensin.
  * **Cara Cerdas (Eager Loading):** Kamu catat semua 10 bumbu di selembar kertas, bawa keranjang belanja, pergi ke warung sekali saja, angkut semuanya, lalu pulang. Sekali jalan beres!
* **Makna Spesifik di Proyek Kalian:**
  * Misal kalian ingin menampilkan 20 riwayat pesanan beserta nama pembelinya:
    ```php
    // ❌ CARA N+1 (Sangat Lambat di Server Hosting):
    $orders = Order::all(); // 1 kali query ambil daftar order
    foreach ($orders as $order) {
        echo $order->user->name; // 20 kali query tambahan mencari user satu per satu!
    }

    // ✅ CARA EAGER LOADING (Cepat & Standar Industri):
    $orders = Order::with('user')->get(); // Hanya butuh 2 kali query database langsung selesai!
    ```

---

### 5. 🏗️ Database Migration & Seeder (Denah Arsitek & Pajangan Manekin Toko)

* **Migration (Makna Umum):** Gambar denah arsitek. Daripada membuat tabel manual dengan klik-klik di phpMyAdmin (yang rawan lupa kalau pindah laptop), kita menuliskan rancangan ruangan (tabel & kolom) dalam bentuk kode skrip. Siapapun anggota tim yang menjalankan `php artisan migrate`, denah database di laptopnya akan persis sama dalam hitungan detik.
* **Seeder (Makna Umum):** Pakaian pajangan di manekin toko baju baru. Saat toko baru buka, baju di manekin itu bukan baju asli pesanan orang, melainkan contoh barang pajangan agar toko tidak tampak kosong melompati. Seeder bertugas mengisi database kosong dengan akun testing (`admin@demo.com`, `user@demo.com`) dan data produk contoh siap pakai.

---

### 6. 🚧 CORS - Cross-Origin Resource Sharing (Satpam Kompleks Perumahan)

* **Makna Umum (Analogi Sehari-hari):**
  Satpam penjaga gerbang kompleks perumahan A yang memeriksa orang luar yang datang dari kompleks B. Kalau tamu tersebut tidak ada di daftar undangan warga, satpam akan melarang tamu tersebut masuk.
* **Makna Spesifik di Proyek Kalian:**
  Frontend kalian di-hosting di `https://tokoku.vercel.app` (Kompleks A), sedangkan Backend kalian di-hosting di `https://api-tokoku.railway.app` (Kompleks B). Karena beda alamat domain, browser akan otomatis memblokir request kecuali backend kalian secara resmi mengizinkan alamat Vercel tersebut di file konfigurasi `cors.php`.

---

### 7. 🔐 Environment Variables / File .env (Buku Diary Password Rahasia)

* **Makna Umum (Analogi Sehari-hari):**
  Buku kecil tempat kalian mencatat nomor PIN ATM dan password brankas. Buku ini kalian simpan di saku celana pribadi dan **HARAM** difotokopi lalu ditempel di papan mading kampus yang bisa dilihat semua orang!
* **Makna Spesifik di Proyek Kalian:**
  File `.env` berisi username database cloud dan password asli. GitHub adalah "papan mading publik". Oleh karena itu, file `.gitignore` wajib memuat baris `.env` agar password kalian tidak ikut terunggah ke internet. Yang boleh diunggah hanyalah contohnya saja, yaitu `.env.example`.

---

### 8. 🔄 Database Transaction & Rollback (Paket Belanja Kasir Swalayan)

* **Makna Umum (Analogi Sehari-hari):**
  Kalian berbelanja di kasir swalayan. Kasir sudah memindai barang belanjaan dan mengurangi stok gudang. Saat kalian menggesek kartu debit untuk membayar, ternyata kartu kalian *declined* (saldo habis). Apa yang dilakukan kasir? Kasir **TIDAK AKAN** membiarkan kalian membawa barang keluar, melainkan membatalkan seluruh transaksi (*rollback*) dan mengembalikan barang ke rak toko seolah-olah transaksi itu tidak pernah terjadi.
* **Makna Spesifik di Proyek Kalian:**
  * Dalam fitur transaksi (seperti pesan barang, bayar tagihan, atau booking kamar), ada lebih dari satu tabel yang dimutasi: Tabel `orders`, tabel `order_details`, dan pengurangan stok di tabel `products`.
  * Jika langkah 1 dan 2 sukses, tetapi langkah 3 error (misal koneksi putus), tanpa transaksi database kalian akan korup!
  * **Solusi Wajib Industri:** Bungkus seluruh mutasi multi-tabel dalam transaksi:
    ```php
    use Illuminate\Support\Facades\DB;

    DB::beginTransaction();
    try {
        $order = Order::create([...]);
        $order->details()->createMany([...]);
        $product->decrement('stock', $qty);

        DB::commit(); // Semua sukses -> simpan permanen
    } catch (\Throwable $e) {
        DB::rollBack(); // Ada satu saja yang gagal -> batalkan semua!
        return response()->json(['message' => 'Transaksi gagal: ' . $e->getMessage()], 500);
    }
    ```

---

### 9. 💥 Pencegahan OOM (Out of Memory) & Penarikan Data Bertahap

* **Makna Umum (Analogi Sehari-hari):**
  Menyuruh anak SD menggendong karung beras 100 kg sekaligus di punggungnya. Tubuhnya pasti langsung roboh (*crash/Out of Memory*). Cara yang benar adalah memindahkan beras itu dengan ember kecil 5 kg secara bertahap bolak-balik sampai selesai.
* **Makna Spesifik di Proyek Kalian:**
  * Di cloud hosting gratisan, server hanya diberi RAM kecil (sekitar 512 MB). Kueri `Model::all()` pada tabel dengan puluhan ribu rekor akan langsung memicu error fatal `Allowed memory size exhausted (OOM)`.
  * **Solusi di Tampilan Pengguna:** Selalu gunakan **Paginasi** (`Model::paginate(10)`).
  * **Solusi untuk Infinite Scroll:** Gunakan **Cursor Pagination** (`Model::cursorPaginate(15)`). Kueri ini melompat instan via index `id < last_seen_id` dalam 1 milidetik tanpa membebani memori server.

---

### 10. ⏱️ Debounced Searching & AbortController (Pencarian Halus Anti-Spam)

* **Makna Umum (Analogi Sehari-hari):**
  * **Tanpa Debounce:** Temanmu meneleponmu setiap kali dia mengetik 1 huruf di keyboard. *"Halo aku ketik L"*, *"Halo aku ketik A"*, *"Halo aku ketik P"*. Kamu pasti pusing dan mematikan telepon!
  * **Dengan Debounce:** Temanmu baru meneleponmu sekali saja saat dia sudah selesai mengetik seluruh kata *"LAPTOP"* dan berhenti diam selama setengah detik.
* **Makna Spesifik di Proyek Kalian:**
  * Di frontend, cegah pemborosan kueri API dengan membungkus input pencarian menggunakan fungsi `debounce(func, 400)`.
  * Gunakan juga `AbortController` pada Fetch API untuk membatalkan request lama yang terlambat datang agar tidak terjadi *race condition* (data lama menimpa data pencarian baru).

---

## 🛠️ 13a. STANDAR PENJELASAN KETIKA MENEMUKAN ERROR PENGUJIAN

> [!NOTE]
> Ketika Dosen dan Asisten Praktikum melakukan peninjauan terhadap aplikasi kalian dan menemukan adanya kegagalan fungsi atau error, tim penguji **tidak hanya akan memberikan angka pengurangan nilai**, melainkan menyertakan **Laporan Ulasan 3-Langkah** yang edukatif dan solutif berikut:

```markdown
### ⚠️ Laporan Temuan Kendala / Error Pengujian
* **Kode & Judul Error :** `[ERR-500] Database Column Mismatch: Kolom 'shipping_address' Tidak Ditemukan`
* **Tingkat Dampak    :** Kritis (Proses Pembelian Terhenti / Transaksi Gagal)
* **Bagian Terkait     :** Modul Checkout (Backend Controller & Database)

1. **Apa yang Kami Lakukan (Langkah Pengujian):**
   * Penguji membuka halaman `/checkout`, memilih 1 produk contoh, mengisi alamat pengiriman, lalu menekan tombol "Bayar Sekarang".
2. **Kenapa Error Itu Bisa Terjadi (Akar Masalah Sederhana):**
   * Browser memunculkan status `500 Internal Server Error`. Setelah diperiksa di backend, controller mencoba menyimpan data ke kolom `shipping_address`, padahal di migration database nama kolomnya adalah `alamat_pengiriman` (perbedaan nama kolom antara controller dan database).
3. **Bagaimana Penanganan Perbaikannya (Solusi Ramah):**
   * Buka file `app/Http/Controllers/OrderController.php` baris 45.
   * Ubah `'shipping_address' => $request->address` menjadi `'alamat_pengiriman' => $request->address`.
   * Simpan, commit ke branch feature, buat Pull Request, dan deploy ulang.
```

---

## 🔗 14. REKAPITULASI RUJUKAN MATERI: JEMBATAN DARI LATIHAN PORTOFOLIO KE PROYEK KELOMPOK

Agar kalian tidak perlu mencari-cari materi dari luar, seluruh modul latihan individu website portofolio telah dirancang sebagai **pustaka rujukan resmi (*knowledge base*)** untuk menyelesaikan tugas kelompok ini:

| Peran Anggota Tim | Fitur / Tugas yang Dikerjakan | Berkas Rujukan Portofolio Individu |
|:---|:---|:---|
| 👑 **Project Manager / Lead** | • Manajemen branch Git, `.gitignore`, & `.env`<br>• Arsitektur folder & deployment cloud | • [Lat-3 (Tailwind Setup & Git)](Lat-3_Framework-CSS_Tailwind.md)<br>• [Lat-4a (Setup Laravel & Environment)](Lat-4a_Setup-Laravel-Konfigurasi-Database.md)<br>• `Lat-8 (Deployment Online)` *(segera hadir)* |
| 🗄️ **Database Engineer** | • Desain ERD 3NF, Migration, Blueprint & Foreign Key<br>• Model Eloquent, Seeder Faker, & Relasi Pivot | • [Lat-4a (Koneksi Database & PDO)](Lat-4a_Setup-Laravel-Konfigurasi-Database.md)<br>• [Lat-4b (Migration, Eloquent Model, Pivot & Seeder)](Lat-4b_Database-Migration-Model-Seeder.md) |
| ⚙️ **Backend Developer** | • Pembuatan Controller, Routing REST API, & JSON Response<br>• Validasi FormRequest, HTTP Status 201/422, & Transaksi | • [Lat-5a (RESTful API GET Endpoints & Eager Loading)](Lat-5a_RESTful-API-GET-Endpoints.md)<br>• [Lat-5b (POST Endpoints, FormRequest, & Rate Limiting)](Lat-5b_RESTful-API-POST-Validation.md)<br>• `Lat-7 (Admin Panel CRUD & Auth)` *(segera hadir)* |
| 🔗 **API & Security Engineer** | • Autentikasi Bearer Token (Sanctum/JWT)<br>• Dokumentasi Postman Collection & Integrasi API Eksternal | • [Lat-5a (Format Respon JSON & Postman Testing)](Lat-5a_RESTful-API-GET-Endpoints.md)<br>• [Lat-5b (Sanitasi Input, Throttle & Keamanan)](Lat-5b_RESTful-API-POST-Validation.md) |
| 🎨 **Frontend Developer** | • Slicing antarmuka modern (Tailwind CSS, non-Bootstrap)<br>• Integrasi Fetch API dinamis, Debounce Search, & UX Toast | • [Lat-3 (Tailwind CSS Utility, Grid, & Mobile-First)](Lat-3_Framework-CSS_Tailwind.md)<br>• `Lat-6 (Fetch API Async/Await & DOM Manipulation)` *(segera hadir)* |

---

## 📚 15. REFERENSI BELAJAR TERPILIH

| Sumber | Topik Pembelajaran | Link / Tempat Belajar |
|:---|:---|:---|
| **WPU (Sandhika Galih)** | Tutorial Laravel, Tailwind CSS, dan Git pemula | YouTube: Web Programming UNPAS |
| **SantriKoding** | Tutorial RESTful API Laravel modern langkah-demi-langkah | https://santrikoding.com |
| **Petani Kode** | Pemahaman dasar Git, percabangan, dan Composer | https://petanikode.com |
| **Duniailkom** | Teori Normalisasi Database dan Relasi Relasional | https://duniailkom.com |
| **Laravel Official Docs** | Dokumentasi resmi Eloquent, Routing, dan Sanctum | https://laravel.com/docs |
| **Tailwind CSS Docs** | Panduan kelas utility tata letak dan responsif | https://tailwindcss.com/docs |
| **Midtrans Sandbox** | Panduan simulasi pembayaran e-commerce di Indonesia | https://docs.midtrans.com |

---

> *Panduan ini bersifat mengikat seluruh kelompok dalam mata kuliah Pemrograman Web 2.*  
> *Pertanyaan dan kendala teknis dapat dikonsultasikan langsung pada sesi praktikum kepada Dosen dan Asisten Praktikum, atau didiskusikan bersama Gem Asisten Praktikum Web 2.*

---
*Versi Dokumen: 2.0 (Edisi Standar Industri) | Diperbarui: November 2026 | Jadwal Presentasi: 21–31 Desember 2026*

---
---

# 📑 BAGIAN 2: PANDUAN STANDAR & CONTOH LENGKAP PRD (PRODUCT REQUIREMENTS DOCUMENT)
*(Sumber Asli: PANDUAN_DAN_CONTOH_PRD_PROYEK.md — Acuan Resmi Fase A: M-Pra1 & M-Pra2)*

---

# 📑 PANDUAN STANDAR & CONTOH LENGKAP PRODUCT REQUIREMENTS DOCUMENT (PRD)
## Mata Kuliah: Pemrograman Web 2 (Proyek Web Fullstack Berkelanjutan)
### Standar Rekayasa Perangkat Lunak Fase Pra-Pengkodingan (Milestone M-Pra1 & M-Pra2)

---

## 🧭 NAVIGASI DOKUMEN INI
Dokumen ini disusun menjadi dua bagian utama:
* **[BAGIAN I: PEDOMAN & STRUKTUR STANDAR FORMAT PRD](#bagian-i-pedoman--struktur-standar-format-prd)**  
  Panduan konseptual, anatomi bab, aturan penulisan *User Story*, matriks prioritas MoSCoW, serta kriteria keberterimaan (*Acceptance Criteria*) standar industri.
* **[BAGIAN II: CONTOH NYATA DOKUMEN PRD UTUH (BENCHMARK EMAS)](#bagian-ii-contoh-nyata-dokumen-prd-utuh-benchmark-emas)**  
  Contoh konkret dokumen PRD dari studi kasus nyata: **"ElectroHub — E-Commerce Gadget & Komponen Elektronik Mahasiswa"** yang siap dijadikan tolok ukur (*benchmark*) oleh setiap kelompok sebelum menulis kode program.

---

# BAGIAN I: PEDOMAN & STRUKTUR STANDAR FORMAT PRD

## 1. 🎯 Apa Itu PRD & Mengapa Wajib Disusun di Fase A?

**Product Requirements Document (PRD)** adalah dokumen spesifikasi teknis dan fungsional yang menjelaskan secara terperinci **apa yang akan dibangun, mengapa produk tersebut dibutuhkan, untuk siapa produk itu dibuat, dan bagaimana cara kerja setiap fiturnya**.

Dalam dunia rekayasa perangkat lunak modern, kegagalan proyek perangkat lunak 80% disebabkan oleh **ketidakjelasan kebutuhan (*vague requirements*)** dan **ekspansi fitur yang tidak terkontrol (*Scope Creep*)**.

> [!IMPORTANT]
> ### 🛑 HUKUM PRA-KODING KELAS PEMROGRAMAN WEB 2
> 1. **Dilarang Menulis Kode Sebelum PRD Disetujui:** Mahasiswa dilarang keras membuka IDE atau membuat kodingan aplikasi sebelum dokumen PRD (Milestone M-Pra1 & M-Pra2) selesai dan ditinjau oleh Dosen atau Asisten Praktikum.
> 2. **Dokumen Hidup (*Single Source of Truth*):** PRD menjadi kontrak kerja bersama antara Project Manager, Frontend Dev, Backend Dev, Database Engineer, dan API & Security Engineer selama 4 minggu *coding sprint*.
> 3. **Pemberantas "Sindrom Tebak-Tebakan":** Backend tidak perlu menebak format JSON apa yang diinginkan Frontend; Frontend tidak perlu menebak nama field apa yang disediakan Database. Semuanya sudah terkunci di dalam PRD.

---

## 2. 🏛️ Sistematika Baku Dokumen PRD (7 Pilar Utama)

Setiap dokumen PRD kelompok **wajib** mengikuti struktur 7 bab berikut:

```
ANATOMI DOKUMEN PRD PROYEK WEB FULLSTACK
├── 1. METADATA DOKUMEN & RIWAYAT REVISI
│   ├── Identitas Kelompok, Studi Kasus, Versi PRD, Tanggal Rilis
│   └── Matriks Peran & Tanggung Jawab Anggota (PM, FE, BE, DB, API/Sec)
│
├── 2. IKHTISAR PRODUK (EXECUTIVE SUMMARY & PROBLEM STATEMENT)
│   ├── 2.1 Latar Belakang & Masalah Riil yang Diselesaikan
│   ├── 2.2 Visi & Tujuan Pengembangan Produk
│   ├── 2.3 Profil Pengguna Sasaran (User Personas)
│   └── 2.4 Indikator Keberhasilan Produk (Success Metrics / KPIs)
│
├── 3. RUANG LINGKUP SISTEM (PROJECT SCOPE)
│   ├── 3.1 Fitur Dalam Lingkup (In-Scope — Wajib Selesai di 4 Minggu Sprint)
│   └── 3.2 Fitur Di Luar Lingkup (Out-of-Scope — Ditunda untuk Versi Masa Depan)
│
├── 4. KEBUTUHAN FUNGSIONAL (FUNCTIONAL REQUIREMENTS / FR)
│   ├── Standarisasi User Story: "As a [Role], I want to [Action], So that [Benefit]"
│   ├── Matriks Prioritas MoSCoW (Must-Have, Should-Have, Could-Have)
│   └── Rincian Minimal 8 Fitur Utama + Kriteria Keberterimaan (Acceptance Criteria)
│
├── 5. KEBUTUHAN NON-FUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS / NFR)
│   ├── 5.1 Keamanan Sistem (Validasi FormRequest 422, Anti-XSS, Rate Limiting, .env)
│   ├── 5.2 Performa & Skalabilitas (Eager Loading N+1, OOM Prevention, Debounce)
│   ├── 5.3 Keandalan & Integritas Transaksi (DB::transaction & Rollback, Soft Delete)
│   └── 5.4 Responsivitas & UX (Mobile-First 375px, Shimmer Loading Skeleton, Toast)
│
├── 6. SPESIFIKASI ARSITEKTUR TEKNIS (TECHNICAL SPECIFICATIONS)
│   ├── 6.1 Diagram Alir Proses Bisnis (Flowchart / Activity Diagram)
│   ├── 6.2 Perancangan Basis Data (ERD Ternormalisasi 3NF & Kamus Data)
│   ├── 6.3 Kontrak Spesifikasi RESTful API (Metode, Endpoint, Payload, Status Code)
│   └── 6.4 Perancangan Antarmuka (Wireframe UI 5 Halaman Kunci)
│
└── 7. STRATEGI PENGUJIAN & AKSESIBILITAS PENGUJI
    ├── 7.1 Rencana Black Box Testing Internal Tim
    ├── 7.2 Rencana Pengujian Penerimaan Pengguna (UAT Silang Antar-Kelompok)
    └── 7.3 Kesiapan Kredensial Akun Demo Testing & Koleksi Postman
```

---

## 3. ✍️ Standar Penulisan User Story & Kriteria Keberterimaan (Acceptance Criteria)

Di dalam Bab 4 PRD, setiap fitur tidak boleh hanya dituliskan sebagai kalimat pendek (misal: *"Fitur checkout"*). Setiap kebutuhan fungsional **wajib** ditulis dengan format:

### A. Format Baku User Story
$$\text{"Sebagai } [\textit{Tipe Pengguna}], \text{ saya ingin } [\textit{Aksi/Kemampuan}], \text{ sehingga } [\textit{Manfaat/Tujuan}].\text{"}$$

* **Contoh Buruk:** *"Pengguna bisa mencari produk."* (Terlalu abstrak, tidak jelas bagaimana caranya).
* **Contoh Standar PRD:** *"Sebagai **Pengunjung Website**, saya ingin **mengetikkan kata kunci di kotak pencarian dan melihat daftar produk terfilter secara instan (debounced 350ms)**, sehingga **saya dapat menemukan barang yang saya butuhkan tanpa menunggu reload halaman**."*

### B. Format Acceptance Criteria (Kriteria Keberterimaan) Menggunakan Formula Gherkin (Given-When-Then)
Setiap fitur wajib memiliki kondisi kelulusan yang objektif:
* **Given (Kondisi Awal):** Keadaan sistem sebelum aksi dilakukan.
* **When (Tindakan):** Aksi yang dilakukan pengguna.
* **Then (Hasil yang Diharapkan):** Respons sistem yang dapat diobservasi (status HTTP, perubahan UI, data tersimpan di DB).

---

# BAGIAN II: CONTOH NYATA DOKUMEN PRD UTUH (BENCHMARK EMAS)

Berikut adalah contoh lengkap dokumen PRD yang telah memenuhi seluruh standar baku kelas Pemrograman Web 2:

---

# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## APLIKASI WEB "ELECTROHUB" — PLATFORM E-COMMERCE GADGET & KOMPONEN ELEKTRONIK
### Mata Kuliah: Pemrograman Web 2 | Proyek Akhir Fullstack (TK-01)

---

## 1. METADATA DOKUMEN & MATRIKS TIM

| Parameter | Keterangan |
| :--- | :--- |
| **Nama Produk** | **ElectroHub** |
| **Kode Studi Kasus** | `SK-01` (Toko Online / E-Commerce Niche) |
| **Versi Dokumen** | `v1.0 (Final Approved for Sprint)` |
| **Status PRD** | 🟢 **Disetujui untuk Masuk Fase B (Coding Sprint)** |
| **Tanggal Disahkan** | 16 November 2026 |
| **Repository GitHub** | `https://github.com/kelompok1-web2/electrohub-fullstack` (Public) |
| **Target Deployment** | Railway (Backend API & Cloud DB) + Vercel (Frontend Modern) |

### Matriks Tanggung Jawab Anggota Tim (5 Peran):
1. **PM / Tech Lead:** Budi Pratama (NPM: 22312001) — Arsitektur Git Flow, integrasi PRD, README.md.
2. **Frontend Developer:** Siti Aisyah (NPM: 22312015) — UI Tailwind CSS / DaisyUI, Fetch API, DOM Rendering.
3. **Backend Developer:** Ahmad Fauzi (NPM: 22312028) — Controller, FormRequest 422, Eager Loading N+1.
4. **Database Engineer:** Rian Hidayat (NPM: 22312042) — ERD 3NF, Migration, Seeder Cloud DB Supabase.
5. **API & Security Engineer:** Dimas Saputra (NPM: 22312055) — Sanctum Auth, Rate Limiting, Midtrans API, Postman.

---

## 2. IKHTISAR PRODUK (EXECUTIVE SUMMARY & PROBLEM STATEMENT)

### 2.1 Latar Belakang Masalah
Mahasiswa teknik dan pehobi elektronika seringkali kesulitan membeli komponen mikrokontroler (Arduino, ESP32, sensor) dan suku cadang komputer secara eceran. Toko online umum sering membebankan ongkos kirim berlapis, deskripsi spesifikasi pinout tidak lengkap, serta ketiadaan informasi stok real-time yang akurat.

### 2.2 Visi & Tujuan Produk
ElectroHub hadir sebagai platform e-commerce berbasis web yang menyajikan katalog perangkat keras dengan pemfilteran berbasis spesifikasi teknis, pengecekan stok otomatis, transaksi berotentikasi token, serta simulasi pembayaran instan pihak ketiga (*Payment Gateway Sandbox*).

### 2.3 Profil Pengguna Sasaran (User Personas)
* **Persona 1: Pembeli (Mahasiswa / Maker):** Membutuhkan kemudahan mencari modul sensor, melihat datasheet ringkas, memasukkan barang ke keranjang, dan melakukan checkout transaksi secara cepat dari HP.
* **Persona 2: Administrator Toko (Owner / Inventory Staff):** Membutuhkan panel dashboard terproteksi untuk memantau stok, mengelola katalog produk (CRUD), melihat riwayat pesanan masuk, dan memperbarui status pengiriman.

### 2.4 Indikator Keberhasilan Produk (Success Metrics)
* Skor Google Lighthouse Performance $\ge 90$ pada jaringan 4G.
* Waktu respons REST API rata-rata $< 350\text{ ms}$.
* Zero Data Corruption: Pengurangan stok produk dan pencatatan transaksi terjamin 100% konsisten berkat implementasi `DB::transaction()`.

---

## 3. RUANG LINGKUP SISTEM (PROJECT SCOPE)

### 3.1 In-Scope (Wajib Selesai pada Sprint 1 s/d Sprint 4)
* Autentikasi Pengguna & Admin berbasis token (Laravel Sanctum).
* Manajemen Katalog Produk (CRUD oleh Admin) dengan kategori komponen dan tag teknologi.
* Penjelajahan Publik & Pencarian Cepat (*Debounced Search 350ms*).
* Manajemen Keranjang Belanja (*Shopping Cart*) berbasis `localStorage` dan sinkronisasi API.
* Modul Transaksi Checkout multi-tabel dengan proteksi *Database Transaction & Rollback*.
* Integrasi minimal 1 API Eksternal: Simulasi Pembayaran Virtual Account / QRIS (Midtrans Snap Sandbox).
* Panel Dashboard Admin untuk manajemen pesanan dan status inventaris stok.
* Pengujian UAT Silang bersama kelompok mitra.

### 3.2 Out-of-Scope (Ditunda Pasca-Semester / Pengembangan Lanjutan)
* Integrasi kurir ekspedisi otomatis real-time (RajaOngkir Pro).
* Fitur live chat pembeli-penjual menggunakan WebSockets (Pusher).
* Multi-vendor marketplace (banyak toko dalam satu platform).

---

## 4. KEBUTUHAN FUNGSIONAL (FUNCTIONAL REQUIREMENTS / FR)

Sistem ElectroHub memiliki **8 Fitur Fungsional Utama (FR-01 s/d FR-08)** yang dipetakan menggunakan matriks prioritas **MoSCoW (Must, Should, Could, Won't)**:

```
MATRIKS PRIORITAS FITUR (MoSCoW)
├── MUST HAVE (Mutlak Ada — Syarat Kelulusan Inti):
│   ├── FR-01: Autentikasi Pengguna & Admin (Sanctum Token)
│   ├── FR-02: Katalog Publik Dinamis & Loading Skeleton (Fetch API)
│   ├── FR-03: Pencarian Cepat Debounced (Live Client-Side Filter)
│   ├── FR-04: Manajemen Keranjang Belanja (Shopping Cart Engine)
│   ├── FR-05: Transaksi Checkout Multi-Tabel & Rollback Otomatis
│   ├── FR-06: Panel Dashboard Admin CRUD Produk & Kategori
│   └── FR-07: Integrasi API Eksternal Pembayaran (Midtrans Sandbox)
│
└── SHOULD HAVE (Poin Plus Nilai Tambah):
    └── FR-08: Manajemen Status Pesanan & Filter Inventaris Anti-OOM
```

---

### 📋 Rincian Detail 8 Kebutuhan Fungsional:

#### 1. FR-01: Autentikasi Pengguna & Penerbitan Token (Sanctum)
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Pengguna Terdaftar, saya ingin memasukkan email dan kata sandi di formulir login, sehingga saya mendapatkan Bearer Token untuk mengakses keranjang dan transaksi pribadi saya.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Pengguna belum terautentikasi dan berada di halaman `/login`.
  * **When:** Pengguna mengirimkan email dan password valid ke `POST /api/login`.
  * **Then:** Server merespons `200 OK` dengan token teks acak. Token otomatis tersimpan di `localStorage` browser dan navbar menampilkan nama pengguna.
  * **Unhappy Path:** Jika password salah, server merespons `401 Unauthorized` dan muncul pesan error merah ramah.

#### 2. FR-02: Katalog Produk Publik & Loading Skeleton UX
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Pengunjung Toko, saya ingin melihat daftar produk terbaru secara langsung di beranda tanpa dipaksa login, sehingga saya dapat mengeksplorasi barang yang dijual dengan nyaman.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Pengunjung membuka halaman beranda `/`.
  * **When:** Halaman sedang memuat data dari `GET /api/products`.
  * **Then:** Tampil animasi balok *Skeleton Shimmer* (`animate-pulse`). Setelah respons `200 OK` diterima, kartu produk ter-render rapi menampilkan foto, nama, kategori, harga Rupiah, stok, dan tombol "Tambah ke Keranjang".

#### 3. FR-03: Pencarian Cepat Produk (Debounced Search)
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Calon Pembeli, saya ingin mengetik nama barang di kotak pencarian dan melihat produk terfilter secara langsung tanpa memencet tombol Enter atau reload halaman.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Daftar produk telah tampil di layar.
  * **When:** Pengguna mengetik kata kunci (contoh: "ESP32") pada elemen `#search-box`.
  * **Then:** Fungsi JavaScript menahan eksekusi selama `350ms` (debouncing). Kartu produk yang tidak cocok otomatis disembunyikan tanpa memicu lonjakan request kueri ke server database.

#### 4. FR-04: Keranjang Belanja Dinamis (Client-Side Cart Management)
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Pembeli, saya ingin menambahkan beberapa komponen ke keranjang belanja dan mengatur jumlah kuantitasnya, sehingga saya dapat menghitung total belanja sebelum membayar.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Pembeli mengklik tombol "+ Keranjang" pada kartu produk.
  * **When:** Kuantitas diubah atau produk dihapus dari keranjang.
  * **Then:** Data keranjang tersimpan persisten di `localStorage`. Subtotal dan total bayar terhitung otomatis secara instan.

#### 5. FR-05: Checkout Transaksi Multi-Tabel & Rollback Konsistensi
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Pembeli, saya ingin menekan tombol "Bayar Sekarang" untuk memproses seluruh isi keranjang menjadi pesanan resmi, sehingga pesanan tercatat di akun saya dan stok barang di gudang otomatis terpotong.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Pembeli telah login dan memiliki minimal 1 barang di keranjang.
  * **When:** Pembeli menekan tombol submit checkout ke `POST /api/orders`.
  * **Then:** Backend membungkus operasi dalam `DB::beginTransaction()`. Sistem mencatat header pesanan di tabel `orders`, rincian item di `order_items`, dan memotong kolom `stok` di tabel `products`. Jika ada 1 item yang kehabisan stok, seluruh operasi dibatalkan via `DB::rollBack()`, data tidak korup, dan server merespons `422 Unprocessable Entity`.

#### 6. FR-06: Panel Dashboard Admin CRUD Produk (Terproteksi)
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Admin Toko, saya ingin menambah barang baru, mengedit harga/stok, serta menghapus produk kadaluarsa melalui panel admin terproteksi.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Administrator telah login dan memiliki token dengan role `admin`.
  * **When:** Admin mengakses rute `/admin/dashboard`.
  * **Then:** Tampil tabel seluruh produk. Tombol "+ Tambah" membuka modal form (`POST /api/admin/products`), tombol "Edit" memuat data lama (`PUT /api/admin/products/{id}`), dan tombol "Hapus" memunculkan dialog konfirmasi sebelum mengirim `DELETE /api/admin/products/{id}`.

#### 7. FR-07: Integrasi Layanan Pihak Ketiga (Midtrans Payment Gateway)
* **Prioritas:** `Must Have`
* **User Story:**  
  *Sebagai Pembeli, saya ingin mendapatkan kode pembayaran virtual account atau QRIS resmi saat checkout, sehingga saya dapat melakukan simulasi pelunasan tagihan.*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Order checkout berhasil dibuat di database.
  * **When:** Frontend memanggil `POST /api/payment/token` dengan mengirimkan `order_id`.
  * **Then:** Backend mengontak API Midtrans Sandbox via cURL/SDK, mengembalikan `snap_token`, dan popup UI Midtrans Snap muncul di layar browser pembeli.

#### 8. FR-08: Pengelolaan Status Pesanan & Penarikan Bertahap Anti-OOM
* **Prioritas:** `Should Have` (Bonus Score)
* **User Story:**  
  *Sebagai Admin Toko, saya ingin melihat ratusan riwayat transaksi pesanan ditarik secara bertahap (Cursor Pagination), sehingga browser dan server hosting tidak mengalami Out of Memory (OOM).*
* **Kriteria Keberterimaan (Acceptance Criteria):**
  * **Given:** Terdapat lebih dari 100 data transaksi di tabel `orders`.
  * **When:** Admin membuka tab riwayat pesanan.
  * **Then:** Endpoint backend menggunakan kueri `Order::cursorPaginate(15)`. Tombol "Muat Lebih Banyak" menarik 15 data berikutnya secara mulus tanpa lag.

---

## 5. KEBUTUHAN NON-FUNGSIONAL (NON-FUNCTIONAL REQUIREMENTS / NFR)

| Kategori | Parameter Kebutuhan | Indikator Kepatuhan Teknis |
|:---|:---|:---|
| **NFR-01: Keamanan (Security)** | Proteksi Secret | Berkas `.env` wajib masuk `.gitignore`. Akses `[URL]/.env` wajib menghasilkan status `403/404`. |
| **NFR-02: Keamanan (Security)** | Sanitasi Input Anti-XSS | Seluruh input string pada FormRequest wajib disanitasi menggunakan `strip_tags()` sebelum disimpan ke database. |
| **NFR-03: Keamanan (Security)** | API Rate Limiting | Endpoint login dan kontak dibatasi via middleware `throttle:5,1` (maksimal 5 request per menit per alamat IP). |
| **NFR-04: Performa (Performance)** | Pencegahan N+1 Query | Seluruh kueri Eloquent yang memuat relasi (produk dengan kategori/gambar) **wajib menggunakan Eager Loading `with()`**. |
| **NFR-05: Performa (Performance)** | Efisiensi Klien | Kotak pencarian wajib menerapkan teknik **Debouncing minimal 350ms** untuk mencegah spam request. |
| **NFR-06: Integritas Data** | ACID Transaction | Seluruh aksi mutasi multi-tabel wajib dibungkus dalam blok `DB::beginTransaction()` dan `DB::rollBack()`. |
| **NFR-07: Responsivitas Antarmuka** | Mobile-First Standard | Seluruh halaman UI (Tailwind CSS) wajib tampil sempurna pada viewport smartphone **375px** tanpa scroll horizontal. |
| **NFR-08: Keandalan Antarmuka** | State Management UX | Setiap request Fetch API wajib memiliki 3 indikator visual: *Loading Skeleton*, *Empty State*, dan *Toast Notification*. |

---

## 6. SPESIFIKASI ARSITEKTUR TEKNIS (TECHNICAL SPECIFICATIONS)

### 6.1 Diagram Alir Proses Bisnis Utama (Checkout & Transaksi)

```
[Pengunjung Pilih Produk] ──> [Tambah ke Keranjang (localStorage)]
                                             │
                                             ▼
                               [Klik Tombol "Checkout"]
                                             │
                                  {Sudah Login Token?}
                                   ├── TIDAK ──> [Redirect ke Form Login]
                                   └── YA
                                         │
                                         ▼
                        [Kirim POST /api/orders (Payload Items)]
                                         │
                         ┌───────────────┴───────────────┐
                         ▼                               ▼
                 [Validasi Stok]                 [Validasi Form]
                         │                               │
                 {Stok Cukup?}                   {Format Valid?}
             ├── TIDAK (HTTP 422)            ├── TIDAK (HTTP 422)
             │   └── [Rollback & Alert]      │   └── [Muncul Error Inline]
             └── YA                          └── YA
                   │                               │
                   └───────────────┬───────────────┘
                                   │
                                   ▼
                  [DB::beginTransaction() Eksekusi]
                  ├── 1. Insert ke tabel orders
                  ├── 2. Batch insert ke order_items
                  └── 3. Kurangi stok di tabel products
                                   │
                           {Kueri Berhasil?}
                            ├── GAGAL ──> [DB::rollBack() ➜ HTTP 500 Error]
                            └── SUKSES
                                  │
                                  ▼
                         [DB::commit() Simpan Permanen]
                                  │
                                  ▼
                    [Minta Snap Token ke API Midtrans]
                                  │
                                  ▼
                 [Buka Modal Pembayaran Midtrans Snap]
```

---

### 6.2 Perancangan Basis Data (ERD Ternormalisasi 3NF)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "places"
    CATEGORIES ||--o{ PRODUCTS : "contains"
    PRODUCTS ||--o{ ORDER_ITEMS : "ordered-in"
    ORDERS ||--o{ ORDER_ITEMS : "includes"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, customer"
        timestamp created_at
    }

    CATEGORIES {
        bigint id PK
        string nama_kategori
        string slug UK
        timestamp created_at
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string judul_proyek
        string slug UK
        decimal harga "12,2"
        int stok
        text deskripsi
        string gambar
        timestamp created_at
        timestamp deleted_at "SoftDelete"
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        string nomor_invoice UK
        decimal total_bayar "12,2"
        enum status_pesanan "pending, paid, cancelled, shipped"
        string snap_token
        timestamp created_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int kuantitas
        decimal harga_satuan "12,2"
        decimal subtotal "12,2"
    }
```

---

### 6.3 Kontrak Spesifikasi RESTful API

Seluruh controller wajib mematuhi kontrak response standar:
```json
{
  "status": "success",
  "message": "Pesan deskriptif keberhasilan tindakan",
  "data": {}
}
```

#### Matriks Rute REST API Terpilih:
| Method | Endpoint | Hak Akses | Deskripsi Fungsi | HTTP Sukses | HTTP Gagal |
|:---:|:---|:---:|:---|:---:|:---:|
| `POST` | `/api/login` | Publik | Autentikasi email/password, menghasilkan Sanctum Bearer Token | `200 OK` | `401 Unauthorized` |
| `GET` | `/api/products` | Publik | Mengambil katalog produk publik (Eager Loading kategori) | `200 OK` | `500 Server Error` |
| `POST` | `/api/orders` | Customer | Checkout transaksi multi-tabel (Wajib Bearer Token) | `201 Created` | `422 Validasi/Stok` |
| `GET` | `/api/admin/products` | Admin | Menampilkan tabel produk inventaris untuk dashboard | `200 OK` | `403 Forbidden` |
| `POST` | `/api/admin/products` | Admin | Menambah produk baru ke database | `201 Created` | `422 Unprocessable` |
| `DELETE`| `/api/admin/products/{id}`| Admin | Menghapus produk (Soft Delete `deleted_at`) | `200 OK` | `404 Not Found` |

---

### 6.4 Perancangan Antarmuka Pengguna (Wireframe 5 Halaman Kunci)

1. **Halaman Beranda (`/`):** Hero banner promo komponen, filter pill kategori (Mikrokontroler, Sensor, Robotika), search bar debounced, grid kartu produk 3-kolom responsif, dan footer.
2. **Halaman Detail Produk (`/product/{slug}`):** Galeri foto, spesifikasi pinout teknis, indikator ketersediaan stok hijau/merah, input kuantitas, dan tombol "+ Keranjang Belanja".
3. **Halaman Keranjang & Checkout (`/checkout`):** Tabel daftar barang belanjaan, input alamat pengiriman, ringkasan subtotal & diskon, serta tombol "Bayar Sekarang (Midtrans)".
4. **Halaman Login & Registrasi (`/login`):** Form login modern minimalis berbasis Tailwind, validasi inline error merah, dan link lupa password.
5. **Panel Dashboard Admin (`/admin/dashboard`):** Sidebar navigasi, kartu metrik statistik ringkas (Total Penjualan, Produk Menipis, Pesanan Baru), tabel data CRUD lengkap, dan modal pop-up konfirmasi hapus.

---

## 7. STRATEGI PENGUJIAN & AKSESIBILITAS PENGUJI

### 7.1 Ketersediaan Akun Demo Testing di `README.md`
Kelompok wajib mencantumkan tabel akun demo aktif di baris teratas `README.md`:
* **Admin Toko:** `admin@electrohub.com` / `password123` (Hak akses penuh CRUD & status order).
* **Pembeli Biasa:** `customer@demo.com` / `password123` (Hak akses keranjang belanja & simulasi checkout).

### 7.2 Berkas Artefak Pengujian Postman
Koleksi rute API lengkap diekspor ke dalam file `postman_collection.json` dan diletakkan di direktori utama repositori GitHub.

### 7.3 Lembar UAT Silang Antar-Kelompok
Sebelum sidang presentasi, kelompok mitra penguji akan menguji 6 skenario perjalanan pengguna (*user journey*) mengacu pada Bagian 8.2 panduan tugas kelompok.

---

*Panduan Penyusunan PRD | Tim Pengajar Pemrograman Web 2*

---
---

# 📘 BAGIAN 3: PEDOMAN & CONTOH TOLOK UKUR LAPORAN LENGKAP
*(Sumber Asli: PANDUAN_DAN_CONTOH_LAPORAN_PORTOFOLIO.md — Acuan Resmi Fase D: Laporan Pasca-Presentasi)*

---

# 📘 BUKU PANDUAN & CONTOH LENGKAP LAPORAN PROYEK WEB
## MATA KULIAH: PEMROGRAMAN WEB 2
### DOKUMEN ACUAN EMAS (BENCHMARK REFERENCE) PENYUSUNAN LAPORAN INDIVIDU & KELOMPOK

---

> **Kedudukan Dokumen Ini:**  
> Dokumen ini adalah **pedoman resmi dan contoh acuan mutu (*gold standard benchmark*)** bagi seluruh mahasiswa mata kuliah Pemrograman Web 2 dalam menyusun laporan akhir.
> 
> Dokumen ini terbagi menjadi dua bagian besar:
> 1. **BAGIAN 1: PANDUAN TEKNIS TATA TULIS:** Berisi standar margin, font, format gambar, tabel, penulisan kode, dan etika akademik.
> 2. **BAGIAN 2: CONTOH NYATA LAPORAN UTUH (FULL REPORT):** Menampilkan draf laporan nyata dari Halaman Judul, BAB I s/d BAB V, hingga Lampiran Wajib berbasis studi kasus **Website Portofolio Mahasiswa Modern**.
> 
> *Bagi mahasiswa yang mengerjakan **Tugas Kelompok (Proyek Web Fullstack)**, struktur dan cara penyajian pada Bagian 2 dijadikan rujukan langsung dalam menyusun laporan proyek kelompok masing-masing.*

---

# 📑 BAGIAN 1: PANDUAN TEKNIS TATA TULIS & FORMAT LAPORAN

Sebelum membaca contoh isi laporan pada Bagian 2, pahami terlebih dahulu aturan baku format dokumen berikut agar laporan kalian terlihat rapi, profesional, dan berstandar akademik tinggi:

### 1.1 Ketentuan Halaman & Tipografi
* **Ukuran Kertas:** A4 (210 mm × 297 mm), orientasi *Portrait*.
* **Batas Margin Halaman:**
  * Kiri (*Left*) : 4 cm (untuk ruang jilid)
  * Atas (*Top*) : 3 cm
  * Kanan (*Right*): 3 cm
  * Bawah (*Bottom*): 3 cm
* **Jenis & Ukuran Huruf (Font):**
  * Teks Utama: **Times New Roman** ukuran 12 pt, atau **Calibri / Arial** ukuran 11 pt (pilih salah satu jenis font secara konsisten di seluruh dokumen).
  * Judul Bab (*Heading 1*): Ukuran 14 pt, **Bold**, huruf kapital di tengah (*Center*).
  * Sub-Bab (*Heading 2 & 3*): Ukuran 12 pt, **Bold**, rata kiri (*Left*).
  * Baris Kode Program (*Code*): **Consolas**, **Courier New**, atau **Fira Code** ukuran 9.5 pt atau 10 pt dengan latar belakang abu-abu terang (*light grey*).
* **Spasi Paragraf:** 1.5 spasi (*Line Spacing 1.5 lines*), rata kanan-kiri (*Justify*).
* **Penomoran Halaman:**
  * Bagian Awal (Cover s/d Daftar Isi): Angka Romawi kecil (`i, ii, iii, ...`) di bagian tengah bawah.
  * Bagian Inti (BAB I s/d BAB V + Lampiran): Angka Arab (`1, 2, 3, ...`) di pojok kanan atas, kecuali halaman pertama tiap bab diletakkan di bagian tengah bawah.

---

### 1.2 Standar Gambar, Diagram, dan Tangkapan Layar (Screenshots)
1. **Ketajaman & Keterbacaan:**  
   Tangkapan layar (screenshot Postman, browser, DevTools) **harus tajam, tidak pecah (*blur*), dan teks di dalamnya terbaca dengan jelas**. Dilarang mengambil foto layar laptop menggunakan kamera HP! Gunakan fitur *Snipping Tool* (`Win + Shift + S`) pada Windows atau aplikasi *Lightshot*.
2. **Keterangan Judul Gambar (Caption):**  
   Setiap gambar wajib diberi nomor urut dan judul di bagian bawah gambar dengan format:  
   `Gambar [Nomor Bab].[Nomor Urut]: [Nama Deskripsi Gambar]`  
   *Contoh:* **Gambar 4.1: Pengujian Login Berhasil dan Penyimpanan Bearer Token di LocalStorage**.
3. **Wajib Dinarasikan di Teks Paragraf:**  
   Gambar tidak boleh ditempel begitu saja tanpa pengantar. Di dalam teks paragraf, kalian wajib merujuk gambar tersebut:  
   *Contoh kalimat:* *"Berdasarkan hasil pengujian pada Gambar 4.1, tampak bahwa tombol Simpan merespons..."*

---

### 1.3 Standar Tabel Pengujian & Matriks
1. **Penomoran Tabel:**  
   Diletakkan di bagian **atas tabel** dengan format:  
   `Tabel [Nomor Bab].[Nomor Urut]: [Nama Deskripsi Tabel]`  
   *Contoh:* **Tabel 4.2: Hasil Pengujian Fungsional Black Box Testing**.
2. **Kerapian Header Tabel:** Header tabel diberi warna latar abu-abu terang dengan teks tebal (*bold*). Kolom nomor, metode HTTP, dan status diberi perataan tengah (*center*).

---

### 1.4 Standar Penulisan Potongan Kode Program (Code Snippets)
* Jangan menyalin seluruh file kode program 500 baris ke dalam bab laporan!
* Yang dicantumkan di **BAB III** hanyalah **potongan kode kunci (*critical snippet*)** yang memuat logika utama (misal: method controller, aturan FormRequest, fungsi Fetch JavaScript, atau definisi relasi Eloquent).
* Seluruh kode lengkap disimpan di repository GitHub publik kalian dan ditautkan di bagian Lampiran.

---

### 1.5 Format Penamaan File & Pengumpulan
* File laporan disimpan dalam format **PDF tunggal** (tidak boleh terpecah-pecah).
* Format penamaan berkas resmi:
  * **Laporan Individu:** `Laporan_PWeb2_[NPM]_[NamaMahasiswa].pdf`  
    *Contoh:* `Laporan_PWeb2_2310010012_AhmadDani.pdf`
  * **Laporan Kelompok:** `Laporan_TK01_Kelompok[Nomor]_[NamaAplikasi].pdf`  
    *Contoh:* `Laporan_TK01_Kelompok01_TokoBerkah.pdf`

---

# 📄 BAGIAN 2: CONTOH NYATA LAPORAN UTUH (FULL BENCHMARK REPORT)

*(Berikut ini adalah contoh format dan substansi nyata dokumen laporan lengkap dari Halaman Cover sampai Lampiran yang dapat dijadikan referensi penulisan).*

```
+=============================================================================+
|                               CONTOH COVER                                  |
+=============================================================================+
```

# LAPORAN AKHIR PRAKTIKUM
## PENGEMBANGAN WEBSITE PORTOFOLIO MAHASISWA MODERN BERBASIS FULL-STACK (TAILWIND CSS, LARAVEL 11, DAN RESTFUL API)

<br>

![Logo Universitas / Fakultas](https://placehold.co/180x180?text=LOGO+UNIVERSITAS)

<br>

**Disusun Oleh:**  
**Nama Mahasiswa :** Ahmad Dani Prasetyo  
**NPM            :** 2310010088  
**Kelas          :** Pemrograman Web 2 (Reguler A)  
**Program Studi  :** Teknik Informatika  
**Dosen Pengampu :** [Nama Lengkap Dosen Pengampu, M.Kom.]  

<br>

### FAKULTAS ILMU KOMPUTER  
### UNIVERSITAS [NAMA UNIVERSITAS KALIAN]  
### TAHUN 2026

---

## LEMBAR PENGESAHAN & PERNYATAAN KEASLIAN

Saya yang bertanda tangan di bawah ini:
* **Nama Lengkap** : Ahmad Dani Prasetyo
* **NPM**          : 2310010088
* **Program Studi**: Teknik Informatika

Dengan ini menyatakan dengan sesungguhnya bahwa Laporan Akhir Praktikum Pemrograman Web 2 dengan judul:  
**"PENGEMBANGAN WEBSITE PORTOFOLIO MAHASISWA MODERN BERBASIS FULL-STACK (TAILWIND CSS, LARAVEL 11, DAN RESTFUL API)"**  
merupakan hasil karya cipta, pemikiran, dan pengkodingan saya sendiri secara mandiri. Seluruh kutipan teori, cuplikan kode dari dokumentasi resmi, pustaka pihak ketiga, dan sumber rujukan internet telah dicantumkan secara jujur dan transparan sesuai etika akademik.

Apabila di kemudian hari terbukti ditemukan unsur plagiasi atau fabrikasi data pada sistem yang saya kembangkan, saya bersedia menerima sanksi akademik yang berlaku, termasuk pembatalan nilai mata kuliah Pemrograman Web 2.

Kota Kalian, 20 November 2026  
Yang Membuat Pernyataan,

<br><br>

*(Tanda Tangan Asli / Digital)*  
**Ahmad Dani Prasetyo**  
NPM. 2310010088

Mengetahui,  
Dosen Pengampu Mata Kuliah Pemrograman Web 2

<br><br>

*(Tanda Tangan Dosen)*  
**[Nama Lengkap Dosen, M.Kom.]**  
NIDN. [Nomor Induk Dosen]

---

## KATA PENGANTAR

Puji dan syukur saya panjatkan ke hadirat Tuhan Yang Maha Esa atas rahmat, taufik, dan hidayah-Nya, sehingga Laporan Akhir Praktikum Pemrograman Web 2 dengan studi kasus **"Pengembangan Website Portofolio Mahasiswa Modern Berbasis Full-Stack"** ini dapat diselesaikan dengan baik dan tepat waktu.

Mata kuliah Pemrograman Web 2 memberikan pemahaman mendalam mengenai arsitektur pengembangan web tingkat lanjut yang menggabungkan perancangan antarmuka modern (*utility-first CSS*), rekayasa backend berbasis *Object-Relational Mapping* (ORM) Laravel, pembuatan layanan *Application Programming Interface* (RESTful API), penanganan data asinkron (*Fetch API*), serta penerapan standar keamanan industri. Laporan ini mendokumentasikan seluruh tahapan tersebut secara sistematis dari tahap analisis kebutuhan hingga deployment online.

Penulis menyadari bahwa keberhasilan penyusunan laporan dan sistem ini tidak lepas dari bimbingan, arahan, dan dukungan berbagai pihak. Oleh karena itu, penulis ingin menyampaikan ucapan terima kasih yang tulus kepada:
1. **Bapak/Ibu [Nama Dosen Pengampu], M.Kom.** selaku Dosen Pengampu Mata Kuliah Pemrograman Web 2 yang telah memberikan bimbingan teknis, ilmu praktis standar industri, dan masukan berharga di setiap sesi perkuliahan.
2. **Tim Asisten Praktikum Pemrograman Web 2** yang senantiasa sabar mendampingi dan memberikan asistensi penelusuran kendala teknis saat sesi laboratorium.
3. **Rekan-rekan Mahasiswa Kelas Pemrograman Web 2** yang saling memotivasi dan bertukar pikiran dalam menyelesaikan tantangan-tantangan koding di setiap milestone.

Penulis menyadari laporan ini masih memiliki ruang penyempurnaan. Oleh karena itu, saran dan kritik konstruktif sangat diharapkan guna pengembangan sistem yang lebih baik di masa depan. Semoga laporan ini bermanfaat bagi pembaca dan rekan mahasiswa lainnya.

Kota Kalian, November 2026  
**Penulis**

---

## DAFTAR ISI

* HALAMAN JUDUL ................................................................ i
* LEMBAR PENGESAHAN & PERNYATAAN KEASLIAN ........................................ ii
* KATA PENGANTAR ................................................................ iii
* DAFTAR ISI ................................................................... iv
* DAFTAR TABEL ................................................................. vi
* DAFTAR GAMBAR ................................................................ vii
* **BAB I: PENDAHULUAN** ........................................................ 1
  * 1.1 Latar Belakang & Urgensi Portofolio Digital ............................ 1
  * 1.2 Rumusan Masalah ........................................................ 2
  * 1.3 Tujuan Pengembangan Sistem ............................................ 2
  * 1.4 Batasan & Ruang Lingkup Sistem ......................................... 3
  * 1.5 Lingkungan Pengembangan & Spesifikasi Sistem ........................... 3
* **BAB II: ANALISIS DAN PERANCANGAN SISTEM** ................................... 5
  * 2.1 Analisis Alur Proses Bisnis (Flowchart Sistem) ......................... 5
  * 2.2 Analisis Kebutuhan Sistem (FR & NFR) ................................... 6
  * 2.3 Perancangan Basis Data (ERD Ternormalisasi 3NF & Kamus Data) ............ 7
  * 2.4 Perancangan Arsitektur RESTful API & Endpoint Contract ................. 10
  * 2.5 Perancangan Antarmuka Pengguna (Wireframe UI Slicing) .................. 12
* **BAB III: IMPLEMENTASI SISTEM DAN KODE PROGRAM** ............................. 14
  * 3.1 Struktur Direktori Proyek & Arsitektur Framework ....................... 14
  * 3.2 Konfigurasi Lingkungan (.env) & Manajemen Kunci Keamanan ............... 15
  * 3.3 Implementasi Migration, Model Eloquent, & Relasi Pivot ................. 16
  * 3.4 Implementasi Database Seeder & Data Realistis Faker ..................... 19
  * 3.5 Implementasi RESTful API Controller & Resource Routing ................. 21
  * 3.6 Implementasi FormRequest Validation & Kode Status HTTP ................. 24
  * 3.7 Implementasi Frontend Tailwind CSS & Integrasi Fetch API Asinkron ...... 26
  * 3.8 Mitigasi Masalah Performa: N+1 Query & Rate Limiting Spam ............... 29
* **BAB IV: HASIL PENGUJIAN DAN EVALUASI SISTEM** ................................ 31
  * 4.1 Lingkungan Pengujian & Data Uji ........................................ 31
  * 4.2 Hasil Pengujian Fungsional (Black Box Testing) + Tangkapan Layar ........ 32
  * 4.3 Hasil Pengujian Penerimaan Pengguna (User Acceptance Testing / UAT) ...... 37
  * 4.4 Pengujian Kinerja & Responsivitas (Google Lighthouse & Audit Mobile) .... 39
  * 4.5 Pengujian Aspek Keamanan Sistem (Validasi HTTP 422 & Proteksi .env) ...... 41
* **BAB V: PENUTUP** ............................................................ 43
  * 5.1 Kesimpulan Capaian Proyek .............................................. 43
  * 5.2 Kendala Teknis yang Dihadapi & Solusinya ............................... 44
  * 5.3 Saran Pengembangan Sistem Lanjutan ..................................... 45
* **DAFTAR PUSTAKA** ............................................................ 46
* **LAMPIRAN WAJIB** ............................................................ 48
  * Lampiran 1: Tautan Repositori GitHub Publik & URL Live Deployment .......... 48
  * Lampiran 2: Dokumentasi Postman Collection v2.1 Export ..................... 49
  * Lampiran 3: Log Riwayat Commit Git (Forensik Kontribusi) .................. 50

---

# BAB I: PENDAHULUAN

### 1.1 Latar Belakang & Urgensi Portofolio Digital Mahasiswa
Di era transformasi digital saat ini, persaingan di industri rekayasa perangkat lunak (*software engineering*) menuntut mahasiswa memiliki bukti kompetensi praktis yang dapat diakses secara instan oleh calon perekrut (*tech recruiter*), klien, maupun mitra kolaborasi. Berkas riwayat hidup (*Curriculum Vitae / CV*) konvensional berbentuk cetak atau PDF statis memiliki kelemahan mendasar: tidak dapat mendemonstrasikan pengalaman interaktif, kemampuan integrasi sistem, kecepatan akses data, maupun estetika antarmuka modern yang dibuat oleh calon pengembang.

Sebuah website portofolio modern tidak sekadar menampilkan daftar teks riwayat pendidikan, melainkan harus merefleksikan penguasaan standar teknologi industri:
1. **Frontend Modern:** Menerapkan antarmuka berbasis komponen yang responsif (*mobile-friendly*), cepat (*zero unneeded CSS overhead*), dan intuitif menggunakan framework *utility-first* **Tailwind CSS**.
2. **Backend Berbasis RESTful API:** Memisahkan lapisan penyajian data (*presentation layer*) dengan mesin logika bisnis menggunakan framework **Laravel**, sehingga data profil, proyek, skill, dan pengalaman disajikan dalam format JSON terstruktur yang dapat dikonsumsi oleh berbagai platform klien.
3. **Penyimpanan Terstruktur & Berelasi:** Mengelola basis data relasional **MySQL** yang dinormalisasi dengan integritas relasi *Many-to-Many* (misal relasi antara entitas Proyek dengan Teknologi yang digunakan).
4. **Interaksi Dua Arah & Keamanan:** Menyediakan fitur interaktif pengiriman pesan kontak yang dilengkapi validasi data server-side yang ketat, pencegahan serangan *Cross-Site Scripting (XSS)*, serta pembatasan laju request (*API Rate Limiting / Throttling*) untuk mencegah bot spammer.

Melalui praktikum Pemrograman Web 2 ini, dibangun sebuah website portofolio pribadi full-stack yang memadukan seluruh kompetensi tersebut ke dalam satu sistem terintegrasi yang siap dipublikasikan ke internet secara *live*.

---

### 1.2 Rumusan Masalah
Berdasarkan latar belakang di atas, rumusan masalah dalam pengembangan sistem ini adalah:
1. Bagaimana merancang antarmuka website portofolio yang responsif pada berbagai ukuran layar (*Desktop, Tablet, Mobile 375px*) menggunakan utilitas Tailwind CSS?
2. Bagaimana merancang skema basis data relasional (ERD 3NF) yang mampu memetakan entitas profil, keahlian, proyek, sertifikat, dan pesan kontak secara efisien?
3. Bagaimana membangun layanan RESTful API di Laravel yang konsisten mengembalikan respon JSON standar dengan penanganan kode status HTTP yang tepat (`200 OK`, `201 Created`, dan `422 Unprocessable Content`)?
4. Bagaimana mengintegrasikan frontend dengan backend menggunakan Vanilla JavaScript Fetch API secara asinkron (*async/await*) tanpa memicu reload halaman penuh?
5. Bagaimana mencegah masalah performa klasik seperti *N+1 Query Problem* dan serangan spam pada endpoint publik?

---

### 1.3 Tujuan Pengembangan Sistem
Tujuan yang dicapai melalui pengembangan website portofolio ini meliputi:
1. Menguasai alur kerja *build-tool* modern menggunakan Node.js dan Vite dalam kompilasi styling Tailwind CSS.
2. Menguasai teknik manajemen basis data terversi menggunakan *Laravel Migration*, pemodelan relasi *Eloquent ORM*, serta pengisian data otomatis via *Database Seeder & Faker*.
3. Menerapkan pemisahan logika validasi input dari controller menggunakan kelas *Laravel Form Request* (`StoreMessageRequest`) dengan pesan kesalahan kustom berbahasa Indonesia.
4. Membangun komunikasi data dua arah antara antarmuka HTML/JS dengan endpoint API melalui pemanggilan `fetch()` asinkron.
5. Memverifikasi seluruh fungsionalitas dan kinerja sistem melalui pengujian *Black Box Testing*, audit *Google Lighthouse*, serta pengujian penerimaan pengguna (*User Acceptance Testing*).

---

### 1.4 Batasan & Ruang Lingkup Sistem
Ruang lingkup pengembangan sistem ini dibatasi pada:
1. Sistem berfokus pada penyajian informasi portofolio pribadi mahasiswa (profil, skill teknis, galeri proyek, pengalaman kerja/organisasi, sertifikasi, dan formulir pengiriman pesan kontak).
2. Data disajikan secara publik (*read-only*) melalui endpoint `GET`, sedangkan pengiriman pesan kontak dilayani melalui endpoint `POST`.
3. Basis data menggunakan MySQL (lingkungan development lokal) dan Supabase PostgreSQL (lingkungan cloud staging/production).
4. Sistem tidak mencakup fitur pembayaran online (*payment gateway*) dan multi-user role kompleks (difokuskan pada single-owner portfolio).

---

### 1.5 Lingkungan Pengembangan & Spesifikasi Sistem
Sistem ini dirancang dan diuji pada lingkungan perangkat keras dan perangkat lunak dengan spesifikasi berikut:

**Tabel 1.1: Spesifikasi Perangkat Lunak Lingkungan Pengembangan**
| Komponen Lingkungan | Perangkat Lunak / Layanan yang Digunakan | Versi Terpasang |
|:---|:---|:---:|
| **Sistem Operasi** | Microsoft Windows 11 Pro 64-bit | Build 22631 |
| **Bahasa Pemrograman (Backend)** | PHP (Hypertext Preprocessor) | **PHP 8.3.12** |
| **Backend Framework** | Laravel Framework (PHP MVC) | **Laravel 11.28.0** |
| **Runtime & Package Manager (FE)**| Node.js & NPM | Node.js v20.15.0 / NPM v10.7.0 |
| **Frontend Styling Tool** | Tailwind CSS via Vite Build Engine | Tailwind v3.4.1 / Vite v5.3.0 |
| **Basis Data Relasional** | MySQL Server (via Laragon) & Supabase Cloud DB | MySQL 8.0.30 / PostgreSQL 15 |
| **API Testing Tool** | Postman Desktop Agent | v11.18.0 |
| **Version Control System** | Git & GitHub Public Repository | Git v2.45.2 |
| **Browser Pengujian** | Google Chrome (DevTools & Lighthouse Audit) | v131.0 |

---

# BAB II: ANALISIS DAN PERANCANGAN SISTEM

### 2.1 Analisis Alur Proses Bisnis (Flowchart Sistem)
Sistem website portofolio memiliki dua alur interaksi utama:
1. **Alur Konsumsi Data Publik (Katalog & Profil):** Pengunjung membuka alamat website ➔ browser memicu script JavaScript `app.js` ➔ script mengirimkan request HTTP `GET /api/portfolio/...` ke backend Laravel ➔ Laravel mengambil data dari database via Eloquent Eager Loading ➔ backend mengembalikan respon JSON ➔ script memanipulasi DOM untuk merender kartu-kartu portofolio dan badge ke layar.
2. **Alur Pengiriman Pesan Kontak (Mutasi Data Interaktif):** Pengunjung mengisi formulir kontak dan menekan tombol Kirim ➔ frontend memvalidasi format awal dan memicu efek tombol loading ➔ frontend mengirimkan request HTTP `POST /api/portfolio/messages` ➔ FormRequest backend melakukan validasi aturan ketat (RFC email, max 1000 karakter, anti-XSS) ➔ jika validasi lolos, data disimpan ke tabel `messages` dan backend merespons `201 Created` ➔ frontend memunculkan notifikasi toast sukses berwarna hijau.

```mermaid
flowchart TD
    Start([Pengunjung Buka URL Web]) --> LoadUI[Browser Memuat Antarmuka Tailwind CSS]
    LoadUI --> FetchData[Trigger JavaScript: Fetch GET Endpoints]
    FetchData --> CheckCache{Data Tersedia di API?}
    CheckCache -- Ya --> RenderDOM[Render Kartu Proyek, Skill, & Bio ke Layar]
    CheckCache -- Gagal --> ShowErr[Tampilkan Pesan Gagal Load Data]
    
    RenderDOM --> FillForm[Pengunjung Mengisi Form Kontak]
    FillForm --> SubmitBtn[Klik Tombol Kirim Pesan]
    SubmitBtn --> ClientThrottle{Cek Rate Limit Klien}
    ClientThrottle -- Lolos --> SendPOST[Kirim HTTP POST /api/portfolio/messages]
    SendPOST --> ServerVal{Validasi FormRequest Backend}
    
    ServerVal -- Gagal (Input Kosong/Salah) --> Return422[Respon HTTP 422: Tampilkan Pesan Error Merah di Form]
    ServerVal -- Lolos Validasi --> SaveDB[(Simpan ke Database MySQL / Cloud DB)]
    SaveDB --> Return201[Respon HTTP 201 Created: Munculkan Notifikasi Toast Sukses]
    Return201 --> ResetForm[Reset Isi Kolom Formulir Kontak]
    ResetForm --> End([Selesai])
```
*Gambar 2.1: Diagram Alir (Flowchart) Proses Bisnis Sistem Website Portofolio.*

---

### 2.2 Analisis Kebutuhan Sistem
Untuk menjamin sistem berdaya guna dan andal, didefinisikan kebutuhan fungsional dan non-fungsional:

#### 2.2.1 Kebutuhan Fungsional (Functional Requirements / FR)
* **FR-01 (Penyajian Profil Personal):** Sistem mampu menyajikan data diri pemilik portofolio (nama lengkap, tagline, ringkasan bio, tautan resume, dan media sosial).
* **FR-02 (Penyajian Kategori Keahlian):** Sistem mampu mengelompokkan dan menampilkan daftar skill teknis berdasarkan kategori (*Frontend, Backend, Database, Tools*).
* **FR-03 (Penyajian Galeri Proyek Berelasi):** Sistem mampu menyajikan daftar proyek unggulan lengkap dengan deskripsi, gambar thumbnail, tautan repositori, tautan demo live, serta badge keahlian teknologi yang digunakan pada proyek tersebut.
* **FR-04 (Penyajian Riwayat Pengalaman & Pendidikan):** Sistem mampu menyajikan lini masa (*timeline*) pengalaman kerja, magang, organisasi, dan riwayat studi secara kronologis.
* **FR-05 (Penyajian Sertifikasi Keahlian):** Sistem mampu menyajikan lisensi sertifikat kompetensi beserta institusi penerbit dan tautan kredensial verifikasi.
* **FR-06 (Interaksi Formulir Pesan Kontak):** Sistem menyediakan formulir input pesan kontak yang dapat menerima nama pengirim, alamat email, subjek, dan isi pesan.
* **FR-07 (Validasi & Notifikasi Kesalahan Input):** Sistem mampu menolak input formulir yang tidak valid di sisi backend dan memberikan respon rincian pesan kesalahan pada masing-masing field input yang bermasalah.
* **FR-08 (Proteksi Spamming Formulir):** Sistem mampu membatasi frekuensi pengiriman formulir dari satu alamat IP maksimal 5 kali dalam rentang waktu 1 menit.

#### 2.2.2 Kebutuhan Non-Fungsional (Non-Functional Requirements / NFR)
* **NFR-01 (Responsivitas Mobile-First):** Antarmuka web wajib beradaptasi secara mulus pada berbagai resolusi layar tanpa memunculkan bilah geser horizontal (*horizontal scrollbar*), terutama pada resolusi ponsel pintar (375 px).
* **NFR-02 (Performa & Latensi):** Waktu respon endpoint API untuk membaca data publik wajib di bawah 300 milidetik pada koneksi internet normal melalui penerapan *Eager Loading* kueri basis data.
* **NFR-03 (Keamanan Informasi / Secret Protection):** Berkas konfigurasi rahasia (`.env`) wajib terisolasi dan tidak boleh bocor ke publik atau dapat diakses melalui browser (wajib menghasilkan status HTTP 403 atau 404).
* **NFR-04 (Sanitasi Masukan):** Seluruh masukan teks dari pengguna wajib disanitasi sebelum disimpan ke basis data guna mengeliminasi potensi celah keamanan *Stored Cross-Site Scripting (XSS)*.

---

### 2.3 Perancangan Basis Data (ERD Ternormalisasi 3NF & Kamus Data)
Basis data dirancang memenuhi kaidah bentuk normalisasi ketiga (*Third Normal Form / 3NF*) untuk mencegah anomali penyisipan (*insertion anomaly*), anomali pembaruan (*update anomaly*), dan anomali penghapusan (*deletion anomaly*).

Skema basis data terdiri dari **7 tabel utama**:
1. `profiles`: Menyimpan data profil personal pemilik portofolio.
2. `skills`: Menyimpan daftar keahlian teknologi dan kategorinya.
3. `projects`: Menyimpan informasi proyek perangkat lunak yang dikerjakan.
4. `project_skill` *(Pivot Table)*: Memetakan relasi *Many-to-Many* antara proyek dan teknologi skill yang digunakan (1 proyek menggunakan banyak skill, dan 1 skill dapat digunakan di banyak proyek).
5. `experiences`: Menyimpan riwayat pengalaman kerja dan organisasi.
6. `certificates`: Menyimpan riwayat sertifikasi kompetensi.
7. `messages`: Menyimpan kiriman pesan kontak dari pengunjung web.

```mermaid
erDiagram
    PROFILES {
        bigint id PK
        string name
        string tagline
        text bio
        string avatar_url
        string resume_url
        string github_url
        string linkedin_url
        timestamps created_at
    }

    SKILLS {
        bigint id PK
        string name
        enum category "Frontend, Backend, Database, Tools"
        string icon_class
        timestamps created_at
    }

    PROJECTS {
        bigint id PK
        string title
        string slug UK
        text summary
        text description
        string thumbnail_url
        string demo_url
        string repo_url
        boolean is_featured
        timestamps created_at
    }

    PROJECT_SKILL {
        bigint id PK
        bigint project_id FK
        bigint skill_id FK
    }

    EXPERIENCES {
        bigint id PK
        string role
        string company
        string period
        text description
        boolean is_current
        timestamps created_at
    }

    CERTIFICATES {
        bigint id PK
        string title
        string issuer
        string issued_date
        string credential_url
        timestamps created_at
    }

    MESSAGES {
        bigint id PK
        string sender_name
        string sender_email
        string subject
        text message_body
        boolean is_read
        timestamps created_at
    }

    PROJECTS ||--|{ PROJECT_SKILL : "has many"
    SKILLS ||--|{ PROJECT_SKILL : "belongs to"
```
*Gambar 2.2: Entity Relationship Diagram (ERD) Basis Data Portofolio Mahasiswa.*

**Tabel 2.1: Kamus Data Tabel Relasi Pivot `project_skill`**
| Nama Kolom | Tipe Data | Kunci | Batasan (*Constraints*) | Fungsi Keterangan |
|:---|:---|:---:|:---|:---|
| `id` | BIGINT UNSIGNED | PK | Auto-Increment | Kunci utama baris relasi |
| `project_id` | BIGINT UNSIGNED | FK | Foreign Key ➔ `projects.id` ON DELETE CASCADE | Menunjuk ID proyek induk |
| `skill_id` | BIGINT UNSIGNED | FK | Foreign Key ➔ `skills.id` ON DELETE CASCADE | Menunjuk ID skill yang dipakai |
| `created_at` | TIMESTAMP | - | Nullable | Catatan waktu relasi dibuat |

---

### 2.4 Perancangan Arsitektur RESTful API & Endpoint Contract
Komunikasi data antara antarmuka web dan backend diatur melalui kontrak API berbasis RESTful JSON:

**Tabel 2.2: Spesifikasi Kontrak Endpoint RESTful API Portofolio**
| No | HTTP Method | Rute Endpoint URI | Autentikasi | Parameter Request | Status Respon Sukses | Deskripsi Fungsional |
|:--:|:---:|:---|:---:|:---|:---:|:---|
| 1 | `GET` | `/api/portfolio/profile` | Publik | None | `200 OK` | Mengambil 1 rekor biodata pemilik portofolio |
| 2 | `GET` | `/api/portfolio/skills` | Publik | None | `200 OK` | Mengambil seluruh skill yang dikelompokkan per kategori |
| 3 | `GET` | `/api/portfolio/projects` | Publik | `?category=...` | `200 OK` | Mengambil seluruh daftar proyek beserta relasi skillnya (Eager Loaded) |
| 4 | `GET` | `/api/portfolio/projects/{slug}`| Publik | Path: `{slug}` | `200 OK` | Mengambil rincian detail 1 proyek berdasarkan slug unik |
| 5 | `GET` | `/api/portfolio/experiences` | Publik | None | `200 OK` | Mengambil linimasa pengalaman secara urut kronologis |
| 6 | `GET` | `/api/portfolio/certificates`| Publik | None | `200 OK` | Mengambil daftar sertifikat keahlian aktif |
| 7 | `POST`| `/api/portfolio/messages` | Publik (Throttled)| JSON Body (4 field) | `201 Created` | Menyimpan kiriman pesan kontak baru dari pengunjung |

---

# BAB III: IMPLEMENTASI SISTEM DAN KODE PROGRAM

### 3.1 Struktur Direktori Proyek & Arsitektur Framework
Proyek dibangun menggunakan arsitektur modular standar industri Laravel 11. Seluruh kode backend dipisahkan secara disiplin antara lapisan routing (`routes/api.php`), lapisan pengontrol logika bisnis (`app/Http/Controllers/Api/PortfolioController.php`), lapisan validasi aturan masukan (`app/Http/Requests/StoreMessageRequest.php`), dan lapisan pemodelan data basis data (`app/Models/`).

```
portofolio-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── PortfolioController.php  <-- Logic Endpoint API
│   │   └── Requests/
│   │       └── StoreMessageRequest.php      <-- Validasi FormRequest & Pesan Error
│   └── Models/
│       ├── Profile.php
│       ├── Skill.php
│       ├── Project.php                      <-- Relasi belongsToMany skills
│       ├── Experience.php
│       ├── Certificate.php
│       └── Message.php                      <-- Proteksi Mass Assignment $fillable
├── database/
│   ├── migrations/                          <-- 7 Berkas Skema Tabel
│   └── seeders/
│       └── DatabaseSeeder.php               <-- Seeder Data Realistis Faker
├── routes/
│   └── api.php                              <-- Rute API Portofolio & Throttle Middleware
├── public/
│   ├── index.html                           <-- Antarmuka Utama Landing Page
│   └── js/
│       └── app.js                           <-- Fetch API Asinkron & DOM Rendering
└── .env.example                             <-- Blueprint Variabel Lingkungan Publik
```

---

### 3.2 Konfigurasi Lingkungan (.env) & Manajemen Kunci Keamanan
Berkas `.env` digunakan untuk mengatur parameter lingkungan aplikasi secara terisolasi. Sesuai prinsip *Zero Secret Leak*, berkas `.env` asli dilindungi oleh `.gitignore` dan tidak diunggah ke repositori GitHub.

```dotenv
APP_NAME="Ahmad Dani Portfolio API"
APP_ENV=local
APP_KEY=base64:7kK3fLpW1Z/exampleSecretEncryptedString=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Konfigurasi Koneksi Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portofolio_web
DB_USERNAME=root
DB_PASSWORD=
```

---

### 3.3 Implementasi Migration, Model Eloquent, & Relasi Pivot
Skema tabel pivot `project_skill` didefinisikan menggunakan Laravel Blueprint dengan aturan integritas kunci asing (*foreign key cascade*):

```php
// database/migrations/2024_01_01_000004_create_project_skill_table.php
public function up(): void
{
    Schema::create('project_skill', function (Blueprint $table) {
        $table->id();
        $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
        $table->foreignId('skill_id')->constrained('skills')->cascadeOnDelete();
        $table->unique(['project_id', 'skill_id']); // Mencegah duplikasi skill pada proyek yang sama
        $table->timestamps();
    });
}
```

Pada model `Project.php`, relasi *Many-to-Many* dideklarasikan melalui method `skills()`:

```php
// app/Models/Project.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $guarded = ['id']; // Mass assignment protection

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'project_skill');
    }
}
```

---

### 3.4 Implementasi FormRequest Validation & Kode Status HTTP
Untuk memastikan data pesan kontak yang masuk terbebas dari serangan injeksi dan memenuhi kriteria bisnis, dibuat kelas FormRequest khusus `StoreMessageRequest`:

```php
// app/Http/Requests/StoreMessageRequest.php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Endpoint terbuka untuk pengunjung publik
    }

    public function rules(): array
    {
        return [
            'sender_name'  => ['required', 'string', 'min:3', 'max:100'],
            'sender_email' => ['required', 'email:rfc,dns', 'max:150'],
            'subject'      => ['required', 'string', 'min:5', 'max:200'],
            'message_body' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sender_name.required'  => 'Nama lengkap wajib diisi.',
            'sender_name.min'       => 'Nama lengkap minimal berisi 3 karakter.',
            'sender_email.required' => 'Alamat email wajib diisi.',
            'sender_email.email'    => 'Format alamat email tidak valid.',
            'subject.required'      => 'Subjek pesan tidak boleh kosong.',
            'message_body.min'      => 'Isi pesan terlalu pendek, minimal 10 karakter.',
        ];
    }

    // Memaksa respon selalu berformat JSON dengan kode HTTP 422
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => 'error',
            'message' => 'Validasi formulir pesan gagal.',
            'errors'  => $validator->errors()
        ], 422));
    }
}
```

---

### 3.5 Mitigasi Masalah Performa: N+1 Query & Rate Limiting
Pada controller `PortfolioController.php`, pencegahan *N+1 Query Problem* diterapkan menggunakan method `with('skills')` (Eager Loading):

```php
// app/Http/Controllers/Api/PortfolioController.php
public function projects(): JsonResponse
{
    // Eager loading memangkas eksekusi query dari 1 + N menjadi 2 query cepat
    $projects = Project::with(['skills:id,name,category'])
        ->select(['id', 'title', 'slug', 'summary', 'thumbnail_url', 'demo_url', 'repo_url'])
        ->orderByDesc('id')
        ->get();

    return response()->json([
        'status'  => 'success',
        'message' => 'Daftar proyek berhasil diambil.',
        'data'    => $projects
    ], 200);
}
```

Sedangkan pada berkas `routes/api.php`, proteksi bot spammer diamankan menggunakan middleware `throttle`:

```php
// routes/api.php
Route::prefix('portfolio')->group(function () {
    Route::get('/profile', [PortfolioController::class, 'profile']);
    Route::get('/skills', [PortfolioController::class, 'skills']);
    Route::get('/projects', [PortfolioController::class, 'projects']);
    
    // Maksimal 5 kali pengiriman pesan per menit per alamat IP
    Route::post('/messages', [PortfolioController::class, 'storeMessage'])
        ->middleware('throttle:5,1');
});
```

---

### 3.6 Implementasi Frontend: Integrasi Fetch API & Debounce Search
Pada berkas `public/js/app.js`, fungsi `fetchProjects()` melakukan pemanggilan asinkron dan merender kartu proyek ke dalam CSS Grid Tailwind secara dinamis:

```javascript
// public/js/app.js
async function loadPortfolioProjects() {
    const container = document.getElementById('project-grid-container');
    container.innerHTML = '<div class="col-span-3 text-center py-12"><div class="animate-spin inline-block w-8 h-8 border-4 border-indigo-600 rounded-full border-t-transparent"></div></div>';

    try {
        const response = await fetch('/api/portfolio/projects');
        const result = await response.json();
        
        if (result.status === 'success') {
            container.innerHTML = result.data.map(project => `
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col">
                    <img src="${project.thumbnail_url}" alt="${project.title}" class="h-48 w-full object-cover">
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">${project.title}</h3>
                            <p class="text-gray-600 text-sm mb-4">${project.summary}</p>
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                ${project.skills.map(s => `<span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 text-xs rounded-full font-medium">${s.name}</span>`).join('')}
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <a href="${project.demo_url}" target="_blank" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Live Demo ↗</a>
                            <a href="${project.repo_url}" target="_blank" class="text-sm font-semibold text-gray-500 hover:text-gray-700">GitHub ↗</a>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    } catch (error) {
        container.innerHTML = '<p class="text-red-500 text-center col-span-3">Gagal memuat galeri proyek.</p>';
    }
}
```

---

# BAB IV: HASIL PENGUJIAN DAN EVALUASI SISTEM

### 4.1 Lingkungan Pengujian & Data Uji
Pengujian dilakukan untuk membuktikan kesesuaian antara spesifikasi fungsional dan perilaku nyata sistem. Pengujian dieksekusi pada dua lingkungan:
1. **Lingkungan Lokal:** Menggunakan server internal Laravel (`http://127.0.0.1:8000`) dan aplikasi Postman.
2. **Lingkungan Live Staging:** Mengakses URL produksi online pada peramban Google Chrome versi desktop dan simulasi smartphone *iPhone SE (375 px)*.

---

### 4.2 Hasil Pengujian Fungsional (Black Box Testing) + Tangkapan Layar
Pengujian fungsional dieksekusi menggunakan metode *Black Box Testing* untuk menguji seluruh skenario kasus positif (*Happy Path*) dan kasus negatif (*Unhappy Path*):

**Tabel 4.1: Matriks Hasil Pengujian Fungsional Black Box Testing**
| No | Modul / Skenario Uji | Aksi Pengujian yang Dijalankan | Data Masukan (Input) | Hasil yang Diharapkan (*Expected Result*) | Hasil Nyata (*Actual Result*) | Status | Rujukan Bukti Gambar |
|:--:|:---|:---|:---|:---|:---|:---:|:---|
| **1** | **GET Profil Publik** | Mengirimkan request GET ke endpoint profil di Postman | None (Header `Accept: application/json`) | Status 200 OK, JSON memuat nama, bio, dan tautan sosial media | Respon 200 OK, data JSON lengkap | 🟢 Lolos | **Gambar 4.1** |
| **2** | **GET Galeri Proyek** | Mengirimkan request GET ke endpoint proyek di Postman | None | Status 200 OK, setiap objek proyek memuat array relasi `skills` | Respon 200 OK, relasi skill ter-load | 🟢 Lolos | **Gambar 4.2** |
| **3** | **POST Pesan Valid** | Mengirimkan formulir kontak dengan data lengkap dan format benar | Nama: "Budi Santoso", Email: "budi@gmail.com", Subjek: "Tawaran Proyek Web", Pesan: "Halo saya tertarik merekrut Anda." | Status 201 Created, pesan sukses tersimpan, data masuk ke basis data | Respon 201 Created, rekor baru masuk tabel `messages` | 🟢 Lolos | **Gambar 4.3** |
| **4** | **POST Pesan Kosong** | Mengirimkan formulir kontak dengan seluruh field dibiarkan kosong | Body JSON kosong `{}` | Status 422 Unprocessable Content, memuat array pesan kesalahan per field | Respon 422, pesan error Indonesia muncul | 🟢 Lolos | **Gambar 4.4** |
| **5** | **POST Email Salah** | Mengisi email tanpa tanda `@` dan domain | Email: `budi_bukan_email` | Status 422, pesan spesifik: *"Format alamat email tidak valid"* | Respon 422 dengan pesan email invalid | 🟢 Lolos | **Gambar 4.5** |
| **6** | **Proteksi Spam Throttle**| Menembak endpoint POST pesan sebanyak 6 kali berturut-turut dalam 10 detik | Data formulir valid | Request ke-6 ditolak dengan kode **HTTP 429 Too Many Requests** | Request ke-6 ditolak status 429 | 🟢 Lolos | **Gambar 4.6** |
| **7** | **Rendering DOM Dinamis**| Membuka beranda website portofolio di Google Chrome | Buka URL `/` | Komponen kartu proyek ter-render rapi dari data API tanpa reload | Kartu proyek muncul otomatis via Fetch | 🟢 Lolos | **Gambar 4.7** |

```
+=============================================================================+
|                      CONTOH TANGKAPAN LAYAR BUKTI BAB IV                    |
+=============================================================================+
```

![Tangkapan Layar Postman Respon 200 OK Endpoint Proyek](https://placehold.co/600x250?text=Bukti+Postman+GET+Projects+Status+200+OK)  
*Gambar 4.2: Bukti Pengujian Postman GET /api/portfolio/projects Menampilkan Objek Proyek Beserta Relasi Skill.*

<br>

![Tangkapan Layar Postman Respon 422 Validasi Pesan Kosong](https://placehold.co/600x250?text=Bukti+Postman+POST+Messages+Status+422+Unprocessable)  
*Gambar 4.4: Bukti Pengujian Postman Kasus Negatif Menolak Input Kosong dengan Status HTTP 422.*

---

### 4.3 Hasil Pengujian Penerimaan Pengguna (User Acceptance Testing / UAT)
Pengujian UAT dilakukan secara independen oleh pengguna luar (rekan mahasiswa sejawat) untuk menilai kenyamanan dan kelayakan sistem dari sudut pandang pengguna akhir:

**Tabel 4.2: Formulir Hasil User Acceptance Testing (UAT)**
* **Nama Penguji (Peer Reviewer)** : Rian Hidayat (NPM: 2310010042)  
* **Tanggal Pengujian** : 19 November 2026  
* **Objek Pengujian** : Website Portofolio Ahmad Dani (URL Live Staging)

| No | Skenario Aktivitas Pengguna | Respon Sistem yang Diamati Penguji | Status Kelayakan | Komentar / Masukan Penguji |
|:--:|:---|:---|:---:|:---|
| 1 | Membuka beranda website di smartphone | Tata letak rapi, navigasi responsif, tidak ada elemen kepotong | 🟢 Diterima | Tampilan bersih dan mudah dibaca di layar HP. |
| 2 | Menavigasi ke bagian Galeri Proyek | Kartu proyek memuat gambar yang jelas beserta tag skill | 🟢 Diterima | Tautan demo live dan repo GitHub berfungsi saat diklik. |
| 3 | Menguji tombol formulir kontak kosong | Muncul peringatan teks merah di bawah input yang kosong | 🟢 Diterima | Sangat informatif, pengguna tahu kolom mana yang keliru. |
| 4 | Mengirimkan pesan kontak yang valid | Tombol memunculkan animasi loading lalu muncul toast hijau sukses | 🟢 Diterima | Efek loading memberi kepastian bahwa data sedang diproses. |

---

### 4.4 Pengujian Kinerja & Responsivitas (Google Lighthouse & Audit Mobile)
Audit kinerja dilakukan menggunakan alat analitik resmi **Google Lighthouse** pada peramban Chrome:

![Hasil Audit Google Lighthouse](https://placehold.co/600x200?text=Lighthouse+Score:+Performance+98+|+Accessibility+100+|+SEO+100)  
*Gambar 4.8: Hasil Audit Kinerja Google Lighthouse Menunjukkan Skor Sangat Memuaskan.*

**Tabel 4.3: Rangkuman Skor Audit Google Lighthouse**
| Kategori Metrik | Skor Capaian (0–100) | Keterangan Evaluasi |
|:---|:---:|:---|
| **Performance** | **96 / 100** | Waktu *First Contentful Paint (FCP)* sebesar 0.8 detik (sangat cepat). |
| **Accessibility** | **100 / 100** | Kontras warna teks dan elemen ramah bagi pembaca disabilitas netra. |
| **Best Practices**| **100 / 100** | Menggunakan HTTPS, bebas celah keamanan console, dan rasio gambar sesuai. |
| **SEO** | **100 / 100** | Tag meta semantik HTML5, judul dokumen, dan deskripsi terindeks optimal. |

---

### 4.5 Pengujian Aspek Keamanan Sistem
1. **Uji Kebocoran File `.env`:**  
   Penguji mencoba membuka URL `http://127.0.0.1:8000/.env` pada peramban. Web server berhasil menolak akses dengan mengembalikan respon **`404 Not Found`**, sehingga kredensial basis data aman dari intipan publik.
2. **Uji Sanitasi Anti-XSS:**  
   Penguji mengirimkan skrip berbahaya `<script>alert('hack')</script>` pada kolom nama pengirim. Sistem menerapkan helper `strip_tags()` sehingga teks yang tersimpan di basis data menjadi teks polos murni tanpa tag script yang dapat dieksekusi peramban.

---

# BAB V: PENUTUP

### 5.1 Kesimpulan Capaian Proyek
Berdasarkan seluruh tahapan perancangan, implementasi kode program, dan serangkaian pengujian yang telah dieksekusi, dapat disimpulkan bahwa:
1. Website Portofolio Mahasiswa Modern telah berhasil dibangun secara utuh berbasis arsitektur full-stack yang memisahkan frontend (Tailwind CSS via Vite) dengan backend (Laravel 11 RESTful API).
2. Perancangan basis data relasional 7 tabel memenuhi bentuk normal ketiga (3NF) dengan relasi pivot *Many-to-Many* (`project_skill`) yang berfungsi optimal dan terjaga integritas referensialnya melalui aturan *Cascade on Delete*.
3. Layanan RESTful API berhasil mengimplementasikan standar komunikasi industri dengan format respon JSON terbungkus amplop (*envelope structure*) dan penanganan kode status HTTP yang tepat (`200 OK`, `201 Created`, dan `422 Unprocessable Content`).
4. Masalah performa klasik *N+1 Query Problem* berhasil dimitigasi secara tuntas menggunakan teknik *Eager Loading* (`with()`), sehingga jumlah kueri basis data berhasil dipangkas signifikan dari 1 + N kueri menjadi hanya 2 kueri SQL cepat.
5. Seluruh skenario pengujian fungsional *Black Box Testing* (100% Lolos), audit *Google Lighthouse* (Skor Performa 96/100), dan *User Acceptance Testing* membuktikan bahwa aplikasi siap dipublikasikan dan layak digunakan sebagai representasi portofolio profesional mahasiswa.

---

### 5.2 Kendala Teknis yang Dihadapi & Solusinya
Dalam proses pengerjaan praktikum ini, terdapat beberapa kendala teknis yang dihadapi dan berhasil diatasi:
1. **Kendala 1 (CORS Policy Blocked):**  
   * *Masalah:* Saat frontend mencoba memanggil endpoint API melalui port berbeda, peramban memunculkan error *"Blocked by CORS policy: No 'Access-Control-Allow-Origin' header is present"*.  
   * *Solusi:* Membuka berkas konfigurasi `config/cors.php` di Laravel dan mengizinkan origin alamat port frontend pada array `allowed_origins`.
2. **Kendala 2 (Error 422 Dialihkan ke Tampilan HTML):**  
   * *Masalah:* Ketika validasi FormRequest gagal, Laravel secara default mencoba mengarahkan (*redirect 302*) ke halaman web biasa bukannya mengembalikan JSON.  
   * *Solusi:* Mengirimkan header wajib `Accept: application/json` pada request Fetch API di JavaScript dan meng-override method `failedValidation()` pada kelas `StoreMessageRequest`.

---

### 5.3 Saran Pengembangan Sistem Lanjutan
Untuk pengembangan portofolio ini pada versi-versi selanjutnya, disarankan:
1. **Penambahan Panel Autentikasi Admin:** Membangun dashboard manajemen admin berbasis token Sanctum untuk mempermudah penambahan data proyek baru langsung dari antarmuka web tanpa harus melalui seeder atau database GUI.
2. **Integrasi Layanan Cloud Storage Eksternal:** Mengintegrasikan upload gambar thumbnail proyek ke penyimpanan awan pihak ketiga (seperti Cloudinary atau AWS S3) agar berkas media tidak membebani kapasitas hosting web server.
3. **Penyediaan Fitur Multi-Bahasa (i18n):** Menyediakan tombol pengubah bahasa (Bahasa Indonesia dan Bahasa Inggris) pada antarmuka web untuk memperluas jangkauan ke recruiter internasional.

---

# DAFTAR PUSTAKA

1. **Duniailkom.** (2024). *Tutorial Belajar Database MySQL: Normalisasi Basis Data 1NF, 2NF, dan 3NF*. Diakses dari: https://www.duniailkom.com/tutorial-mysql-normalisasi-tabel-database/
2. **Laravel LLC.** (2024). *Laravel Documentation: Eloquent Relationships & API Resources*. Diakses dari: https://laravel.com/docs/11.x/eloquent-relationships
3. **Petani Kode.** (2023). *Belajar Git & GitHub Lengkap untuk Pemula*. Diakses dari: https://www.petanikode.com/git-untuk-pemula/
4. **SantriKoding.** (2024). *Tutorial Lengkap RESTful API Laravel 11 dan Validasi Form Request*. Diakses dari: https://santrikoding.com/tutorial-laravel-11-rest-api
5. **Tailwind Labs Inc.** (2024). *Tailwind CSS: Utility-First Fundamentals and Responsive Design Documentation*. Diakses dari: https://tailwindcss.com/docs/responsive-design
6. **Web Programming UNPAS (WPU - Galih, Sandhika).** (2023). *Seri Tutorial Laravel dan Tailwind CSS Bahasa Indonesia*. YouTube Channel Web Programming UNPAS.

---

# LAMPIRAN WAJIB

### Lampiran 1: Tautan Repositori GitHub & URL Live Deployment
* **Tautan Repositori GitHub (Public):**  
  `https://github.com/ahmaddani/pweb2-portfolio-fullstack`
* **Tautan Branch Tugas:**  
  `https://github.com/ahmaddani/pweb2-portfolio-fullstack/tree/Lat-5b_RestAPI_POST`
* **Tautan Website Live Deployment (Staging):**  
  `https://ahmaddani-portfolio.vercel.app`

---

### Lampiran 2: Dokumentasi Postman Collection Export
Koleksi pengujian API lengkap telah diekspor ke dalam format Postman v2.1 dan disimpan pada berkas `postman_collection.json` di root repositori proyek:

```json
{
  "info": {
    "name": "Portfolio Web API Collection",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Profile - GET Bio",
      "request": {
        "method": "GET",
        "header": [{ "key": "Accept", "value": "application/json" }],
        "url": "{{base_url}}/api/portfolio/profile"
      }
    },
    {
      "name": "Projects - GET List with Skills",
      "request": {
        "method": "GET",
        "header": [{ "key": "Accept", "value": "application/json" }],
        "url": "{{base_url}}/api/portfolio/projects"
      }
    },
    {
      "name": "Messages - POST Contact Form (Happy Path)",
      "request": {
        "method": "POST",
        "header": [
          { "key": "Accept", "value": "application/json" },
          { "key": "Content-Type", "value": "application/json" }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"sender_name\": \"Budi Santoso\",\n  \"sender_email\": \"budi@gmail.com\",\n  \"subject\": \"Tawaran Proyek\",\n  \"message_body\": \"Halo, saya tertarik dengan portofolio Anda.\"\n}"
        },
        "url": "{{base_url}}/api/portfolio/messages"
      }
    }
  ]
}
```

---

### Lampiran 3: Log Riwayat Commit Git (Bukti Forensik Pengerjaan Mandiri)
Tangkapan log riwayat commit Git membuktikan keaslian pengerjaan berkesinambungan:

```text
7c2a1f0 (HEAD -> Lat-5b_RestAPI_POST, origin/Lat-5b_RestAPI_POST) feat: validasi StoreMessageRequest dan respon HTTP 201
4b9e2d1 feat: implementasi PortfolioController endpoint GET profile, skills, projects
9a1f8c4 feat: migrasi 7 tabel basis data portofolio dan seeder data realistis Faker
2e8d3b7 feat: konfigurasi lingkungan Laravel 11 dan koneksi basis data MySQL
d4c1b9a feat: antarmuka landing page responsif Tailwind CSS via Vite build engine
e1f0a2b chore: initial commit setup repositori dan konfigurasi .gitignore
```
