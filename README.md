# Sistem Informasi Kearsipan — BRMP Agroklimat

Aplikasi web pengelolaan arsip dinamis hingga tahap usulan serah/musnah dan arsip akhir (serah/musnah) untuk **BRMP Agroklimat**.

> **Status Proyek Saat Ini: Tahap Frontend Selesai (Siap Integrasi Backend)**
>
> Seluruh antarmuka pengguna (UI/UX), alur navigasi, validasi formulir, komponen tabel/filter/ekspor, serta simulasi interaksi antar-tahap arsip telah dibangun di sisi **frontend** (Blade + CSS + JavaScript) dengan simulasi penyimpanan sementara berbasis **PHP Session** pada beberapa controller. **Belum terdapat implementasi database, tabel migrasi arsip, model Eloquent arsip, autentikasi server, maupun ekspor berkas server-side.**

---

## Daftar Isi

1. [Ringkasan untuk Pemegang Kebutuhan (Admin Arsip)](#1-ringkasan-untuk-pemegang-kebutuhan-admin-arsip)
2. [Alur Siklus Hidup Arsip](#2-alur-siklus-hidup-arsip)
3. [Fitur Frontend yang Sudah Selesai](#3-fitur-frontend-yang-sudah-selesai)
4. [Arsitektur & Struktur File (Panduan Programmer)](#4-arsitektur--struktur-file-panduan-programmer)
5. [Pemetaan Route & Controller Saat Ini](#5-pemetaan-route--controller-saat-ini)
6. [Roadmap Pekerjaan Backend Selanjutnya](#6-roadmap-pekerjaan-backend-selanjutnya)
7. [Cara Menjalankan Proyek Secara Lokal](#7-cara-menjalankan-proyek-secara-lokal)

---

## 1. Ringkasan untuk Pemegang Kebutuhan (Admin Arsip)

Dokumentasi ini disiapkan sebagai pegangan serah terima untuk menjelaskan apa saja yang telah selesai dikerjakan pada tampilan sistem, bagaimana alur kerja arsip berjalan di layar, serta bagian apa yang perlu dilanjutkan oleh programmer backend.

### Yang Sudah Bisa Digunakan Secara Tampilan (Frontend)
- **Halaman Login** dengan form username & password (belum terhubung ke akun database; saat submit langsung menuju Dashboard).
- **Dashboard Utama** berisi 9 menu navigasi cepat (Input Data Arsip, Input Data JRA, Input Kode Klasifikasi, Arsip Aktif, Arsip Inaktif, Usul Serah, Usul Musnah, Arsip Serah, dan Arsip Musnah) serta tanggal & jam real-time.
- **Navigasi & Utilitas Global**:
  - Sidebar biru dengan tombol buka/tutup (ikon garis tiga di topbar) dan tombol Logout.
  - Topbar dengan tombol **Notifikasi** (menampilkan *"Belum ada notifikasi"*) dan menu **Profil Admin** berisi ringkasan identitas + pintasan **Logout**.
- **Master Data & Input Data Arsip**:
  - Kelola **Kode Klasifikasi** (tambah, edit, hapus dengan konfirmasi, serta pencarian data).
  - Kelola **Jadwal Retensi Arsip / JRA** (tambah, edit, hapus dengan konfirmasi, pencarian, serta filter Keterangan Akhir).
  - Formulir **Input Data Arsip** terstruktur dengan **Daftar Berkas** (maksimal 1 berkas yang mengisi judul arsip otomatis), **Daftar Isi Berkas** (multi-item dengan paginasi 5 item/halaman), rekomendasi **Kode Klasifikasi** & **JRA**, kolom **Keterangan Akhir** (`Permanen`, `Musnah`, `Dinilai Kembali`, `Lainnya` + input tambahan dinamis), serta perhitungan otomatis masa aktif terhadap tanggal hari ini.
- **Manajemen Daftar & Perpindahan Tahap Arsip**:
  - **Arsip Aktif** & **Arsip Inaktif**: kartu ringkasan statistik, pencarian kata kunci, tombol **Filter** (`Tahun`, `Status`, `Keterangan Akhir`), pilihan **Export** (Excel `.xlsx` / PDF `.pdf`), mode **Pindahkan Massal** dengan checkbox kiri, serta aksi satuan (`Edit`, `Pindahkan`, `Hapus`, `Detail`).
  - **Usul Serah** & **Usul Musnah**: tabel khusus tanpa kolom masa simpan/status aktif, mendukung **Filter**, **Export**, **Pindahkan Massal**, serta pemindahan ke tahap final (**Arsip Serah** / **Arsip Musnah**).
  - **Arsip Serah** & **Arsip Musnah**: tahap akhir arsip (tanpa tombol pemindahan lagi), dilengkapi kolom **Keterangan**, pencarian, **Filter Tahun**, **Export**, **Detail**, dan **Hapus**.

---

## 2. Alur Siklus Hidup Arsip

```mermaid
flowchart LR
    A["Input Data Arsip"] -->|"Masa aktif masih berjalan"| B["Arsip Aktif"]
    A -->|"Kurun waktu + masa aktif sudah berakhir hari ini"| C["Arsip Inaktif"]
    B -->|"Pindahkan (Satuan / Massal)"| C
    C -->|"Keterangan Akhir: Permanen"| D["Usul Serah"]
    C -->|"Keterangan Akhir: Musnah"| E["Usul Musnah"]
    C -->|"Dinilai Kembali / Lainnya (Admin memilih)"| D
    C -->|"Dinilai Kembali / Lainnya (Admin memilih)"| E
    D -->|"Pindahkan (Satuan / Massal)"| F["Arsip Serah (Final)"]
    E -->|"Pindahkan (Satuan / Massal)"| G["Arsip Musnah (Final)"]
```

### Aturan Bisnis yang Sudah Diterapkan di Frontend
1. **Input Data Arsip (`resources/views/arsip/create.blade.php`)**:
   - Kolom wajib ditandai dengan bintang merah (`*`): `2. Unit Kerja`, `3. Kode Klasifikasi`, `4. Judul Arsip` (diisi otomatis dari satu-satunya baris pada tab **Daftar Berkas**), serta `Nama Berkas` dan `Judul Isi Berkas` pada modal masing-masing.
   - Validasi kolom kosong menggunakan validasi bawaan browser (*"Please fill out this field."*).
   - Menambah/mengubah item di **Daftar Berkas** dan **Daftar Isi Berkas** tidak memunculkan popup alert; seluruh aksi **Hapus** selalu memunculkan dialog konfirmasi dan notifikasi berhasil.
   - Jika `Kurun Waktu` + `Masa Simpan Aktif` saat diinput terhitung sudah melewati tanggal hari ini, sistem langsung menampilkan pratinjau peringatan dan mengarahkan simulasi data ke **Arsip Inaktif** lengkap dengan sisa waktu inaktifnya.
2. **Arsip Aktif → Arsip Inaktif**:
   - Pemindahan dilakukan lewat menu baris (`...` → `Pindahkan`) atau tombol **Pindahkan Massal** → memilih baris → **Pindahkan (N)** → modal konfirmasi tujuan `Arsip Inaktif` (dengan kolom opsional `Catatan Lokasi Baru`).
3. **Arsip Inaktif → Usul Serah / Usul Musnah**:
   - Tabel menampilkan kolom **Masa Simpan Inaktif** dan **Sisa Waktu**.
   - Modal **Pindahkan Arsip Inaktif** menerapkan pembatasan otomatis berdasarkan **Keterangan Akhir**:
     - `Permanen`: hanya bisa dipindahkan ke **Usul Serah** (`Usul Musnah` dinonaktifkan).
     - `Musnah`: hanya bisa dipindahkan ke **Usul Musnah** (`Usul Serah` dinonaktifkan).
     - `Dinilai Kembali` / `Lainnya`: kedua tujuan aktif sehingga admin dapat memilih **Usul Serah** atau **Usul Musnah**.
     - Pilihan massal yang mencampur `Permanen` dan `Musnah` diblokir dengan peringatan.
4. **Usul Serah / Usul Musnah → Arsip Serah / Arsip Musnah**:
   - Tidak lagi menampilkan kolom `Masa Simpan Aktif`, `Sisa Aktif`, maupun `Status`, dan kolom tanggal berlabel `Tanggal Usul Serah` / `Tanggal Usul Musnah`.
   - Modal pemindahan menyertakan kolom `Keterangan (opsional)` yang boleh dikosongkan.
5. **Arsip Serah & Arsip Musnah (Tahap Akhir)**:
   - Menampilkan kolom `Keterangan` di sebelah kiri `Aksi`, tanpa kolom `Keterangan Akhir` di tabel depan (tetap tersedia di halaman detail), dan tanpa tombol **Pindahkan** maupun **Pindahkan Massal**.

---

## 3. Fitur Frontend yang Sudah Selesai

| Area | Fitur | Keterangan Status |
|---|---|---|
| Autentikasi | Halaman Login (`auth/login.blade.php`) | UI selesai (validasi HTML5 + redirect JS, belum cek database) |
| Layout Global | Sidebar toggle, Topbar Notifikasi, Profil Admin + Logout, Popup Dialog terpusat | UI & JS selesai |
| Design System | Mini Design System kustom di `public/css/app.css` | Konsisten di seluruh halaman |
| Master Data | Input & Daftar JRA, Input & Daftar Kode Klasifikasi (Edit/Hapus/Search/Filter) | Simulasi berbasis PHP Session |
| Input Arsip | Formulir arsip, Daftar Berkas (max 1), Daftar Isi Berkas (paginasi 5/hal), Lookup JRA & Klasifikasi | Validasi native + simulasi PHP Session |
| Daftar Arsip | Arsip Aktif, Arsip Inaktif, Usul Serah, Usul Musnah, Arsip Serah, Arsip Musnah | Filter, Search, Pindahkan Massal (JS DOM), Export dropdown (konfirmasi UI), Detail |
| Detail Arsip | Halaman Detail Arsip Aktif & Detail Inaktif/Usulan/Final beserta Daftar Isi Berkas | Aktif via Session; Inaktif/Workflow via query param & JS DOM |

---

## 4. Arsitektur & Struktur File (Panduan Programmer)

- **Teknologi**: PHP `^8.3`, Laravel `^13.17`, Blade Templates, Vanilla JavaScript, Custom CSS (`public/css/app.css` — tanpa Tailwind/Vite runtime dependency).
- **Testing & Linting**: PHPUnit `^12.5.12`, Laravel Pint `^1.27`.

### Direktori Utama
- **`resources/views/layouts/app.blade.php`**
  Layout induk untuk halaman terautentikasi: menyertakan CSS utama, favicon BRMP, script pemulihan status sidebar (`localStorage`), dialog konfirmasi/sukses global (`window.AppDialog`), pengatur dropdown mengambang (`position: fixed` untuk menu aksi baris, export, notifikasi, dan profil), ticker jam `#liveClock`, serta helper filter tabel terpusat `window.setupTableFilter(...)`.
- **`resources/views/partials/`**
  - `sidebar.blade.php`: Navigasi utama & input data serta tombol Logout bawah.
  - `topbar.blade.php`: Tombol buka/tutup sidebar, popover Notifikasi, dan dropdown Profil Admin + Logout.
  - `nav-icon.blade.php`: Registri ikon terpadu agar ikon di sidebar, dashboard, dan header halaman identik 1-ke-1.
  - `export-dropdown.blade.php`: Komponen tombol Export (Excel `.xlsx` & PDF `.pdf`).
  - `table-filter-bar.blade.php`: Komponen filter bar (`Tahun`, `Status`, `Keterangan Akhir`, dan `Reset Filter`).
- **`resources/views/arsip/`**
  - `create.blade.php`: Input Data Arsip.
  - `aktif.blade.php` & `show.blade.php`: Daftar & Detail Arsip Aktif.
  - `inaktif.blade.php` & `inaktif-show.blade.php`: Daftar Arsip Inaktif & Detail dinamis untuk Arsip Inaktif / Usulan / Serah / Musnah.
  - `usul-serah.blade.php`, `usul-musnah.blade.php`, `arsip-serah.blade.php`, `arsip-musnah.blade.php`, dan `partials/workflow-list.blade.php`: Daftar tahap usulan dan final.
- **`resources/views/jra/create.blade.php`** & **`resources/views/klasifikasi/create.blade.php`**: Master data JRA dan Kode Klasifikasi.
- **`public/css/app.css`**: Seluruh stylesheet aplikasi (variabel warna `--color-brand`, layout split, tabel, modal, dialog, auth, dan responsif).
- **`public/assets/`**: Seluruh aset SVG/gambar (`page1/`, `input-data/`, `archive-lists/`, `archive-workflow/`, `auth/login-bg.jpg`).

---

## 5. Pemetaan Route & Controller Saat Ini

Seluruh route didefinisikan di `routes/web.php`:

| Method & URI | Route Name | Target Saat Ini | Catatan Teknis |
|---|---|---|---|
| `GET /` | `dashboard` | `view('dashboard')` | Halaman utama dashboard |
| `GET /login` | `login` | `view('auth.login')` | Belum ada `POST /login` atau middleware `auth` |
| `GET /arsip-aktif` | `arsip.aktif` | `ArsipController@indexAktif` | Membaca PHP Session `arsip_records` |
| `GET /arsip-inaktif` | `arsip.inaktif` | `ArsipController@indexInaktif` | Membaca PHP Session `arsip_inaktif_records` |
| `GET /arsip-inaktif/detail` | `arsip.inaktif.show` | `view('arsip.inaktif-show')` | Menggunakan parameter query / data contoh |
| `GET /arsip-detail` | `arsip.detail` | `view('arsip.inaktif-show')` | Dipakai tabel Usul Serah/Musnah & Arsip Serah/Musnah |
| `GET /usul-serah` | `arsip.usul-serah` | `view('arsip.usul-serah')` | Data contoh statis di Blade |
| `GET /usul-musnah` | `arsip.usul-musnah` | `view('arsip.usul-musnah')` | Data contoh statis di Blade |
| `GET /arsip-serah` | `arsip.serah` | `view('arsip.arsip-serah')` | Data contoh statis di Blade |
| `GET /arsip-musnah` | `arsip.musnah` | `view('arsip.arsip-musnah')` | Data contoh statis di Blade |
| `GET /arsip/input` | `arsip.create` | `ArsipController@create` | Mengambil JRA & Klasifikasi dari Session |
| `POST /arsip/input` | `arsip.store` | `ArsipController@store` | Menyimpan ke Session + menghitung retensi kurun waktu |
| `GET /arsip/{id}` | `arsip.show` | `ArsipController@show` | Detail arsip aktif dari Session |
| `DELETE /arsip/{id}` | `arsip.destroy` | `ArsipController@destroy` | Menghapus arsip aktif dari Session |
| `POST /arsip/{id}/isi-berkas` | `arsip.isi.store` | `ArsipController@storeIsiBerkas` | Tambah/edit isi berkas di Session |
| `DELETE /arsip/{id}/isi-berkas/{itemIndex}` | `arsip.isi.destroy` | `ArsipController@destroyIsiBerkas` | Hapus isi berkas di Session |
| `GET/POST/DELETE /jra/input...` | `jra.*` | `JraController` | CRUD JRA di Session `jra_records` |
| `GET/POST/DELETE /kode-klasifikasi/input...` | `klasifikasi.*` | `KlasifikasiController` | CRUD Klasifikasi di Session `klasifikasi_records` |

---

## 6. Roadmap Pekerjaan Backend Selanjutnya

Untuk melanjutkan ke sistem produksi penuh, langkah-langkah yang perlu dikerjakan tim backend:

### A. Rancangan Skema Database (Rekomendasi Relasi)

```mermaid
erDiagram
    users ||--o{ archives : creates
    kode_klasifikasi ||--o{ archives : classifies
    jra ||--o{ archives : governs
    archives ||--|| archive_files : has_one
    archive_files ||--o{ archive_file_items : contains
    archives ||--o{ archive_stage_logs : tracks

    kode_klasifikasi {
        bigint id PK
        string kode
        string nama
        text uraian
    }
    jra {
        bigint id PK
        string kode_jra
        string jenis_arsip
        int masa_aktif
        int masa_inaktif
        string keterangan_akhir
    }
    archives {
        bigint id PK
        string nomor_arsip
        string unit_kerja
        bigint klasifikasi_id FK
        bigint jra_id FK
        string judul_arsip
        int kurun_waktu_awal
        int kurun_waktu_akhir
        string tingkat_perkembangan
        string media_arsip
        string kondisi
        int jumlah
        string satuan
        string lokasi_simpan
        int masa_simpan_aktif
        int masa_simpan_inaktif
        string keterangan_akhir
        string keterangan_akhir_lainnya
        string tahap_status
        string status_simpan
        timestamp moved_to_inaktif_at
    }
    archive_files {
        bigint id PK
        bigint archive_id FK
        string no_berkas
        string nama_berkas
        date tanggal
    }
    archive_file_items {
        bigint id PK
        bigint archive_file_id FK
        string no_item
        string judul_isi_berkas
        int jumlah_item
        date tanggal
    }
```

### B. Checklist Implementasi Backend
1. **Autentikasi & Otorisasi**:
   - Tambahkan endpoint `POST /login` & `POST /logout` (saat ini tombol Logout masih berupa link `GET /login`).
   - Pasang middleware `auth` pada seluruh route aplikasi (kecuali login).
2. **Migrasi & Model Eloquent**:
   - Buat migrasi untuk tabel `kode_klasifikasi`, `jra`, `archives`, `archive_files` (1 arsip = 1 berkas), `archive_file_items`, dan log perpindahan tahap (`archive_stage_logs`).
   - Ganti `SESSION_KEY` di `ArsipController`, `JraController`, dan `KlasifikasiController` menjadi query Eloquent dan validasi FormRequest.
   - Pastikan nilai `daftar_berkas` dan `daftar_isi_berkas` (JSON hidden input di `arsip/create.blade.php`) diparsing dan divalidasi di server saat `POST /arsip/input`.
3. **Alur Perpindahan Tahap Server-Side**:
   - Buat endpoint `POST` untuk memindahkan arsip secara satuan maupun massal (`Aktif → Inaktif`, `Inaktif → Usul Serah / Usul Musnah`, `Usul Serah → Arsip Serah`, `Usul Musnah → Arsip Musnah`) menggantikan penghapusan baris DOM sementara di JavaScript.
   - Validasi ulang aturan `Keterangan Akhir` di sisi server saat memindahkan dari `Arsip Inaktif` (`Permanen` hanya ke `Usul Serah`, `Musnah` hanya ke `Usul Musnah`, `Dinilai Kembali`/`Lainnya` boleh memilih).
   - Hitung ulang sisa masa simpan aktif & inaktif secara dinamis berdasarkan tanggal aktual atau scheduler harian Laravel.
4. **Export Excel & PDF Nyata**:
   - Sambungkan opsi dropdown **Export Excel (.xlsx)** dan **Export PDF (.pdf)** di `partials/export-dropdown.blade.php` ke route download server (misal menggunakan `maatwebsite/excel` dan `barryvdh/laravel-dompdf`), termasuk meneruskan parameter filter/search yang sedang aktif.
5. **Notifikasi Real-Time**:
   - Isi popover **Notifikasi** di `partials/topbar.blade.php` dengan daftar arsip yang mendekati masa berakhir (`≤ 30 Hari`) atau siap dipindahkan dari database.

---

## 7. Cara Menjalankan Proyek Secara Lokal

### Prasyarat
- PHP 8.3+
- Composer
- Laragon / server web lokal atau PHP built-in server

### Langkah Menjalankan
```bash
# 1. Install dependency PHP (jika belum ada folder vendor)
composer install

# 2. Salin konfigurasi environment dan generate key (jika belum ada .env)
cp .env.example .env
php artisan key:generate

# 3. Jalankan server pengembangan lokal
php artisan serve
```
Buka browser ke `http://127.0.0.1:8000` (atau `http://127.0.0.1:8000/login` untuk mulai dari layar login).

### Menjalankan Pengujian & Pengecekan Kode
```bash
# Jalankan seluruh Feature & Unit Tests
php artisan test

# Periksa standar format kode PHP (Laravel Pint)
php vendor/bin/pint --test
```
Cakupan pengujian berada di `tests/Feature/`:
- `ArsipInputViewTest.php`
- `ArsipDetailViewTest.php`
- `ArsipInaktifViewTest.php`
- `ArsipWorkflowViewTest.php`
- `LoginViewTest.php`
