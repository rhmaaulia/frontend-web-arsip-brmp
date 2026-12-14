# Sistem Informasi Kearsipan — BRMP Agroklimat

Aplikasi web pengelolaan arsip dinamis hingga tahap usulan serah/musnah dan arsip akhir (serah/musnah) untuk **BRMP Agroklimat**.

> **Status Proyek Saat Ini: Tahap Frontend Selesai (Siap Integrasi Backend)**
>
> Seluruh tampilan antarmuka (`Blade + CSS + JavaScript`), alur navigasi, validasi formulir, pencarian/filter, serta simulasi perpindahan tahap arsip sudah selesai dibuat. Penyimpanan data masih menggunakan **PHP Session** dan data contoh statis pada frontend. **Belum terdapat database permanen, autentikasi server, maupun ekspor file `.xlsx`/`.pdf` server-side.**

---

## Dokumentasi Serah Terima Proyek (Dibagi 2 Dokumen Sesuai Pembaca)

Agar **Admin Arsip** tidak perlu membaca istilah kode/database yang teknis, sedangkan **Programmer Backend** mendapatkan pedoman teknis yang langsung siap pakai, dokumentasi dibagi menjadi **2 dokumen terpisah**:

### 1. Dokumen 1 — Panduan Admin Arsip *(Khusus Admin Arsip)*
Berisi panduan penggunaan seluruh tampilan halaman (beserta screenshot), alur perjalanan arsip (1 user Admin Arsip tunggal & kode klasifikasi tetap), status fitur yang sudah jadi/belum tersedia, serta link repository GitHub untuk programmer berikutnya.
- **Versi Web / Markdown**: [docs/Panduan_Admin_Arsip.md](docs/Panduan_Admin_Arsip.md)
- **Versi PDF (Siap Cetak / Kirim)**: [docs/Panduan_Admin_Arsip_BRMP_Agroklimat.pdf](docs/Panduan_Admin_Arsip_BRMP_Agroklimat.pdf)

### 2. Dokumen 2 — Spesifikasi Sistem & Handoff Backend (SRS) *(Khusus Programmer Backend)*
Menjelaskan gambaran proyek, alur kerja sistem secara utuh dari awal sampai akhir (seperti SRS), status implementasi saat ini vs tugas backend, peta file & route, rincian input data, rancangan relasi database, checklist pekerjaan backend, dan panduan setup lokal.
- **Versi Web / Markdown**: [docs/Technical_Handoff_Backend.md](docs/Technical_Handoff_Backend.md)
- **Versi PDF (Siap Cetak / Kirim)**: [docs/Technical_Handoff_Backend_BRMP_Agroklimat.pdf](docs/Technical_Handoff_Backend_BRMP_Agroklimat.pdf)

---

## Ringkasan Cepat Proyek

- **Repository GitHub**: `https://github.com/rhmaaulia/frontend-web-arsip-brmp.git`
- **Branch Baseline Frontend**: `main` (commit `cb5ff03`)
- **Stack Teknologi**: PHP `^8.3`, Laravel `^13.17`, Custom Mini Design System (`public/css/app.css`)
- **Screenshot Halaman (12 Tampilan)**: Tersimpan di [docs/screenshots/](docs/screenshots)

### Menjalankan Secara Lokal & Pengujian
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve            # Buka http://127.0.0.1:8000/login
php artisan test             # Baseline saat ini: 25 passed (367 assertions)
php vendor/bin/pint --test   # Pemeriksaan gaya kode PHP
```
