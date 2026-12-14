# Panduan Penggunaan Sistem Informasi Kearsipan — BRMP Agroklimat
*(Dokumen 1: Khusus untuk Admin Arsip)*

**Tanggal Dokumen:** 10 Desember 2026

> **Status Aplikasi Saat Ini**
>
> Seluruh tampilan layar, menu, formulir pengisian, pencarian, filter, dan simulasi alur pemindahan arsip **sudah selesai dibuat**. Saat ini sistem baru berjalan di sisi tampilan (*frontend*), sehingga datanya masih tersimpan sementara. Bagian penyimpanan permanen ke database, login akun asli, download file Excel/PDF, dan notifikasi jatuh tempo otomatis akan dilanjutkan oleh **Programmer Backend**.

---

## Daftar Isi

1. [Gambaran Umum & Cara Navigasi](#1-gambaran-umum--cara-navigasi)
2. [Panduan Tampilan & Cara Menggunakan Setiap Halaman](#2-panduan-tampilan--cara-menggunakan-setiap-halaman)
3. [Alur Perjalanan Arsip & Aturannya](#3-alur-perjalanan-arsip--aturannya)
4. [Fitur yang Sudah Jalan vs Belum Tersedia](#4-fitur-yang-sudah-jalan-vs-belum-tersedia)
5. [Link Repository GitHub untuk Programmer Berikutnya](#5-link-repository-github-untuk-programmer-berikutnya)

---

## 1. Gambaran Umum & Cara Navigasi

**Sistem Informasi Kearsipan BRMP Agroklimat** ini dibuat khusus untuk **1 pengguna (Admin Arsip tunggal)** untuk mencatat arsip baru, memantau sisa masa aktif dan inaktif, mengajukan usulan serah/musnah, hingga menyimpan daftar arsip tahap akhir dalam satu web.

Ketika dijalankan di komputer atau server, aplikasi dibuka lewat browser di alamat utama (misalnya `http://127.0.0.1:8000/login`).

### Menu Navigasi Utama
Di setiap halaman (selain halaman Login), selalu tersedia dua area navigasi:
1. **Menu Samping Kiri (Sidebar)**:
   - **Menu Utama**: `Dashboard`, `Arsip Aktif`, `Arsip Inaktif`, `Usul Serah`, `Usul Musnah`, `Arsip Serah`, `Arsip Musnah`.
   - **Input Data**: `Input Data Arsip`, `Input Data JRA`, `Input Kode Klasifikasi`.
   - **Buka/Tutup Sidebar**: Klik tombol **garis tiga** di kiri atas kalau ingin menutup menu samping supaya tabel terlihat lebih luas.
   - **Logout**: Berada di bagian paling bawah menu samping.
2. **Bar Atas (Topbar)**:
   - **Ikon Lonceng (Notifikasi)**: Nantinya akan menampilkan pengingat arsip yang mau habis masa simpannya (saat ini masih bertuliskan *"Belum ada notifikasi"* karena belum tersambung ke database).
   - **Profil Admin (Kanan Atas)**: Klik nama admin di pojok kanan atas untuk melihat info akun serta tombol **Logout** alternatif.

---

## 2. Panduan Tampilan & Cara Menggunakan Setiap Halaman

### 2.1 Halaman Login
![Halaman Login](screenshots/01-login.png)

- **Fungsi**: Halaman masuk admin dengan latar foto gedung BRMP Agroklimat.
- **Cara Pakai**:
  1. Isi **Username** dan **Password** (keduanya wajib diisi).
  2. Klik ikon **mata** di kanan kolom Password kalau ingin melihat ketikan password.
  3. Klik tombol **MASUK** untuk membuka halaman Dashboard.

---

### 2.2 Dashboard Utama
![Dashboard Utama](screenshots/02-dashboard.png)

- **Fungsi**: Halaman depan setelah login yang berisi 9 kartu pintasan menu sekaligus penunjuk **tanggal dan jam saat ini**.
- **Cara Pakai**: Tinggal klik salah satu dari 9 kartu menu untuk langsung masuk ke halaman yang dituju (`INPUT DATA ARSIP`, `INPUT DATA JRA`, `INPUT KODE KLASIFIKASI`, `ARSIP AKTIF`, `ARSIP INAKTIF`, `USUL SERAH`, `USUL MUSNAH`, `ARSIP SERAH`, atau `ARSIP MUSNAH`).

---

### 2.3 Input Data Arsip
![Input Data Arsip](screenshots/03-input-data-arsip.png)

- **Fungsi**: Formulir untuk mencatat arsip baru lengkap dengan berkas, isi dokumen, lokasi simpan, kode klasifikasi, dan jadwal retensinya.
- **Cara Pengisian**:
  - Kolom bertanda **bintang merah (`*`)** wajib diisi (`Unit Kerja*`, `Kode Klasifikasi*`, dan `Judul Arsip*`). Jika masih kosong saat klik `SIMPAN`, akan muncul peringatan kecil di kolom tersebut.
  - **1. No**: Terisi `OTOMATIS` oleh sistem sebagai nomor masuk awal.
  - **3. Kode Klasifikasi\***: Ketik untuk memilih dari daftar saran, atau klik ikon **kaca pembesar** untuk melihat semua kode klasifikasi lalu klik `Pilih`.
  - **4. Judul Arsip\***: Terisi **otomatis** dari Nama Berkas yang diinput pada tab **DAFTAR BERKAS**, jadi tidak perlu diketik dua kali.
  - **Tab DAFTAR BERKAS & DAFTAR ISI BERKAS**:
    1. Klik `+ Tambah Berkas` untuk menginput **1 berkas** (maksimal hanya 1 berkas per arsip; kalau mau ubah atau hapus, klik ikon edit/hapus di baris berkasnya).
    2. Setelah 1 berkas sudah ada, barulah tab **DAFTAR ISI BERKAS** bisa diisi (bisa lebih dari 1 dokumen, otomatis terbagi **5 item per halaman**). Jumlah item di isi berkas otomatis dihitung ke kolom `Jumlah Item` pada Daftar Berkas.
    3. Saat menambah atau mengedit berkas/isi berkas, tidak ada popup notifikasi yang mengganggu; tapi saat klik **Hapus**, selalu ada konfirmasi terlebih dahulu.
  - **Data Lainnya, Jumlah Arsip, Lokasi Simpan, & Masa Simpan Arsip**:
    - Di bagian **Jadwal Retensi Arsip**, ketik atau klik ikon kaca pembesar untuk memilih JRA. Kolom `Masa Simpan Aktif`, `Masa Simpan Inaktif`, dan `Keterangan Akhir` langsung terisi otomatis dan masih bisa diubah manual.
    - Di `Keterangan Akhir`, pilihannya ada `Permanen`, `Musnah`, `Dinilai Kembali`, dan `Lainnya` (kalau pilih `Lainnya`, muncul kolom tambahan di bawahnya untuk menuliskan keterangannya).
  - **Tombol Bawah**: `RESET` (di kiri, untuk mengosongkan semua isian), `DRAFT`, dan `SIMPAN` (di paling kanan).

---

### 2.4 Input Data JRA (Jadwal Retensi Arsip)
![Input Data JRA](screenshots/04-input-jra.png)

- **Fungsi**: Mengelola daftar master Jadwal Retensi Arsip yang nanti dipakai sebagai acuan otomatis saat mengisi Data Arsip.
- **Cara Pakai**:
  1. Isi form kiri: `Kode JRA*`, `Jenis Arsip*`, `Masa Aktif (Tahun)`, `Masa Inaktif (Tahun)`, dan `Keterangan Akhir` (`Musnah` atau `Permanen`), lalu klik `SIMPAN`.
  2. Gunakan kotak pencarian atau dropdown `Semua Keterangan` di sebelah kanan untuk mencari JRA yang sudah ada.
  3. Klik ikon **Edit** (pensil biru) untuk mengubah data, atau **Hapus** (tempat sampah merah) dengan konfirmasi.

---

### 2.5 Input Kode Klasifikasi
![Input Kode Klasifikasi](screenshots/05-input-klasifikasi.png)

- **Fungsi**: Mengelola daftar kode klasifikasi pengelompokan arsip.
- **Cara Pakai**:
  1. Isi `Kode Klasifikasi*`, `Nama Klasifikasi*`, dan `Uraian` (opsional) di sebelah kiri, lalu klik `SIMPAN`.
  2. Cari data lewat kotak pencarian di tabel kanan, lalu pakai ikon **Edit** atau **Hapus** bila perlu mengubah atau menghapus.

---

### 2.6 Arsip Aktif
![Arsip Aktif](screenshots/06-arsip-aktif.png)

- **Fungsi**: Melihat daftar arsip yang masih aktif beserta sisa harinya sebelum dipindahkan ke Arsip Inaktif.
- **Fitur & Tombol**:
  - **4 Kartu Info**: `Total Arsip Aktif`, `Akan Berakhir (≤ 30 Hari)`, `Telah Berakhir (Siap Pindah)`, dan `Sudah Diproses Bulan Ini`.
  - **Cari & Filter**: Cari judul arsip lewat kotak pencarian, atau klik `Filter` (berubah biru saat aktif) untuk menyaring menurut `Tahun`, `Status`, dan `Keterangan Akhir`. Klik `Reset Filter` untuk menampilkan semua lagi.
  - **Pindahkan Massal**: Klik `Pindahkan Massal`, centang arsip yang mau dipindah di kolom paling kiri, lalu klik `Pindahkan (N)` untuk memindahkan sekaligus ke Arsip Inaktif.
  - **Export & Menu Titik Tiga (`...`)**: Klik `Export` untuk memilih **Excel** atau **PDF**; klik `...` pada baris tabel untuk memilih `Edit`, `Pindahkan`, `Hapus`, atau `Detail` (atau cukup klik teks judul arsipnya langsung untuk membuka halaman Detail).

---

### 2.7 Detail Arsip (Berlaku untuk Semua Tahap)
![Detail Arsip](screenshots/07-detail-arsip.png)

- **Fungsi**: Menampilkan rincian lengkap satu arsip saat judulnya diklik atau lewat menu `Detail`.
- **Cara Pakai**:
  - Klik **Kembali** di kiri atas untuk balik ke halaman daftar sebelumnya.
  - Panel **Informasi Arsip** menampilkan seluruh data identitas, lokasi simpan, masa simpan, serta *Keterangan Tambahan*.
  - Panel **Daftar Isi Berkas** di bawahnya bisa dipakai untuk menambah (`+ Tambah Isi Berkas`), mengedit, atau menghapus dokumen isi di dalam berkas tersebut.

---

### 2.8 Arsip Inaktif
![Arsip Inaktif](screenshots/08-arsip-inaktif.png)

- **Fungsi**: Memantau arsip yang sudah melewati masa aktif beserta **Masa Simpan Inaktif** dan **Sisa Waktu**-nya.
- **Fitur Utama**:
  - Memiliki 4 kartu info, pencarian, Filter, Export (Excel/PDF), dan menu aksi yang sama seperti Arsip Aktif.
  - Saat memindahkan arsip (satuan maupun massal), muncul jendela pilihan tujuan (**Usul Serah** atau **Usul Musnah**) yang otomatis menyesuaikan **Keterangan Akhir** arsipnya.

---

### 2.9 Usul Serah & 2.10 Usul Musnah
| Usul Serah | Usul Musnah |
|---|---|
| ![Usul Serah](screenshots/09-usul-serah.png) | ![Usul Musnah](screenshots/10-usul-musnah.png) |

- **Fungsi**: Daftar arsip yang sedang diusulkan untuk diserahkan permanen (**Usul Serah**) atau dimusnahkan (**Usul Musnah**).
- **Tampilan & Tombol**:
  - Kolom hitung mundur masa aktif dan status hari sudah dihilangkan; kolom tanggal berubah menjadi **Tanggal Usul Serah** atau **Tanggal Usul Musnah**.
  - Bisa melakukan pencarian, filter (`Tahun`, `Keterangan Akhir`), Export, buka halaman Detail, serta memindahkan ke tahap akhir (**Arsip Serah** / **Arsip Musnah**) lewat jendela pindah yang menyediakan kolom **Keterangan** opsional (boleh dikosongkan).

---

### 2.11 Arsip Serah & 2.12 Arsip Musnah (Tahap Final)
| Arsip Serah | Arsip Musnah |
|---|---|
| ![Arsip Serah](screenshots/11-arsip-serah.png) | ![Arsip Musnah](screenshots/12-arsip-musnah.png) |

- **Fungsi**: Catatan tahap akhir untuk arsip yang sudah resmi diserahkan (**Arsip Serah**) atau resmi dimusnahkan (**Arsip Musnah**).
- **Ciri Utama**:
  - Tombol **Pindahkan Massal** dan aksi **Pindahkan** sudah tidak ada lagi karena tahap ini adalah tahap paling akhir.
  - Di tabel depan, kolom `Keterangan Akhir` diganti dengan kolom **Keterangan** di sebelah kiri kolom `Aksi` (info keterangan akhir tetap bisa dilihat di halaman Detail).
  - Tetap bisa mencari data, filter tahun, Export (Excel/PDF), membuka `Detail`, dan `Hapus` dengan konfirmasi.

---

## 3. Alur Perjalanan Arsip & Aturannya

```
[Input Data Arsip]
       │
       ├──► Jika masa aktif masih berjalan ──► [Arsip Aktif]
       │                                              │ (Pindahkan Satuan/Massal)
       └──► Jika kurun waktu + masa aktif habis ─────┴──► [Arsip Inaktif]
                                                                 │
                     ┌───────────────────────────────────────────┴───────────────────────────────────────────┐
                     ▼ (Keterangan: Permanen, atau pilihan Dinilai Kembali / Lainnya)                        ▼ (Keterangan: Musnah, atau pilihan Dinilai Kembali / Lainnya)
               [Usul Serah]                                                                            [Usul Musnah]
                     │ (Pindahkan ke Tahap Akhir + Keterangan Opsional)                                      │ (Pindahkan ke Tahap Akhir + Keterangan Opsional)
                     ▼                                                                                       ▼
            [Arsip Serah (Final)]                                                                  [Arsip Musnah (Final)]
```

### Aturan yang Sudah Berjalan di Sistem
1. **Kode Klasifikasi Tidak Berubah**: Dari awal input di **Arsip Aktif** sampai berakhir di **Arsip Serah / Arsip Musnah**, **Kode Klasifikasi tetap sama** tidak berubah-ubah. Yang dibuat otomatis saat input baru hanyalah nomor masuk (`1. No`).
2. **Otomatis Masuk Arsip Inaktif Saat Input**: Kalau tahun kurun waktu ditambah masa simpan aktif ternyata sudah lewat dari tanggal hari ini saat admin menginput data, arsip otomatis langsung masuk ke **Arsip Inaktif** lengkap dengan sisa waktu inaktifnya.
3. **Aturan Tujuan Pemindahan dari Arsip Inaktif**:
   - Arsip **`Permanen`** hanya bisa pindah ke **Usul Serah**.
   - Arsip **`Musnah`** hanya bisa pindah ke **Usul Musnah**.
   - Arsip **`Dinilai Kembali`** atau **`Lainnya`** membebaskan admin memilih mau dipindahkan ke **Usul Serah** atau **Usul Musnah**.
   - Saat **Pindahkan Massal**, admin tidak bisa mencentang arsip `Permanen` bareng dengan `Musnah` dalam sekali pindah supaya tujuannya tidak bentrok.
4. **Tahap Final**: Begitu masuk ke **Arsip Serah** atau **Arsip Musnah**, data tidak bisa dipindahkan ke mana-mana lagi.

---

## 4. Fitur yang Sudah Jalan vs Belum Tersedia

| Fitur | Status Saat Ini | Penjelasan |
|---|---|---|
| Tampilan 12 halaman, menu navigasi, profil, & validasi kolom wajib (`*`) | **Sudah Jadi** | Seluruh tampilan dan aturan form sudah rapi dan siap dipakai. |
| Pencarian kata kunci & filter (`Tahun`, `Status`, `Keterangan Akhir`) | **Sudah Jadi** | Sudah berfungsi menyaring data yang ada di tabel. |
| Simpan input Arsip, JRA, Klasifikasi, & simulasi pindah tahap | **Simulasi Sementara** | Datanya masih tersimpan di memori sementara (*session*), jadi akan hilang kalau sesi di-reset sebelum dibuatkan database oleh backend. |
| Login akun Admin (1 user tunggal), download nyata Excel/PDF, & Notifikasi jatuh tempo | **Belum Tersedia** | Masih menjadi tugas Programmer Backend untuk menyambungkan login asli, database permanen, file unduhan asli, dan notifikasi lonceng. |

---

## 5. Link Repository GitHub untuk Programmer Berikutnya

Simpan tautan GitHub berikut untuk diberikan kepada programmer backend yang akan melanjutkan proyek ini:

- **Link Repository GitHub**: [https://github.com/rhmaaulia/frontend-web-arsip-brmp.git](https://github.com/rhmaaulia/frontend-web-arsip-brmp.git)
- **Dokumen Khusus Programmer Backend** *(sudah ada di dalam repository yang sama)*:
  - `docs/Technical_Handoff_Backend.md`
  - `docs/Technical_Handoff_Backend_BRMP_Agroklimat.pdf`
