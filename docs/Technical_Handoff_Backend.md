# Spesifikasi Sistem & Panduan Handoff Backend (SRS)
## Sistem Informasi Kearsipan — BRMP Agroklimat
*(Dokumen 2: Khusus untuk Programmer Backend)*

**Tanggal Dokumen:** 10 Desember 2026  
**Repository GitHub:** `https://github.com/rhmaaulia/frontend-web-arsip-brmp.git`  
**Branch Baseline Frontend:** `main` (commit `cb5ff03`)  
**Stack Teknologi:** PHP `^8.3`, Laravel `^13.17`, CSS Mandiri (`public/css/app.css`)

---

## Daftar Isi

1. [Ringkasan Proyek & Tujuan Sistem](#1-ringkasan-proyek--tujuan-sistem)
2. [Alur Kerja Sistem Secara Utuh (System Flow & Aturan Bisnis)](#2-alur-kerja-sistem-secara-utuh-system-flow--aturan-bisnis)
3. [Kebutuhan Fungsional & Status Kondisi Saat Ini](#3-kebutuhan-fungsional--status-kondisi-saat-ini)
4. [Struktur Proyek & Peta Halaman (`routes/web.php`)](#4-struktur-proyek--peta-halaman-routeswebphp)
5. [Penjelasan Data Input (Data Dictionary)](#5-penjelasan-data-input-data-dictionary)
6. [Rancangan Struktur Database & Hubungan Antar Tabel](#6-rancangan-struktur-database--hubungan-antar-tabel)
7. [Daftar Tugas Backend & Skenario Pengujian](#7-daftar-tugas-backend--skenario-pengujian)
8. [Setup Lokal, Pengaturan `.env`, & Masalah Umum](#8-setup-lokal-pengaturan-env--masalah-umum)

---

## 1. Ringkasan Proyek & Tujuan Sistem

Aplikasi ini adalah sistem web pengelolaan arsip untuk **1 orang pengguna saja (Admin Arsip tunggal)** di BRMP Agroklimat. Tujuannya agar Admin Arsip bisa mencatat berkas arsip dari awal dibuat, memantau kapan masa simpannya hampir habis, memproses perpindahan arsip ke tahap inaktif, mengajukan usulan serah/musnah, sampai menyimpan daftar arsip tahap akhir.

### Kondisi Proyek Saat Diserahkan
- **Yang sudah selesai 100% (Frontend)**: Seluruh 12 halaman tampilan antarmuka (`Blade + CSS + JavaScript`), navigasi menu, validasi kolom wajib isi, fitur pencarian & filter tabel, modal tambah berkas/isi berkas, dan simulasi alur pemindahan tahap arsip sudah selesai dan berjalan di browser.
- **Yang sifatnya masih sementara**: Penyimpanan input baru di beberapa controller masih memakai **PHP Session** (memori sementara Laravel) dan beberapa halaman daftar/detail tahap lanjutan masih memakai **data contoh statis**. Jadi data akan hilang jika sesi berakhir atau halaman di-refresh pada bagian simulasi.
- **Tugas utama Programmer Backend**: Mengubah simulasi sementara ini menjadi sistem yang menyimpan data secara permanen ke **database**, memasang login asli untuk 1 akun Admin Arsip, menyambungkan proses pemindahan tahap antar tabel, membuat file download **Excel/PDF asli**, dan menghidupkan notifikasi lonceng untuk arsip yang mendekati jatuh tempo.

---

## 2. Alur Kerja Sistem Secara Utuh (System Flow & Aturan Bisnis)

Bagian ini menjelaskan **cara kerja aplikasi dari awal sampai akhir** agar programmer langsung paham alur bisnisnya sebelum membaca file kode.

### 2.1 Pengguna Sistem (1 Akun Admin Saja)
- Sistem ini dibuat khusus untuk dipakai **1 pengguna (Admin Arsip tunggal)**, sehingga **tidak perlu** fitur multi-user, pembagian role operator vs pimpinan, atau alur persetujuan berjenjang.
- Di halaman **Login** (`/login`), admin masuk memakai **Username** dan **Password**. Saat ini halaman login baru sebatas mengecek kolom tidak boleh kosong lalu pindah ke Dashboard via JavaScript. Backend perlu mengecek kecocokan akun ke tabel `users` dan mengunci seluruh halaman internal supaya tidak bisa dibuka kalau belum login.

### 2.2 Master Data Pendukung (Kode Klasifikasi & JRA)
Sebelum atau saat mencatat arsip baru, admin menyiapkan dua data referensi:
1. **Kode Klasifikasi** (`/kode-klasifikasi/input`): berisi kode pengelompokan dokumen, nama klasifikasi, dan uraian.
   - **Aturan penting**: **Kode Klasifikasi bersifat tetap** — artinya dari arsip baru masuk (**Arsip Aktif**) hingga selesai di tahap akhir (**Arsip Serah** / **Arsip Musnah**), kode klasifikasinya **tidak pernah berubah**.
2. **Jadwal Retensi Arsip / JRA** (`/jra/input`): berisi kode JRA, jenis arsip, lama **Masa Aktif (Tahun)**, lama **Masa Inaktif (Tahun)**, dan **Keterangan Akhir** (*Musnah* atau *Permanen*).
   - Data dari kedua halaman master ini akan muncul otomatis sebagai pilihan (*autocomplete* & jendela popup lookup) pada halaman **Input Data Arsip**.

### 2.3 Proses Input Data Arsip, Berkas, & Isi Berkas (`/arsip/input`)
Saat admin mencatat arsip baru, alurnya di formulir adalah sebagai berikut:
1. **Nomor Masuk (`1. No`)**: Tampil sebagai `OTOMATIS` — ini hanya **penomoran masuk** saat pencatatan awal. Backend perlu membuatkan generator nomor otomatis saat menyimpan arsip.
2. **Identitas Wajib (`*`)**: Admin mengisi `Unit Kerja*` dan memilih `Kode Klasifikasi*`. Sementara kolom `4. Judul Arsip*` sengaja dikunci (`readonly`) agar tidak salah ketik — isinya otomatis diambil dari nama berkas yang dimasukkan pada tab **Daftar Berkas**.
3. **Aturan Daftar Berkas & Daftar Isi Berkas**:
   - Satu arsip **maksimal hanya boleh memiliki 1 Berkas** di tab **Daftar Berkas** (setelah 1 berkas ditambahkan, tombol `+ Tambah Berkas` otomatis nonaktif).
   - Tab **Daftar Isi Berkas** hanya bisa diisi kalau **Daftar Berkas** sudah ada, karena isi berkas merupakan daftar rincian dokumen yang ada di dalam berkas tersebut. Satu berkas bisa berisi banyak item dokumen, ditampilkan **5 item per halaman**, dan total itemnya otomatis dijumlahkan ke kolom `Jumlah Item` di Daftar Berkas.
   - Saat menambah atau mengubah berkas/isi berkas di jendela modal, sistem langsung memperbarui tabel tanpa popup notifikasi, sedangkan tombol **Hapus** selalu memunculkan dialog konfirmasi.
4. **Data Tambahan, Lokasi Simpan, & JRA**:
   - Admin bisa mengisi tahun **Kurun Waktu** (awal–akhir), tingkat perkembangan, media arsip, kondisi, jumlah/satuan, serta lokasi fisik (Gedung, Lemari, Rak, Baris, Boks, Folder, dan Penyimpanan Khusus).
   - Saat admin memilih **Jadwal Retensi Arsip**, kolom **Masa Simpan Aktif**, **Masa Simpan Inaktif**, dan **Keterangan Akhir** akan terisi otomatis mengikuti JRA tersebut, tapi admin **masih bebas mengubahnya secara manual**.
   - Khusus pada **Keterangan Akhir**, pilihannya ada 4: `Permanen`, `Musnah`, `Dinilai Kembali`, dan `Lainnya`. Jika admin memilih `Lainnya`, muncul kolom tambahan di bawahnya yang wajib diisi manual untuk menjelaskan keterangan tersebut.

### 2.4 Aturan Penentuan Otomatis Masuk Arsip Aktif atau Arsip Inaktif
```text
[Input Data Arsip]
       │
       ├──► Masa aktif masih tersisa (> 0 hari)  ──► Masuk ke [Arsip Aktif]
       │                                                       │ (Dipindah satuan/massal)
       └──► Masa aktif sudah habis (<= 0 hari)   ──────────────┴──► Masuk ke [Arsip Inaktif]
                                                                              │
                    ┌─────────────────────────────────────────────────────────┴─────────────────────────────────────────────────────────┐
                    ▼ (Permanen, atau pilihan Dinilai Kembali / Lainnya)                                                                ▼ (Musnah, atau pilihan Dinilai Kembali / Lainnya)
              [Usul Serah]                                                                                                        [Usul Musnah]
                    │ (Dipindah + Keterangan Opsional)                                                                                  │ (Dipindah + Keterangan Opsional)
                    ▼                                                                                                                   ▼
           [Arsip Serah (Final)]                                                                                               [Arsip Musnah (Final)]
```

Cara kerja hitung retensinya di sistem:
- **Tahun patokan**: Sistem mengambil **tahun kurun waktu akhir** (kalau kosong, pakai tahun kurun waktu awal; kalau keduanya kosong, pakai tahun saat ini).
- **Kapan masa aktif berakhir**: Tahun patokan ditambah **Masa Simpan Aktif (tahun)**.
  - *Contoh*: Sekarang tahun **2026**. Kalau admin menginput arsip tahun **2020** dengan masa aktif **2 tahun**, berarti masa aktifnya sudah berakhir pada **2022** (sisa hari sudah lewat / `<= 0`). Maka begitu klik **SIMPAN**, arsip **tidak masuk ke Arsip Aktif**, melainkan **langsung otomatis masuk ke daftar Arsip Inaktif** beserta perhitungan sisa masa inaktifnya.
  - Kalau hasil hitungnya masih punya sisa `1–30 hari`, statusnya ditandai **`Akan Berakhir`**. Kalau masih di atas `30 hari`, statusnya **`Aktif`** (atau **`Inaktif`** jika sedang berada di tahap Inaktif).
- **Masa Simpan Inaktif**: Dihitung dari berakhirnya masa aktif ditambah **Masa Simpan Inaktif (tahun)**, sehingga di halaman **Arsip Inaktif** admin dapat melihat kolom `Masa Simpan Inaktif` dan `Sisa Waktu`-nya.

### 2.5 Perpindahan Tahap Arsip Hingga Tahap Akhir
1. **Arsip Aktif → Arsip Inaktif**:
   - Admin bisa memindahkan **1 arsip** lewat menu titik tiga (`...` → `Pindahkan`) atau memindahkan **banyak arsip sekaligus** lewat tombol `Pindahkan Massal` (centang baris di kiri → `Pindahkan (N)`). Saat konfirmasi pindah, admin bisa mengisi lokasi simpan baru secara opsional.
2. **Arsip Inaktif → Usul Serah / Usul Musnah**:
   - Saat memindahkan arsip dari Inaktif ke tahap usulan, sistem memberlakukan aturan ketat berdasarkan **Keterangan Akhir**:
     - **`Permanen`** → hanya boleh dipindahkan ke **Usul Serah** (pilihan Usul Musnah terkunci).
     - **`Musnah`** → hanya boleh dipindahkan ke **Usul Musnah** (pilihan Usul Serah terkunci).
     - **`Dinilai Kembali`** atau **`Lainnya`** → kedua kartu tujuan terbuka, admin bebas memilih ke Usul Serah atau Usul Musnah.
     - **Pemindahan Massal**: Jika admin mencentang arsip `Permanen` bersamaan dengan arsip `Musnah`, sistem menolak pemindahan karena tujuannya berbeda. **Backend wajib mengecek ulang aturan ini** sebelum menyimpan ke database.
3. **Usul Serah / Usul Musnah → Arsip Serah / Arsip Musnah (Tahap Final)**:
   - Pada halaman **Usul Serah** dan **Usul Musnah**, tidak ada lagi kolom `Masa Simpan Aktif`, `Sisa Aktif`, maupun `Status`. Kolom tanggal diganti menjadi `Tanggal Usul Serah` / `Tanggal Usul Musnah`.
   - Admin bisa memindahkan (satuan atau massal) ke tahap akhir dengan tambahan catatan **Keterangan** yang bersifat opsional (boleh dikosongkan).
   - Pada halaman **Arsip Serah** dan **Arsip Musnah**, proses sudah **final (mentok)**: tombol `Pindahkan Massal` dan `Pindahkan` dihilangkan, kolom `Keterangan Akhir` digantikan kolom **Keterangan** di sebelah kiri kolom `Aksi` (sementara info lengkap tetap terlihat saat judul diklik ke halaman **Detail**).

---

## 3. Kebutuhan Fungsional & Status Kondisi Saat Ini

| Fitur / Kebutuhan | Kondisi Saat Ini | Yang Perlu Dikerjakan Backend |
|---|---|---|
| **Login & Keamanan Halaman** | Baru form UI + redirect JS ke Dashboard (belum verifikasi user). | Tambah proses login/logout untuk **1 akun Admin tunggal**, cek password di tabel `users`, dan pasang middleware `auth` di semua halaman selain `/login`. |
| **Input & Simpan Data Master (JRA & Klasifikasi)** | CRUD sudah jalan memakai **PHP Session** (`jra_records`, `klasifikasi_records`). | Pindahkan penyimpanan ke tabel DB `jra` & `kode_klasifikasi`; cegah hapus kode klasifikasi jika sudah dipakai oleh arsip. |
| **Input Arsip, Berkas (1), & Isi Berkas (5/hal)** | Validasi `*`, auto-judul, kalkulasi retensi, & simpan ke **PHP Session** sudah jalan. | Simpan arsip, 1 berkas, dan isi berkasnya ke database dalam transaksi DB, serta buatkan penomoran masuk otomatis (`nomor_arsip`). |
| **Daftar Arsip Aktif & Inaktif + Statistik** | Arsip Aktif & Inaktif memakai Session + data contoh; kartu statistik & filter bekerja di DOM. | Ambil data dari DB berdasarkan tahapnya, hitung sisa aktif/inaktif dan jumlah kartu statistik secara dinamis. |
| **Pindahkan Satuan & Pindahkan Massal** | Baru menghapus baris di layar browser (hilang kalau halaman di-refresh). | Buat endpoint pemindahan tahap permanen di DB + catat riwayat pemindahan + validasi aturan tujuan `Permanen/Musnah`. |
| **Detail Arsip** | Detail Aktif baca Session; Detail Inaktif/Usulan/Final baca query string URL + isi berkas contoh. | Ubah semua halaman detail agar membaca data asli dari database berdasarkan ID arsip, termasuk CRUD isi berkasnya. |
| **Search, Filter, & Export (Excel / PDF)** | Search & filter sudah berfungsi di layar; Export baru menampilkan popup sukses saja. | Hubungkan tombol Export ke generator file `.xlsx` (`maatwebsite/excel`) dan `.pdf` (`barryvdh/laravel-dompdf`) sesuai filter yang sedang aktif. |
| **Notifikasi Lonceng Topbar** | Selalu menampilkan *"Belum ada notifikasi"*. | Isi daftar notifikasi secara otomatis dari query arsip aktif/inaktif yang sisa masa simpannya `<= 30` hari atau sudah `Berakhir`. |

---

## 4. Struktur Proyek & Peta Halaman (`routes/web.php`)

### Folder & File Penting
- `routes/web.php`: Berisi seluruh 20 daftar alamat URL halaman dan aksi form.
- `app/Http/Controllers/`:
  - `ArsipController.php`: Menangani input arsip baru, arsip aktif/inaktif, detail arsip aktif, dan isi berkas (saat ini via Session).
  - `JraController.php` & `KlasifikasiController.php`: Menangani CRUD master data JRA & Klasifikasi via Session.
- `resources/views/`:
  - `layouts/app.blade.php`: Kerangka utama semua halaman (sidebar buka/tutup dengan memori `localStorage`, jam real-time `#liveClock`, dialog konfirmasi/sukses `AppDialog`, dan helper filter tabel `window.setupTableFilter`).
  - `partials/`: Komponen kecil yang dipakai ulang (`sidebar`, `topbar`, `nav-icon`, `export-dropdown`, `table-filter-bar`).
  - `arsip/`: `create` (form input), `aktif`, `show` (detail aktif), `inaktif`, `inaktif-show` (detail inaktif/usulan/final), `usul-serah`, `usul-musnah`, `arsip-serah`, `arsip-musnah`, dan `partials/workflow-list` (template bersama tabel usulan & final).
  - `jra/create.blade.php`, `klasifikasi/create.blade.php`, `auth/login.blade.php`, dan `dashboard.blade.php`.
- `public/css/app.css` & `public/assets/`: Seluruh styling design system (`#003882`, `#1a73e8`, modal, filter, tabel), logo BRMP (`page1/bf2eb.svg`), dan latar halaman login (`auth/login-bg.jpg`).

### Pemetaan Route Saat Ini
| Method & URL | Nama Route | Target Saat Ini | Rencana Integrasi Backend |
|---|---|---|---|
| `GET /` | `dashboard` | `view('dashboard')` | Lindungi middleware `auth`. |
| `GET /login` | `login` | `view('auth.login')` | Tambah `POST /login` & `POST /logout`. |
| `GET /arsip-aktif` | `arsip.aktif` | `ArsipController@indexAktif` | Query arsip berstatus aktif dari DB. |
| `GET /arsip-inaktif` | `arsip.inaktif` | `ArsipController@indexInaktif` | Query arsip berstatus inaktif dari DB. |
| `GET /arsip-inaktif/detail` & `/arsip-detail` | `arsip.inaktif.show`, `arsip.detail` | `view('arsip.inaktif-show')` | Ganti dari query string ke query DB via `{id}`. |
| `GET /usul-serah` & `/usul-musnah` | `arsip.usul-serah`, `arsip.usul-musnah` | View masing-masing | Query DB tahap usulan + endpoint pindah ke final. |
| `GET /arsip-serah` & `/arsip-musnah` | `arsip.serah`, `arsip.musnah` | View masing-masing | Query DB tahap final (read-only + export/hapus). |
| `GET/POST /arsip/input` | `arsip.create`, `arsip.store` | `ArsipController` | Simpan arsip, berkas, & isi berkas ke DB. |
| `GET/DELETE /arsip/{id}` & `isi-berkas` | `arsip.show`, `destroy`, `isi.*` | `ArsipController` | Sambungkan ke DB (serta lengkapi fitur edit metadata/isi berkas). |
| `GET/POST/DELETE /jra/input...` | `jra.*` | `JraController` | Simpan/edit/hapus ke tabel `jra`. |
| `GET/POST/DELETE /kode-klasifikasi/input...` | `klasifikasi.*` | `KlasifikasiController` | Simpan/edit/hapus ke tabel `kode_klasifikasi`. |

---

## 5. Penjelasan Data Input (Data Dictionary)

### A. Input Data Arsip (`resources/views/arsip/create.blade.php`)
| Nama Field (`name` / Payload) | Label di Layar | Tipe Data | Wajib | Keterangan & Validasi |
|---|---|---|---|---|
| `nomor_arsip` | `1. No` | `string` | Tidak | Tampil `OTOMATIS`; dibuat otomatis oleh backend saat simpan. |
| `unit_kerja` | `2. Unit Kerja*` | `string (255)` | **Ya** | Input teks manual. |
| `kode_klasifikasi` | `3. Kode Klasifikasi*` | `string (100)` | **Ya** | Dipilih dari master klasifikasi (tidak berubah antar tahap). |
| `judul_arsip` | `4. Judul Arsip*` | `string` | **Ya** | Otomatis terisi dari `namaBerkas` pada Daftar Berkas. |
| `daftar_berkas` | Tab `DAFTAR BERKAS` | `JSON array` (maks. 1) | **Ya** | Format: `{ noBerkas, namaBerkas, jumlahItem, tanggal }`. |
| `daftar_isi_berkas` | Tab `DAFTAR ISI BERKAS` | `JSON array` (0..N) | Tidak | Format: `{ noItem, judul, jumlahItem, tanggal }` (`jumlahItem >= 1`). |
| `kurun_waktu_awal` / `akhir` | `6. Kurun Waktu` | `year/string` | Tidak | Angka tahun; tahun akhir jadi patokan utama hitung retensi. |
| `tingkat_perkembangan`, `media_arsip`, `kondisi` | `7–9` Data Lainnya | `string` | Tidak | Input teks manual. |
| `jumlah`, `satuan` | `10. Jumlah` | `int >= 0`, `enum` | Tidak | Satuan: Berkas, Lembar, Buku, Map, Boks, Eksemplar, File. |
| `lokasi_gedung` .. `lokasi_folder` | `11. Lokasi Simpan` | `string` | Tidak | 6 kolom lokasi digabung dengan ` - ` + `penyimpanan_khusus` opsional. |
| `jadwal_retensi_arsip`, `masa_simpan_aktif`, `inaktif` | `12. JRA & Masa Simpan` | `string`, `int >= 0` | Tidak | Diisi otomatis dari master JRA, namun bisa diubah manual. |
| `keterangan_akhir`, `keterangan_akhir_lainnya` | `13. Keterangan Akhir` | `enum`, `string` | Kondisional | `Permanen`, `Musnah`, `Dinilai Kembali`, `Lainnya` (`lainnya` wajib kalau dipilih). |

### B. Master JRA, Kode Klasifikasi, & Login
- **JRA**: `kode_jra*` (`string 50`, wajib), `jenis_arsip*` (`string 255`, wajib), `masa_aktif` (`int >= 0`), `masa_inaktif` (`int >= 0`), `keterangan_akhir` (`Musnah` / `Permanen`).
- **Klasifikasi**: `kode_klasifikasi*` (`string 50`, wajib), `nama_klasifikasi*` (`string 255`, wajib), `uraian` (`text`, opsional).
- **Login**: `username` (`string`, wajib) & `password` (`string`, wajib) untuk 1 akun Admin Arsip.

---

## 6. Rancangan Struktur Database & Hubungan Antar Tabel

```mermaid
erDiagram
    users ||--o{ archives : "diinput oleh (created_by)"
    users ||--o{ archive_stage_logs : "dipindah oleh (moved_by)"
    kode_klasifikasi ||--o{ archives : "kode klasifikasi tetap (1:N)"
    jra ||--o{ archives : "aturan retensi awal (1:N)"
    archives ||--|| archive_files : "punya tepat 1 berkas (1:1)"
    archive_files ||--o{ archive_file_items : "punya banyak isi berkas (1:N)"
    archives ||--o{ archive_stage_logs : "riwayat pindah tahap (1:N)"
```

Penjelasan struktur tabel yang disarankan:
1. **`users`** *(bawaan Laravel)*: Cukup tambahkan kolom `username` (`unique`) untuk login **1 akun Admin Arsip tunggal** (tanpa kolom multi-role).
2. **`kode_klasifikasi`**: `id`, `kode` (`unique`), `nama`, `uraian`. Gunakan `restrictOnDelete()` agar kode yang sudah dipakai arsip tidak terhapus.
3. **`jra`**: `id`, `kode_jra` (`unique`), `jenis_arsip`, `masa_aktif`, `masa_inaktif`, `keterangan_akhir`.
4. **`archives`** *(tabel inti arsip)*: Menyimpan `nomor_arsip` (`unique`), `unit_kerja`, `klasifikasi_id` (FK), `jra_id` (FK nullable), `judul_arsip`, `kurun_waktu_awal/akhir`, `tingkat_perkembangan`, `media_arsip`, `kondisi`, `jumlah`, `satuan`, `lokasi_simpan`, `penyimpanan_khusus`, `masa_simpan_aktif`, `masa_simpan_inaktif`, `keterangan_akhir`, `keterangan_akhir_lainnya`, `keterangan_final` (untuk tahap akhir), `tahap_status` (`aktif`, `inaktif`, `usul_serah`, `usul_musnah`, `arsip_serah`, `arsip_musnah`), `status_simpan` (`draft`/`final`), `moved_to_inaktif_at`, `usul_at`, `final_at`, `created_by` (FK).
5. **`archive_files`** *(1:1 dengan `archives`)*: Menyimpan data 1 berkas (`archive_id` unique `cascadeOnDelete()`, `no_berkas`, `nama_berkas`, `tanggal`).
6. **`archive_file_items`** *(1:N dengan `archive_files`)*: Menyimpan daftar isi dokumen (`archive_file_id`, `no_item`, `judul_isi_berkas`, `jumlah_item`, `tanggal`).
7. **`archive_stage_logs`** *(riwayat pemindahan)*: Mencatat kapan arsip berpindah tahap (`archive_id`, `from_stage`, `to_stage`, `lokasi_baru`, `catatan_keterangan`, `moved_by`, `moved_at`).

---

## 7. Daftar Tugas Backend & Skenario Pengujian

### Checklist Pekerjaan Backend
- [ ] **1. Autentikasi 1 User**: Buat `POST /login`, `POST /logout`, kolom `username` di `users`, seeder 1 akun Admin Arsip, dan middleware `auth` untuk semua route internal.
- [ ] **2. Migrasi & Model Database**: Buat migrasi 6 tabel baru + relasi Eloquent (`archives`, `archive_files`, `archive_file_items`, `kode_klasifikasi`, `jra`, `archive_stage_logs`).
- [ ] **3. CRUD Permanen**: Ganti Session di `ArsipController`, `JraController`, dan `KlasifikasiController` menjadi simpan ke database + generate nomor masuk otomatis (`nomor_arsip`).
- [ ] **4. Detail Dinamis & Edit**: Ubah semua halaman detail (`show`, `inaktif-show`) memakai data dari database berdasarkan ID arsip, dan aktifkan edit metadata serta isi berkas.
- [ ] **5. Pemindahan Tahap & Validasi**: Buat endpoint pindah satuan & massal antar tahap, simpan log ke `archive_stage_logs`, serta pastikan server memvalidasi aturan tujuan `Permanen/Musnah` dan menolak campuran.
- [ ] **6. Export Asli & Notifikasi**: Pasang `maatwebsite/excel` dan `barryvdh/laravel-dompdf` pada tombol Export (mengikuti filter aktif), serta isi notifikasi topbar dari arsip yang sisa waktunya `<= 30` hari.

### Skenario Uji (Acceptance Criteria)
1. **Login**: Buka `/arsip-aktif` sebelum login otomatis dilempar ke `/login`; setelah login pakai akun Admin tunggal bisa masuk ke Dashboard.
2. **Input Arsip & Berkas**: Kolom `*` wajib terisi; Berkas maksimal 1; isi berkas item ke-6 masuk ke halaman 2; `Jumlah Item` berkas = total seluruh item isi.
3. **Otomatis Masuk Inaktif**: Input arsip tahun lama yang masa aktifnya sudah lewat otomatis langsung masuk ke daftar **Arsip Inaktif**.
4. **Pindah Tahap & Klasifikasi Tetap**: Pindah dari Aktif → Inaktif → Usul Serah/Musnah → Arsip Serah/Musnah berhasil tersimpan di DB, **Kode Klasifikasi tetap sama**, dan di tahap Inaktif aturan tujuan `Permanen`/`Musnah` berjalan ketat.
5. **Filter & Export**: Pencarian dan filter menyaring data dengan benar, lalu klik Export mengunduh file `.xlsx` / `.pdf` asli sesuai data yang terfilter.

---

## 8. Setup Lokal, Pengaturan `.env`, & Masalah Umum

### Paket & Cara Menjalankan
- **Composer (`require`)**: `php: ^8.3`, `laravel/framework: ^13.17`, `laravel/tinker: ^3.0`.
- **Composer (`require-dev`)**: `phpunit/phpunit: ^12.5.12`, `laravel/pint: ^1.27`, `mockery/mockery: ^1.6`, `fakerphp/faker: ^1.23`, `laravel/boost: ^2.11`.
- **NPM (`devDependencies`)**: `vite: ^8.0.0`, `laravel-vite-plugin: ^3.1`, `@tailwindcss/vite: ^4.0.0`, `tailwindcss: ^4.0.0`.
- **Saran Paket Backend**: `maatwebsite/excel`, `barryvdh/laravel-dompdf`.

```bash
git pull origin main
git checkout -b feat/backend-database
composer install
cp .env.example .env
php artisan key:generate
php artisan serve            # Buka http://127.0.0.1:8000/login
php artisan test             # Baseline frontend saat ini: 25 passed (367 assertions)
php vendor/bin/pint --test   # Cek kerapian kode PHP
```

### Pengaturan `.env` Penting
```env
APP_NAME="Arsip BRMP Agroklimat"
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_arsip_brmp
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```

### Solusi Masalah Umum
| Masalah | Penyebab | Solusi |
|---|---|---|
| Muncul pesan `No application encryption key` | `.env` belum punya `APP_KEY` | Jalankan `php artisan key:generate` |
| Data input hilang setelah refresh/sesi habis | Saat ini masih memakai PHP Session sementara | Wajar sebelum database disambungkan (selesaikan Tugas #2–#3) |
| Tampilan CSS atau ikon tab tidak berubah | Cache browser masih menyimpan versi lama | Tekan **`Ctrl + F5`** |
| Muncul error `419 Page Expired` saat simpan | Sesi form sudah kedaluwarsa | Refresh halaman (`F5`) sebelum klik `SIMPAN` |
| Error izin tulis di `storage/` atau `bootstrap/cache/` | Folder belum bisa ditulisi web server | Pastikan folder `storage/` dan `bootstrap/cache/` punya izin tulis |
