@extends('layouts.app')

@section('title', 'Input Data Arsip | Arsip BRMP Agroklimat')

@section('content')
    <section class="page-heading">
        <div class="page-heading__main">
            <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                @include('partials.nav-icon', ['name' => 'input-arsip', 'size' => 22])
            </div>
            <div>
                <h1>INPUT DATA ARSIP</h1>
                <p>Tambah data arsip baru ke dalam sistem secara terstruktur</p>
            </div>
        </div>
        <div class="page-heading__meta">
            <div class="page-heading__meta-item">
                <img src="{{ asset('assets/input-data/bb315.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                <span>{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
            </div>
            <div class="page-heading__meta-item">
                <img src="{{ asset('assets/input-data/a5cee.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                <span id="liveClock">{{ now('Asia/Jakarta')->format('H.i.s') }}</span>
            </div>
        </div>
    </section>

    <form id="arsipForm" method="POST" action="{{ route('arsip.store') }}" data-edit-icon="{{ asset('assets/input-data/c720a.svg') }}" data-delete-icon="{{ asset('assets/input-data/0643c.svg') }}">
        @csrf
        <input type="hidden" name="daftar_berkas" id="daftarBerkasInput" value="{{ old('daftar_berkas', '[]') }}">
        <input type="hidden" name="daftar_isi_berkas" id="daftarIsiBerkasInput" value="{{ old('daftar_isi_berkas', '[]') }}">

        <div class="split-layout">
            {{-- Kolom Kiri --}}
            <div class="split-col">
                {{-- 1. Data Identitas Arsip --}}
                <section class="card">
                    <div class="card__header">
                        <h2 class="card__title">DATA IDENTITAS ARSIP</h2>
                    </div>
                    <div class="card__body">
                        <div class="form-rows">
                            <div class="form-row">
                                <label class="form-label" for="nomor_arsip">1. No</label>
                                <input
                                    type="text"
                                    id="nomor_arsip"
                                    name="nomor_arsip"
                                    class="form-control form-control--readonly"
                                    value="OTOMATIS"
                                    readonly
                                >
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="unit_kerja">2. Unit Kerja<span class="form-required">*</span></label>
                                <input
                                    type="text"
                                    id="unit_kerja"
                                    name="unit_kerja"
                                    class="form-control"
                                    value="{{ old('unit_kerja') }}"
                                    required
                                >
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="kode_klasifikasi">3. Kode Klasifikasi<span class="form-required">*</span></label>
                                <div class="input-with-action">
                                    <div class="autocomplete-wrap" data-autocomplete>
                                        <input
                                            type="text"
                                            id="kode_klasifikasi"
                                            name="kode_klasifikasi"
                                            class="form-control"
                                            value="{{ old('kode_klasifikasi') }}"
                                            autocomplete="off"
                                            required
                                        >
                                        <div id="klasifikasiSuggestions" class="autocomplete-menu" role="listbox" aria-label="Rekomendasi kode klasifikasi">
                                            @forelse ($klasifikasiRecords as $record)
                                                <button
                                                    type="button"
                                                    class="autocomplete-item"
                                                    data-autocomplete-klasifikasi
                                                    data-kode="{{ $record['kode_klasifikasi'] }}"
                                                    data-search="{{ strtolower($record['kode_klasifikasi'] . ' ' . $record['nama_klasifikasi'] . ' ' . $record['uraian']) }}"
                                                >
                                                    <div>
                                                        <strong>{{ $record['kode_klasifikasi'] }}</strong>
                                                        <span> &mdash; {{ $record['nama_klasifikasi'] }}</span>
                                                    </div>
                                                    <span class="autocomplete-item__pick">Pilih</span>
                                                </button>
                                            @empty
                                                <div class="table-empty">Belum menampilkan data</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        id="btnOpenKlasifikasiModal"
                                        class="btn btn--brand btn--icon"
                                        title="Cari Kode Klasifikasi"
                                        aria-label="Cari Kode Klasifikasi"
                                    >
                                        <img src="{{ asset('assets/input-data/9d000.svg') }}" alt="" width="16" height="16" aria-hidden="true">
                                    </button>
                                </div>
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="judul_arsip">4. Judul Arsip<span class="form-required">*</span></label>
                                <input
                                    type="text"
                                    id="judul_arsip"
                                    name="judul_arsip"
                                    class="form-control form-control--readonly"
                                    value="{{ old('judul_arsip') }}"
                                    placeholder="Diambil dari satu-satunya Daftar Berkas"
                                    readonly
                                    required
                                >
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 2. Daftar Berkas & Daftar Isi Berkas --}}
                <section class="card">
                    <div class="tabs-header">
                        <div class="tabs" role="tablist" aria-label="Daftar berkas arsip">
                            <button
                                type="button"
                                class="tab-btn is-active"
                                role="tab"
                                aria-selected="true"
                                data-tab-target="panel-berkas"
                            >
                                DAFTAR BERKAS
                            </button>
                            <button
                                type="button"
                                class="tab-btn"
                                role="tab"
                                aria-selected="false"
                                data-tab-target="panel-isi-berkas"
                            >
                                DAFTAR ISI BERKAS
                            </button>
                        </div>

                        <button type="button" id="btnAddItem" class="btn btn--brand btn--sm">
                            <img src="{{ asset('assets/input-data/51198.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                            <span id="btnAddItemLabel">Tambah Berkas</span>
                        </button>
                    </div>

                    {{-- Panel Tab 1: Daftar Berkas --}}
                    <div id="panel-berkas" class="tab-panel is-active" role="tabpanel">
                        <div class="table-card-wrap">
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 48px;">No.</th>
                                            <th>No. Berkas</th>
                                            <th>Nama Berkas</th>
                                            <th class="text-center">Jumlah Item</th>
                                            <th>Tanggal</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="berkasTableBody">
                                        <tr>
                                            <td colspan="6" class="table-empty">Belum menampilkan data</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Tab 2: Daftar Isi Berkas --}}
                    <div id="panel-isi-berkas" class="tab-panel" role="tabpanel">
                        <div class="table-card-wrap">
                            <div class="table-wrap">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 48px;">No.</th>
                                            <th>No. Item</th>
                                            <th>Judul Isi Berkas</th>
                                            <th class="text-center">Jumlah Item</th>
                                            <th>Tanggal</th>
                                            <th class="text-center" style="width: 90px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="isiBerkasTableBody">
                                        <tr>
                                            <td colspan="6" class="table-empty">Belum menampilkan data. Tambahkan Daftar Berkas terlebih dahulu.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="table-footer">
                            <span id="isiBerkasSummary">Menampilkan 1 - 0 dari 0 data</span>
                            <div id="isiBerkasPagination" class="pagination" aria-label="Paginasi daftar isi berkas">
                                <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                                <button type="button" class="page-btn is-active" aria-current="page">1</button>
                                <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 3. Data Lainnya --}}
                <section class="card">
                    <div class="card__header">
                        <h2 class="card__title">DATA LAINNYA</h2>
                    </div>
                    <div class="card__body">
                        <div class="form-rows">
                            <div class="form-row">
                                <label class="form-label" for="kurun_waktu_awal">6. Kurun Waktu</label>
                                <div class="input-range">
                                    <input
                                        type="text"
                                        id="kurun_waktu_awal"
                                        name="kurun_waktu_awal"
                                        class="form-control"
                                        value="{{ old('kurun_waktu_awal') }}"
                                        inputmode="numeric"
                                        maxlength="10"
                                    >
                                    <span class="input-range__sep">s.d.</span>
                                    <input
                                        type="text"
                                        id="kurun_waktu_akhir"
                                        name="kurun_waktu_akhir"
                                        class="form-control"
                                        value="{{ old('kurun_waktu_akhir') }}"
                                        inputmode="numeric"
                                        maxlength="10"
                                        aria-label="Kurun waktu akhir"
                                    >
                                </div>
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="tingkat_perkembangan">7. Tingkat Perkembangan</label>
                                <input
                                    type="text"
                                    id="tingkat_perkembangan"
                                    name="tingkat_perkembangan"
                                    class="form-control"
                                    value="{{ old('tingkat_perkembangan') }}"
                                >
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="media_arsip">8. Media Arsip</label>
                                <input
                                    type="text"
                                    id="media_arsip"
                                    name="media_arsip"
                                    class="form-control"
                                    value="{{ old('media_arsip') }}"
                                >
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="kondisi">9. Kondisi</label>
                                <input
                                    type="text"
                                    id="kondisi"
                                    name="kondisi"
                                    class="form-control"
                                    value="{{ old('kondisi') }}"
                                >
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan --}}
            <div class="split-col">
                {{-- 4. Jumlah Arsip --}}
                <section class="card">
                    <div class="card__header">
                        <h2 class="card__title">JUMLAH ARSIP</h2>
                    </div>
                    <div class="card__body">
                        <div class="form-row">
                            <label class="form-label" for="jumlah">10. Jumlah</label>
                            <div class="input-split">
                                <input
                                    type="number"
                                    min="0"
                                    id="jumlah"
                                    name="jumlah"
                                    class="form-control"
                                    value="{{ old('jumlah') }}"
                                >
                                <select id="satuan" name="satuan" class="form-control" aria-label="Satuan arsip">
                                    <option value="">Pilih satuan</option>
                                    @foreach (['Berkas', 'Lembar', 'Buku', 'Map', 'Boks', 'Eksemplar', 'File'] as $satuanOption)
                                        <option value="{{ $satuanOption }}" @selected(old('satuan') === $satuanOption)>
                                            {{ $satuanOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 5. Lokasi Simpan --}}
                <section class="card">
                    <div class="card__header">
                        <h2 class="card__title">LOKASI SIMPAN</h2>
                    </div>
                    <div class="card__body">
                        <div class="location-grid">
                            <div class="location-grid__index">11.</div>
                            <div class="location-grid__fields">
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_gedung">Gedung</label>
                                    <input type="text" id="lokasi_gedung" name="lokasi_gedung" class="form-control" value="{{ old('lokasi_gedung') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_lemari">Lemari</label>
                                    <input type="text" id="lokasi_lemari" name="lokasi_lemari" class="form-control" value="{{ old('lokasi_lemari') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_rak">Rak</label>
                                    <input type="text" id="lokasi_rak" name="lokasi_rak" class="form-control" value="{{ old('lokasi_rak') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_baris">Baris</label>
                                    <input type="text" id="lokasi_baris" name="lokasi_baris" class="form-control" value="{{ old('lokasi_baris') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_boks">Boks</label>
                                    <input type="text" id="lokasi_boks" name="lokasi_boks" class="form-control" value="{{ old('lokasi_boks') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="lokasi_folder">Folder</label>
                                    <input type="text" id="lokasi_folder" name="lokasi_folder" class="form-control" value="{{ old('lokasi_folder') }}">
                                </div>
                                <div class="location-row">
                                    <label class="form-label" for="penyimpanan_khusus">Penyimpanan Khusus</label>
                                    <input type="text" id="penyimpanan_khusus" name="penyimpanan_khusus" class="form-control" value="{{ old('penyimpanan_khusus') }}" placeholder="Opsional">
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- 6. Masa Simpan Arsip --}}
                <section class="card">
                    <div class="card__header">
                        <h2 class="card__title">MASA SIMPAN ARSIP</h2>
                    </div>
                    <div class="card__body">
                        <div class="form-rows">
                            <div class="form-row">
                                <label class="form-label" for="jadwal_retensi_arsip">12. Jadwal Retensi Arsip</label>
                                <div class="input-with-action">
                                    <div class="autocomplete-wrap" data-autocomplete>
                                        <input
                                            type="text"
                                            id="jadwal_retensi_arsip"
                                            name="jadwal_retensi_arsip"
                                            class="form-control"
                                            value="{{ old('jadwal_retensi_arsip') }}"
                                            autocomplete="off"
                                        >
                                        <div id="jraSuggestions" class="autocomplete-menu" role="listbox" aria-label="Rekomendasi jadwal retensi arsip">
                                            @forelse ($jraRecords as $record)
                                                <button
                                                    type="button"
                                                    class="autocomplete-item"
                                                    data-autocomplete-jra
                                                    data-jra="{{ $record['kode_jra'] }} - {{ $record['jenis_arsip'] }}"
                                                    data-aktif="{{ $record['masa_aktif'] }}"
                                                    data-inaktif="{{ $record['masa_inaktif'] }}"
                                                    data-keterangan="{{ $record['keterangan_akhir'] }}"
                                                    data-search="{{ strtolower($record['kode_jra'] . ' ' . $record['jenis_arsip'] . ' ' . $record['keterangan_akhir']) }}"
                                                >
                                                    <div>
                                                        <strong>{{ $record['kode_jra'] }} - {{ $record['jenis_arsip'] }}</strong>
                                                        <span> ({{ $record['masa_aktif'] }} Thn / {{ $record['masa_inaktif'] }} Thn &bull; {{ $record['keterangan_akhir'] }})</span>
                                                    </div>
                                                    <span class="autocomplete-item__pick">Pilih</span>
                                                </button>
                                            @empty
                                                <div class="table-empty">Belum menampilkan data</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        id="btnOpenJraModal"
                                        class="btn btn--brand btn--icon"
                                        title="Cari Jadwal Retensi Arsip"
                                        aria-label="Cari Jadwal Retensi Arsip"
                                    >
                                        <img src="{{ asset('assets/input-data/9d000.svg') }}" alt="" width="16" height="16" aria-hidden="true">
                                    </button>
                                </div>
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="masa_simpan_aktif">&bull; Masa Simpan Aktif</label>
                                <div class="input-suffix">
                                    <input
                                        type="number"
                                        min="0"
                                        id="masa_simpan_aktif"
                                        name="masa_simpan_aktif"
                                        class="form-control"
                                        value="{{ old('masa_simpan_aktif') }}"
                                    >
                                    <span class="input-suffix__unit">Tahun</span>
                                </div>
                            </div>

                            <div class="form-row">
                                <label class="form-label" for="masa_simpan_inaktif">&bull; Masa Simpan Inaktif</label>
                                <div class="input-suffix">
                                    <input
                                        type="number"
                                        min="0"
                                        id="masa_simpan_inaktif"
                                        name="masa_simpan_inaktif"
                                        class="form-control"
                                        value="{{ old('masa_simpan_inaktif') }}"
                                    >
                                    <span class="input-suffix__unit">Tahun</span>
                                </div>
                            </div>

                            <div class="form-row form-row--top">
                                <label class="form-label" for="keterangan_akhir">13. Keterangan Akhir</label>
                                <div>
                                    <select id="keterangan_akhir" name="keterangan_akhir" class="form-control">
                                        <option value="">Pilih keterangan akhir</option>
                                        @foreach (['Permanen', 'Musnah', 'Dinilai Kembali', 'Lainnya'] as $keteranganOption)
                                            <option value="{{ $keteranganOption }}" @selected(old('keterangan_akhir') === $keteranganOption)>
                                                {{ $keteranganOption }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        id="keteranganLainnyaWrap"
                                        style="margin-top: var(--space-2); display: {{ old('keterangan_akhir') === 'Lainnya' ? 'block' : 'none' }};"
                                    >
                                        <input
                                            type="text"
                                            id="keterangan_akhir_lainnya"
                                            name="keterangan_akhir_lainnya"
                                            class="form-control"
                                            placeholder="Tuliskan keterangan akhir lainnya..."
                                            value="{{ old('keterangan_akhir_lainnya') }}"
                                        >
                                    </div>
                                    <p class="form-hint">Terisi otomatis dari JRA, namun tetap dapat diubah secara manual.</p>
                                    <p id="retentionScheduleHint" class="form-hint" style="display: none; margin-top: 6px; color: var(--color-primary);"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        {{-- Tombol Aksi Bawah --}}
        <div class="form-actions">
            <button type="reset" id="btnResetForm" class="btn btn--muted btn--lg">RESET</button>
            <button type="submit" name="status_simpan" value="draft" class="btn btn--soft btn--lg">DRAFT</button>
            <button type="submit" name="status_simpan" value="final" class="btn btn--primary btn--lg">SIMPAN</button>
        </div>
    </form>

    {{-- Modal: Tambah Berkas --}}
    <div id="modalBerkas" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalBerkasTitle">
        <div class="modal">
            <div class="modal__header">
                <h3 id="modalBerkasTitle" class="modal__title">TAMBAH BERKAS</h3>
                <button type="button" class="modal__close" data-close-modal="modalBerkas" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <p class="modal__subtitle">Masukkan informasi sederhana tanpa mengunggah file asli.</p>
                <input type="hidden" id="editingBerkasIndex" value="">
                <div class="form-group">
                    <label class="form-label" for="inputNamaBerkas">Nama Berkas<span class="form-required">*</span></label>
                    <input type="text" id="inputNamaBerkas" class="form-control" placeholder="Contoh: Proposal Kegiatan" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="inputTanggalBerkas">Tanggal</label>
                    <input type="date" id="inputTanggalBerkas" class="form-control">
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary btn--sm" data-close-modal="modalBerkas">BATAL</button>
                <button type="button" id="btnSaveBerkas" class="btn btn--primary btn--sm">SIMPAN</button>
            </div>
        </div>
    </div>

    {{-- Modal: Tambah Isi Berkas Arsip --}}
    <div id="modalIsiBerkas" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalIsiBerkasTitle">
        <div class="modal">
            <div class="modal__header">
                <h3 id="modalIsiBerkasTitle" class="modal__title">TAMBAH ISI BERKAS ARSIP</h3>
                <button type="button" class="modal__close" data-close-modal="modalIsiBerkas" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <p class="modal__subtitle">Masukkan informasi sederhana tanpa mengunggah file asli.</p>
                <input type="hidden" id="editingIsiIndex" value="">
                <div class="form-group">
                    <label class="form-label" for="inputJudulIsiBerkas">Judul Isi Berkas<span class="form-required">*</span></label>
                    <input type="text" id="inputJudulIsiBerkas" class="form-control" placeholder="Contoh: Surat Tugas Tim Penyusun" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="inputJumlahItemIsi">Jumlah Item</label>
                        <input type="number" min="1" id="inputJumlahItemIsi" class="form-control" value="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inputTanggalIsi">Tanggal</label>
                        <input type="date" id="inputTanggalIsi" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary btn--sm" data-close-modal="modalIsiBerkas">BATAL</button>
                <button type="button" id="btnSaveIsiBerkas" class="btn btn--primary btn--sm">SIMPAN</button>
            </div>
        </div>
    </div>

    {{-- Modal: Lookup Kode Klasifikasi --}}
    <div id="modalKlasifikasi" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalKlasifikasiTitle">
        <div class="modal modal--lg">
            <div class="modal__header">
                <h3 id="modalKlasifikasiTitle" class="modal__title">DAFTAR KODE KLASIFIKASI ARSIP</h3>
                <button type="button" class="modal__close" data-close-modal="modalKlasifikasi" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <div class="modal-search">
                    <label class="modal-search__label" for="filterKlasifikasi">Pencarian</label>
                    <input type="text" id="filterKlasifikasi" class="form-control" placeholder="Ketik kode atau nama klasifikasi arsip...">
                    <button type="button" id="btnSearchKlasifikasi" class="btn btn--brand btn--sm">
                        <img src="{{ asset('assets/input-data/9d000.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                        <span>CARI</span>
                    </button>
                </div>

                <div class="modal-table-card">
                    <div class="table-wrap table-wrap--flush">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 48px;">No.</th>
                                    <th>Kode Klasifikasi</th>
                                    <th>Klasifikasi Arsip</th>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="klasifikasiTableBody">
                                @forelse ($klasifikasiRecords as $index => $record)
                                    <tr
                                        data-lookup-row
                                        data-search="{{ strtolower($record['kode_klasifikasi'] . ' ' . $record['nama_klasifikasi'] . ' ' . $record['uraian']) }}"
                                    >
                                        <td class="text-center" data-row-number>{{ $index + 1 }}</td>
                                        <td>{{ $record['kode_klasifikasi'] }}</td>
                                        <td>{{ $record['nama_klasifikasi'] }}</td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn--choose"
                                                data-select-klasifikasi
                                                data-kode="{{ $record['kode_klasifikasi'] }}"
                                            >
                                                PILIH
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-lookup-empty="1">
                                        <td colspan="4" class="table-empty">Belum menampilkan data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        @php
                            $totalKlasifikasi = count($klasifikasiRecords);
                        @endphp
                        <span id="klasifikasiSummary">Menampilkan {{ $totalKlasifikasi > 0 ? '1 - ' . $totalKlasifikasi : '0' }} dari {{ $totalKlasifikasi }} data</span>
                        <div id="klasifikasiPagination" class="pagination" aria-label="Paginasi kode klasifikasi">
                            <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                            <button type="button" class="page-btn is-active" aria-current="page">1</button>
                            <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: Lookup Jadwal Retensi Arsip --}}
    <div id="modalJra" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalJraTitle">
        <div class="modal modal--lg">
            <div class="modal__header">
                <h3 id="modalJraTitle" class="modal__title">DAFTAR JADWAL RETENSI ARSIP</h3>
                <button type="button" class="modal__close" data-close-modal="modalJra" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <div class="modal-search">
                    <label class="modal-search__label" for="filterJra">Pencarian</label>
                    <input type="text" id="filterJra" class="form-control" placeholder="Ketik kode JRA atau jenis arsip...">
                    <button type="button" id="btnSearchJra" class="btn btn--brand btn--sm">
                        <img src="{{ asset('assets/input-data/9d000.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                        <span>CARI</span>
                    </button>
                </div>

                <div class="modal-table-card">
                    <div class="table-wrap table-wrap--flush">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 48px;">No.</th>
                                    <th>Kode JRA</th>
                                    <th>Jenis Arsip</th>
                                    <th>Masa Aktif</th>
                                    <th>Masa Inaktif</th>
                                    <th>Keterangan Akhir</th>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="jraTableBody">
                                @forelse ($jraRecords as $index => $record)
                                    <tr
                                        data-lookup-row
                                        data-search="{{ strtolower($record['kode_jra'] . ' ' . $record['jenis_arsip'] . ' ' . $record['keterangan_akhir']) }}"
                                    >
                                        <td class="text-center" data-row-number>{{ $index + 1 }}</td>
                                        <td>{{ $record['kode_jra'] }}</td>
                                        <td>{{ $record['jenis_arsip'] }}</td>
                                        <td>{{ $record['masa_aktif'] }} Tahun</td>
                                        <td>{{ $record['masa_inaktif'] }} Tahun</td>
                                        <td>{{ $record['keterangan_akhir'] }}</td>
                                        <td class="text-center">
                                            <button
                                                type="button"
                                                class="btn btn--choose"
                                                data-select-jra
                                                data-jra="{{ $record['kode_jra'] }} - {{ $record['jenis_arsip'] }}"
                                                data-aktif="{{ $record['masa_aktif'] }}"
                                                data-inaktif="{{ $record['masa_inaktif'] }}"
                                                data-keterangan="{{ $record['keterangan_akhir'] }}"
                                            >
                                                PILIH
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-lookup-empty="1">
                                        <td colspan="7" class="table-empty">Belum menampilkan data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        @php
                            $totalJra = count($jraRecords);
                        @endphp
                        <span id="jraSummary">Menampilkan {{ $totalJra > 0 ? '1 - ' . $totalJra : '0' }} dari {{ $totalJra }} data</span>
                        <div id="jraPagination" class="pagination" aria-label="Paginasi jadwal retensi arsip">
                            <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                            <button type="button" class="page-btn is-active" aria-current="page">1</button>
                            <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');
    const arsipForm = document.getElementById('arsipForm');
    const btnAddItem = document.getElementById('btnAddItem');
    const btnAddItemLabel = document.getElementById('btnAddItemLabel');
    const editIconUrl = arsipForm ? arsipForm.dataset.editIcon : '';
    const deleteIconUrl = arsipForm ? arsipForm.dataset.deleteIcon : '';

    const modalBerkasTitle = document.getElementById('modalBerkasTitle');
    const editingBerkasIndexInput = document.getElementById('editingBerkasIndex');
    const inputNamaBerkas = document.getElementById('inputNamaBerkas');
    const inputTanggalBerkas = document.getElementById('inputTanggalBerkas');

    const modalIsiBerkasTitle = document.getElementById('modalIsiBerkasTitle');
    const editingIsiIndexInput = document.getElementById('editingIsiIndex');
    const inputJudulIsiBerkas = document.getElementById('inputJudulIsiBerkas');
    const inputJumlahItemIsi = document.getElementById('inputJumlahItemIsi');
    const inputTanggalIsi = document.getElementById('inputTanggalIsi');

    const berkasInput = document.getElementById('daftarBerkasInput');
    const isiBerkasInput = document.getElementById('daftarIsiBerkasInput');
    const judulArsipInput = document.getElementById('judul_arsip');

    const berkasBody = document.getElementById('berkasTableBody');
    const isiBerkasBody = document.getElementById('isiBerkasTableBody');
    const isiBerkasSummary = document.getElementById('isiBerkasSummary');
    const isiBerkasPagination = document.getElementById('isiBerkasPagination');

    const ISI_PAGE_SIZE = 5;
    let activeTab = 'panel-berkas';
    let isiCurrentPage = 1;
    let berkasList = safeParse(berkasInput.value);
    let isiBerkasList = safeParse(isiBerkasInput.value);

    function safeParse(raw) {
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.add('is-open');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.classList.remove('is-open');
    }

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (event) => {
            if (event.target === backdrop) backdrop.classList.remove('is-open');
        });
    });

    function syncActionButtonState() {
        if (activeTab === 'panel-berkas') {
            btnAddItemLabel.textContent = 'Tambah Berkas';
            btnAddItem.disabled = berkasList.length >= 1;
            btnAddItem.title = berkasList.length >= 1
                ? 'Hanya dapat menginput 1 Daftar Berkas'
                : 'Tambah Berkas';
        } else {
            btnAddItemLabel.textContent = 'Tambah Isi Berkas';
            btnAddItem.disabled = berkasList.length === 0;
            btnAddItem.title = berkasList.length === 0
                ? 'Tambahkan Daftar Berkas terlebih dahulu'
                : 'Tambah Isi Berkas';
        }
    }

    // Tab switching
    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeTab = btn.dataset.tabTarget;
            tabButtons.forEach((b) => {
                const isActive = b === btn;
                b.classList.toggle('is-active', isActive);
                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            tabPanels.forEach((panel) => {
                panel.classList.toggle('is-active', panel.id === activeTab);
            });
            syncActionButtonState();
        });
    });

    btnAddItem.addEventListener('click', () => {
        if (btnAddItem.disabled) return;

        if (activeTab === 'panel-berkas') {
            modalBerkasTitle.textContent = 'TAMBAH BERKAS';
            editingBerkasIndexInput.value = '';
            inputNamaBerkas.value = '';
            inputTanggalBerkas.value = '';
            openModal('modalBerkas');
            inputNamaBerkas.focus();
        } else {
            if (berkasList.length === 0) return;
            modalIsiBerkasTitle.textContent = 'TAMBAH ISI BERKAS ARSIP';
            editingIsiIndexInput.value = '';
            inputJudulIsiBerkas.value = '';
            inputJumlahItemIsi.value = '1';
            inputTanggalIsi.value = '';
            openModal('modalIsiBerkas');
            inputJudulIsiBerkas.focus();
        }
    });

    function syncJudulArsip() {
        if (berkasList.length === 1) {
            judulArsipInput.value = berkasList[0].namaBerkas;
            judulArsipInput.readOnly = true;
            judulArsipInput.setCustomValidity('');
        } else {
            judulArsipInput.value = '';
        }
    }

    if (judulArsipInput) {
        ['beforeinput', 'paste', 'drop'].forEach((evt) => {
            judulArsipInput.addEventListener(evt, (event) => event.preventDefault());
        });
        judulArsipInput.addEventListener('blur', () => {
            judulArsipInput.readOnly = true;
        });
    }

    function getTotalIsiItems() {
        return isiBerkasList.reduce((total, item) => total + Math.max(1, Number(item.jumlahItem) || 1), 0);
    }

    function renderBerkas() {
        if (berkasList.length === 1) {
            berkasList[0].jumlahItem = getTotalIsiItems();
        }

        berkasInput.value = JSON.stringify(berkasList);
        syncJudulArsip();
        syncActionButtonState();

        if (berkasList.length === 0) {
            berkasBody.innerHTML = '<tr><td colspan="6" class="table-empty">Belum menampilkan data</td></tr>';
            return;
        }

        berkasBody.innerHTML = berkasList.map((item, idx) => `
            <tr>
                <td>${idx + 1}</td>
                <td>${escapeHtml(item.noBerkas)}</td>
                <td>${escapeHtml(item.namaBerkas)}</td>
                <td class="text-center">${escapeHtml(String(item.jumlahItem))}</td>
                <td>${escapeHtml(item.tanggal || '-')}</td>
                <td class="text-center">
                    <div class="table-actions">
                        <button type="button" class="btn btn--ghost-primary" data-edit-berkas="${idx}" title="Edit berkas" aria-label="Edit berkas">
                            <img src="${editIconUrl}" alt="" width="16" height="16">
                        </button>
                        <button type="button" class="btn btn--ghost-danger" data-remove-berkas="${idx}" title="Hapus berkas" aria-label="Hapus berkas">
                            <img src="${deleteIconUrl}" alt="" width="16" height="16">
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');

        berkasBody.querySelectorAll('[data-edit-berkas]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.dataset.editBerkas);
                const item = berkasList[idx];
                if (!item) return;

                modalBerkasTitle.textContent = 'EDIT BERKAS';
                editingBerkasIndexInput.value = String(idx);
                inputNamaBerkas.value = item.namaBerkas;
                inputTanggalBerkas.value = item.tanggal || '';
                openModal('modalBerkas');
                inputNamaBerkas.focus();
            });
        });

        berkasBody.querySelectorAll('[data-remove-berkas]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const ok = await window.AppDialog.confirm({
                    title: 'Hapus Berkas?',
                    message: 'Apakah Anda yakin ingin menghapus berkas ini beserta daftar isi berkasnya?',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal',
                    tone: 'danger',
                });
                if (!ok) return;

                berkasList.splice(Number(btn.dataset.removeBerkas), 1);
                isiBerkasList = [];
                renderIsiBerkas();
                renderBerkas();
                window.AppDialog.success('Daftar berkas berhasil dihapus.');
            });
        });
    }

    function renderIsiPagination(totalPages) {
        if (!isiBerkasPagination) return;

        const prevDisabled = isiCurrentPage <= 1 ? 'disabled' : '';
        const nextDisabled = isiCurrentPage >= totalPages ? 'disabled' : '';
        let html = `<button type="button" class="page-btn" data-isi-page="${isiCurrentPage - 1}" ${prevDisabled} aria-label="Halaman sebelumnya">«</button>`;

        for (let p = 1; p <= totalPages; p += 1) {
            const activeClass = p === isiCurrentPage ? 'is-active' : '';
            const currentAttr = p === isiCurrentPage ? 'aria-current="page"' : '';
            html += `<button type="button" class="page-btn ${activeClass}" data-isi-page="${p}" ${currentAttr}>${p}</button>`;
        }

        html += `<button type="button" class="page-btn" data-isi-page="${isiCurrentPage + 1}" ${nextDisabled} aria-label="Halaman berikutnya">»</button>`;
        isiBerkasPagination.innerHTML = html;

        isiBerkasPagination.querySelectorAll('[data-isi-page]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (btn.disabled) return;
                isiCurrentPage = Number(btn.dataset.isiPage);
                renderIsiBerkas();
            });
        });
    }

    function renderIsiBerkas() {
        isiBerkasInput.value = JSON.stringify(isiBerkasList);
        syncActionButtonState();

        if (isiBerkasList.length === 0) {
            isiCurrentPage = 1;
            const emptyMsg = berkasList.length === 0
                ? 'Belum menampilkan data. Tambahkan Daftar Berkas terlebih dahulu.'
                : 'Belum menampilkan data';
            isiBerkasBody.innerHTML = `<tr><td colspan="6" class="table-empty">${emptyMsg}</td></tr>`;
            isiBerkasSummary.textContent = 'Menampilkan 1 - 0 dari 0 data';
            renderIsiPagination(1);
            return;
        }

        const totalPages = Math.max(1, Math.ceil(isiBerkasList.length / ISI_PAGE_SIZE));
        if (isiCurrentPage > totalPages) isiCurrentPage = totalPages;

        const startIdx = (isiCurrentPage - 1) * ISI_PAGE_SIZE;
        const pageItems = isiBerkasList.slice(startIdx, startIdx + ISI_PAGE_SIZE);

        isiBerkasBody.innerHTML = pageItems.map((item, offset) => {
            const idx = startIdx + offset;
            return `
            <tr>
                <td>${idx + 1}</td>
                <td>${escapeHtml(String(idx + 1).padStart(3, '0'))}</td>
                <td>${escapeHtml(item.judul)}</td>
                <td class="text-center">${escapeHtml(String(item.jumlahItem))}</td>
                <td>${escapeHtml(item.tanggal || '-')}</td>
                <td class="text-center">
                    <div class="table-actions">
                        <button type="button" class="btn btn--ghost-primary" data-edit-isi="${idx}" title="Edit isi berkas" aria-label="Edit isi berkas">
                            <img src="${editIconUrl}" alt="" width="16" height="16">
                        </button>
                        <button type="button" class="btn btn--ghost-danger" data-remove-isi="${idx}" title="Hapus isi berkas" aria-label="Hapus isi berkas">
                            <img src="${deleteIconUrl}" alt="" width="16" height="16">
                        </button>
                    </div>
                </td>
            </tr>
        `;
        }).join('');

        isiBerkasSummary.textContent = `Menampilkan ${startIdx + 1} - ${startIdx + pageItems.length} dari ${isiBerkasList.length} data`;
        renderIsiPagination(totalPages);

        isiBerkasBody.querySelectorAll('[data-edit-isi]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.dataset.editIsi);
                const item = isiBerkasList[idx];
                if (!item) return;

                modalIsiBerkasTitle.textContent = 'EDIT ISI BERKAS ARSIP';
                editingIsiIndexInput.value = String(idx);
                inputJudulIsiBerkas.value = item.judul;
                inputJumlahItemIsi.value = String(item.jumlahItem);
                inputTanggalIsi.value = item.tanggal || '';
                openModal('modalIsiBerkas');
                inputJudulIsiBerkas.focus();
            });
        });

        isiBerkasBody.querySelectorAll('[data-remove-isi]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const ok = await window.AppDialog.confirm({
                    title: 'Hapus Isi Berkas?',
                    message: 'Apakah Anda yakin ingin menghapus item isi berkas ini?',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal',
                    tone: 'danger',
                });
                if (!ok) return;

                isiBerkasList.splice(Number(btn.dataset.removeIsi), 1);
                renderIsiBerkas();
                renderBerkas();
                window.AppDialog.success('Isi berkas berhasil dihapus.');
            });
        });
    }

    document.getElementById('btnSaveBerkas').addEventListener('click', () => {
        const namaBerkas = inputNamaBerkas.value.trim();
        const tanggal = inputTanggalBerkas.value;

        if (!namaBerkas) {
            inputNamaBerkas.value = '';
            inputNamaBerkas.reportValidity();
            return;
        }

        const editingIdx = editingBerkasIndexInput.value !== '' ? Number(editingBerkasIndexInput.value) : null;
        if (editingIdx !== null && berkasList[editingIdx]) {
            berkasList[editingIdx].namaBerkas = namaBerkas;
            berkasList[editingIdx].tanggal = tanggal;
            renderBerkas();
            renderIsiBerkas();
            closeModal('modalBerkas');
        } else if (berkasList.length === 0) {
            berkasList.push({
                noBerkas: '001',
                namaBerkas,
                jumlahItem: getTotalIsiItems(),
                tanggal,
            });
            renderBerkas();
            renderIsiBerkas();
            closeModal('modalBerkas');
        }
    });

    document.getElementById('btnSaveIsiBerkas').addEventListener('click', () => {
        if (berkasList.length === 0) return;

        const judul = inputJudulIsiBerkas.value.trim();
        const jumlahItem = Math.max(1, Number(inputJumlahItemIsi.value) || 1);
        const tanggal = inputTanggalIsi.value;

        if (!judul) {
            inputJudulIsiBerkas.value = '';
            inputJudulIsiBerkas.reportValidity();
            return;
        }

        const editingIdx = editingIsiIndexInput.value !== '' ? Number(editingIsiIndexInput.value) : null;
        if (editingIdx !== null && isiBerkasList[editingIdx]) {
            isiBerkasList[editingIdx] = { judul, jumlahItem, tanggal };
            renderIsiBerkas();
            renderBerkas();
            closeModal('modalIsiBerkas');
        } else {
            isiBerkasList.push({ judul, jumlahItem, tanggal });
            isiCurrentPage = Math.max(1, Math.ceil(isiBerkasList.length / ISI_PAGE_SIZE));
            renderIsiBerkas();
            renderBerkas();
            closeModal('modalIsiBerkas');
        }
    });

    function initLookupModal({
        modalId,
        openButtonId,
        filterInputId,
        searchButtonId,
        tbodyId,
        summaryId,
        paginationId,
        colCount,
        pageSize = 10,
    }) {
        const openBtn = document.getElementById(openButtonId);
        const filterInput = document.getElementById(filterInputId);
        const searchBtn = document.getElementById(searchButtonId);
        const tbody = document.getElementById(tbodyId);
        const summaryEl = document.getElementById(summaryId);
        const paginationEl = document.getElementById(paginationId);

        if (!tbody) return;

        const allRows = Array.from(tbody.querySelectorAll('[data-lookup-row]'));
        let emptyRow = tbody.querySelector('[data-lookup-empty]');
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.dataset.lookupEmpty = '1';
            emptyRow.innerHTML = `<td colspan="${colCount}" class="table-empty">Belum menampilkan data</td>`;
            emptyRow.style.display = 'none';
            tbody.appendChild(emptyRow);
        }

        let currentPage = 1;

        function render() {
            const query = (filterInput ? filterInput.value : '').trim().toLowerCase();
            const matchedRows = allRows.filter((row) => (row.dataset.search || '').includes(query));
            const total = matchedRows.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * pageSize;
            const endIdx = Math.min(startIdx + pageSize, total);

            allRows.forEach((row) => {
                row.style.display = 'none';
            });

            if (total === 0) {
                emptyRow.style.display = '';
                summaryEl.textContent = 'Menampilkan 0 dari 0 data';
            } else {
                emptyRow.style.display = 'none';
                matchedRows.slice(startIdx, endIdx).forEach((row, offset) => {
                    row.style.display = '';
                    const numCell = row.querySelector('[data-row-number]');
                    if (numCell) numCell.textContent = String(startIdx + offset + 1);
                });
                summaryEl.textContent = `Menampilkan ${startIdx + 1} - ${endIdx} dari ${total} data`;
            }

            if (paginationEl) {
                const pages = [];
                pages.push(`<button type="button" class="page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''} aria-label="Halaman sebelumnya">«</button>`);
                for (let p = 1; p <= totalPages; p += 1) {
                    pages.push(`<button type="button" class="page-btn ${p === currentPage ? 'is-active' : ''}" data-page="${p}" ${p === currentPage ? 'aria-current="page"' : ''}>${p}</button>`);
                }
                pages.push(`<button type="button" class="page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''} aria-label="Halaman berikutnya">»</button>`);
                paginationEl.innerHTML = pages.join('');
                paginationEl.querySelectorAll('[data-page]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = Number(btn.dataset.page);
                        if (target >= 1 && target <= totalPages) {
                            currentPage = target;
                            render();
                        }
                    });
                });
            }
        }

        const triggerSearch = () => {
            currentPage = 1;
            render();
        };

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                openModal(modalId);
                render();
                if (filterInput) filterInput.focus();
            });
        }
        if (filterInput) filterInput.addEventListener('input', triggerSearch);
        if (searchBtn) searchBtn.addEventListener('click', triggerSearch);
    }

    initLookupModal({
        modalId: 'modalKlasifikasi',
        openButtonId: 'btnOpenKlasifikasiModal',
        filterInputId: 'filterKlasifikasi',
        searchButtonId: 'btnSearchKlasifikasi',
        tbodyId: 'klasifikasiTableBody',
        summaryId: 'klasifikasiSummary',
        paginationId: 'klasifikasiPagination',
        colCount: 4,
    });

    document.querySelectorAll('[data-select-klasifikasi]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('kode_klasifikasi').value = btn.dataset.kode;
            closeModal('modalKlasifikasi');
        });
    });

    const keteranganAkhirSelect = document.getElementById('keterangan_akhir');
    const keteranganLainnyaWrap = document.getElementById('keteranganLainnyaWrap');
    const keteranganLainnyaInput = document.getElementById('keterangan_akhir_lainnya');

    function syncKeteranganLainnya(shouldFocus = false) {
        if (!keteranganAkhirSelect || !keteranganLainnyaWrap || !keteranganLainnyaInput) return;

        const isLainnya = keteranganAkhirSelect.value === 'Lainnya';
        keteranganLainnyaWrap.style.display = isLainnya ? 'block' : 'none';
        keteranganLainnyaInput.required = isLainnya;

        if (isLainnya && shouldFocus) {
            keteranganLainnyaInput.focus();
        } else if (!isLainnya) {
            keteranganLainnyaInput.value = '';
        }
    }

    if (keteranganAkhirSelect) {
        keteranganAkhirSelect.addEventListener('change', () => syncKeteranganLainnya(true));
        syncKeteranganLainnya(false);
    }

    const kurunAwalInput = document.getElementById('kurun_waktu_awal');
    const kurunAkhirInput = document.getElementById('kurun_waktu_akhir');
    const masaAktifInput = document.getElementById('masa_simpan_aktif');
    const masaInaktifInput = document.getElementById('masa_simpan_inaktif');
    const retentionScheduleHint = document.getElementById('retentionScheduleHint');

    function updateRetentionHint() {
        if (!retentionScheduleHint) return;

        const rawAktif = masaAktifInput ? masaAktifInput.value.trim() : '';
        if (rawAktif === '') {
            retentionScheduleHint.style.display = 'none';
            retentionScheduleHint.textContent = '';
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const rawYear = Number((kurunAkhirInput && kurunAkhirInput.value.trim()) || (kurunAwalInput && kurunAwalInput.value.trim()) || today.getFullYear());
        const baseYear = rawYear >= 1900 && rawYear <= 2100 ? rawYear : today.getFullYear();
        const masaAktif = Math.max(0, Number(rawAktif) || 0);
        const rawInaktif = masaInaktifInput ? masaInaktifInput.value.trim() : '';
        const masaInaktif = rawInaktif !== '' ? Math.max(0, Number(rawInaktif) || 0) : null;

        const activeEnd = new Date(baseYear + masaAktif, today.getMonth(), today.getDate());
        const msPerDay = 86400000;
        const activeDaysLeft = Math.round((activeEnd.getTime() - today.getTime()) / msPerDay);

        if (activeDaysLeft <= 0) {
            let msg = 'Terhitung hingga hari ini masa simpan aktif sudah berakhir. Arsip akan otomatis dimasukkan ke Arsip Inaktif';
            if (masaInaktif !== null) {
                const inactiveEnd = new Date(baseYear + masaAktif + masaInaktif, today.getMonth(), today.getDate());
                const inaktifDaysLeft = Math.round((inactiveEnd.getTime() - today.getTime()) / msPerDay);
                msg += ` (sisa waktu inaktif: ${inaktifDaysLeft > 0 ? `${inaktifDaysLeft} Hari` : 'Berakhir'}).`;
            } else {
                msg += '.';
            }
            retentionScheduleHint.textContent = msg;
            retentionScheduleHint.style.color = '#b45309';
            retentionScheduleHint.style.display = 'block';
        } else {
            let msg = `Perkiraan sisa masa simpan aktif: ${activeDaysLeft} Hari.`;
            if (masaInaktif !== null) {
                msg += ` Masa simpan inaktif: ${masaInaktif} Tahun.`;
            }
            retentionScheduleHint.textContent = msg;
            retentionScheduleHint.style.color = 'var(--color-primary)';
            retentionScheduleHint.style.display = 'block';
        }
    }

    [kurunAwalInput, kurunAkhirInput, masaAktifInput, masaInaktifInput].forEach((el) => {
        if (el) el.addEventListener('input', updateRetentionHint);
    });

    function applyJraSelection({ jra, aktif, inaktif, keterangan }) {
        document.getElementById('jadwal_retensi_arsip').value = jra || '';
        document.getElementById('masa_simpan_aktif').value = aktif ?? '';
        document.getElementById('masa_simpan_inaktif').value = inaktif ?? '';

        const jraKeterangan = (keterangan || '').trim();
        if (keteranganAkhirSelect) {
            const standardOptions = ['Permanen', 'Musnah', 'Dinilai Kembali'];
            if (standardOptions.includes(jraKeterangan)) {
                keteranganAkhirSelect.value = jraKeterangan;
                syncKeteranganLainnya(false);
            } else if (jraKeterangan !== '') {
                keteranganAkhirSelect.value = 'Lainnya';
                syncKeteranganLainnya(false);
                if (keteranganLainnyaInput) keteranganLainnyaInput.value = jraKeterangan;
            }
        }
        updateRetentionHint();
    }

    function setupAutocomplete(inputId, menuId, itemSelector, onSelect) {
        const input = document.getElementById(inputId);
        const menu = document.getElementById(menuId);
        if (!input || !menu) return;

        const items = Array.from(menu.querySelectorAll(itemSelector));
        let emptyEl = menu.querySelector('[data-autocomplete-empty]');
        if (!emptyEl && items.length > 0) {
            emptyEl = document.createElement('div');
            emptyEl.className = 'table-empty';
            emptyEl.dataset.autocompleteEmpty = '1';
            emptyEl.textContent = 'Belum menampilkan data';
            emptyEl.style.display = 'none';
            menu.appendChild(emptyEl);
        }

        function filterAndOpen() {
            const query = input.value.trim().toLowerCase();
            let visible = 0;
            items.forEach((item) => {
                const matches = (item.dataset.search || '').includes(query);
                item.style.display = matches ? 'flex' : 'none';
                if (matches) visible += 1;
            });
            if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
            menu.classList.add('is-open');
        }

        input.addEventListener('click', filterAndOpen);
        input.addEventListener('focus', filterAndOpen);
        input.addEventListener('input', filterAndOpen);

        items.forEach((item) => {
            item.addEventListener('click', () => {
                onSelect(item);
                menu.classList.remove('is-open');
            });
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest(`#${menuId}`) && event.target !== input) {
                menu.classList.remove('is-open');
            }
        });
    }

    setupAutocomplete('kode_klasifikasi', 'klasifikasiSuggestions', '[data-autocomplete-klasifikasi]', (item) => {
        document.getElementById('kode_klasifikasi').value = item.dataset.kode;
    });

    setupAutocomplete('jadwal_retensi_arsip', 'jraSuggestions', '[data-autocomplete-jra]', (item) => {
        applyJraSelection({
            jra: item.dataset.jra,
            aktif: item.dataset.aktif,
            inaktif: item.dataset.inaktif,
            keterangan: item.dataset.keterangan,
        });
    });

    // Lookup JRA (mengisi keterangan akhir otomatis, tetap bisa diubah manual)
    initLookupModal({
        modalId: 'modalJra',
        openButtonId: 'btnOpenJraModal',
        filterInputId: 'filterJra',
        searchButtonId: 'btnSearchJra',
        tbodyId: 'jraTableBody',
        summaryId: 'jraSummary',
        paginationId: 'jraPagination',
        colCount: 7,
    });

    document.querySelectorAll('[data-select-jra]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyJraSelection({
                jra: btn.dataset.jra,
                aktif: btn.dataset.aktif,
                inaktif: btn.dataset.inaktif,
                keterangan: btn.dataset.keterangan,
            });
            closeModal('modalJra');
        });
    });

    // Wajib ada Daftar Berkas & Judul Arsip sebelum SIMPAN (gunakan validasi native browser)
    if (arsipForm) {
        arsipForm.addEventListener('submit', (event) => {
            const submitter = event.submitter;
            const isDraft = submitter && submitter.value === 'draft';
            if (isDraft) return;

            if (berkasList.length === 0 || !judulArsipInput.value.trim()) {
                event.preventDefault();
                judulArsipInput.readOnly = false;
                judulArsipInput.setCustomValidity('');
                judulArsipInput.reportValidity();
            }
        });
    }

    // Reset form including dynamic tables
    document.getElementById('btnResetForm').addEventListener('click', () => {
        berkasList = [];
        isiBerkasList = [];
        isiCurrentPage = 1;
        if (keteranganAkhirSelect) keteranganAkhirSelect.value = '';
        if (judulArsipInput) {
            judulArsipInput.readOnly = true;
            judulArsipInput.setCustomValidity('');
        }
        syncKeteranganLainnya(false);
        updateRetentionHint();
        renderBerkas();
        renderIsiBerkas();
    });

    // Live clock on heading
    const clockEl = document.getElementById('liveClock');
    if (clockEl) {
        setInterval(() => {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            clockEl.textContent = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
        }, 1000);
    }

    renderBerkas();
    renderIsiBerkas();
});
</script>
@endpush
