# Bukti Screenshot dan Pengujian

> **Penting:** Modul meminta bukti dari website live. URL deployment belum tersedia, jadi screenshot localhost di bawah hanya pratinjau pengembangan dan belum memenuhi bukti live. Jangan menandai checklist deployment/UAT selesai berdasarkan bukti lokal.

| File | Isi | Status |
|---|---|---|
| `screenshots/01_beranda_desktop.png` | Pratinjau beranda dari audit desktop 1440 × 900 (thumbnail 500 × 312) | Pratinjau lokal |
| `screenshots/02_tampilan_mobile.png` | Beranda, viewport mobile 375 × 812 | Pratinjau lokal |
| `screenshots/03_login_validasi.png` | Validasi login | Belum direkam |
| `screenshots/04_dashboard_admin.png` | Dashboard admin | Belum direkam |
| `screenshots/05_form_crud.png` | Form CRUD | Belum direkam |
| `screenshots/06_fitur_utama.png` | Fitur utama | Belum direkam |
| `screenshots/07_rest_api_postman.png` | REST API di Postman | Belum direkam |
| `screenshots/08_api_eksternal.png` | Integrasi API eksternal | Belum direkam |
| `screenshots/09_uat_silang.png` | UAT kelompok mitra | Menunggu penguji independen |
| `screenshots/10_lighthouse.png` | Hasil Lighthouse website live | Belum direkam |

## Audit lokal sementara

Audit dijalankan pada `http://127.0.0.1:8000/` tanggal 15 Desember 2026. Hasil ini **bukan** audit website produksi:

| Viewport | Performance | Accessibility | Hasil |
|---|---:|---:|---|
| Mobile 375 × 812 | 89 | 98 | Memenuhi ambang skor modul (70 / 80), lokal saja |
| Desktop 1440 × 900 | 100 | 94 | Memenuhi ambang skor modul (70 / 80), lokal saja |

Laporan JSON: [`lighthouse-local-mobile.json`](./lighthouse-local-mobile.json) dan [`lighthouse-local-desktop.json`](./lighthouse-local-desktop.json).

Pemeriksaan responsif lokal pada 375 px tidak menemukan scrollbar horizontal; tombol promo juga sudah tidak bertumpuk dengan deskripsinya. Akses `http://127.0.0.1:8000/.env` mengembalikan HTTP 404. Kedua hasil tersebut hanya berlaku untuk lingkungan lokal.

Screenshot hanya boleh dianggap bukti final setelah diambil dari URL HTTPS live yang valid. UAT silang harus diisi dan divalidasi oleh kelompok mitra; hasil atau tanda tangan tidak boleh direkayasa.
