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
