@extends('layouts.app')

@section('title', 'Detail Arsip | Arsip BRMP Agroklimat')

@section('content')
    @php
        $badgeClass = match ($record['status']) {
            'Akan Berakhir' => 'badge--warning',
            'Berakhir' => 'badge--danger',
            default => 'badge--success',
        };
        $isiCount = count($record['isi_berkas']);
    @endphp

    <div class="page-stack">
        <div>
            <a href="{{ route('arsip.aktif') }}" class="btn btn--secondary btn--sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                <span>Kembali ke Arsip Aktif</span>
            </a>
        </div>

        <section class="card page-banner">
            <div class="page-banner__main">
                <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                    @include('partials.nav-icon', ['name' => 'arsip-aktif', 'size' => 22])
                </div>
                <div>
                    <p class="page-banner__eyebrow">{{ $record['kode_klasifikasi'] }}</p>
                    <h1 class="page-banner__title">{{ $record['judul'] }}</h1>
                    <p class="page-banner__subtitle">Detail arsip dan daftar isi berkas</p>
                </div>
            </div>
            <span class="badge {{ $badgeClass }}">{{ $record['status'] }}</span>
        </section>

        @if ($errors->any())
            <div class="alert alert--info" role="alert" style="margin-bottom: 0;">
                <span>{{ $errors->first() }}</span>
                <button type="button" class="btn btn--secondary btn--sm" onclick="this.parentElement.remove()">Tutup</button>
            </div>
        @endif

        {{-- Informasi Arsip --}}
        <section class="card">
            <div class="card__header--light">
                <div>
                    <h2 class="card__title--dark">INFORMASI ARSIP</h2>
                    <p class="card__subtitle--muted">Data yang tersimpan dari formulir Input Data Arsip</p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-cell">
                    <p class="info-cell__label">Kode Klasifikasi</p>
                    <p class="info-cell__value">{{ $record['kode_klasifikasi'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Unit Kerja</p>
                    <p class="info-cell__value">{{ $record['unit_kerja'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Item / Jenis Arsip</p>
                    <p class="info-cell__value">{{ $record['item_jenis'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Kurun Waktu</p>
                    <p class="info-cell__value">{{ $record['tahun'] }}</p>
                </div>

                <div class="info-cell">
                    <p class="info-cell__label">Jumlah Arsip</p>
                    <p class="info-cell__value">{{ $record['jumlah_arsip'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Tingkat Perkembangan</p>
                    <p class="info-cell__value">{{ $record['tingkat_perkembangan'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Media Arsip</p>
                    <p class="info-cell__value">{{ $record['media_arsip'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Kondisi</p>
                    <p class="info-cell__value">{{ $record['kondisi'] }}</p>
                </div>

                <div class="info-cell">
                    <p class="info-cell__label">Tanggal Pencatatan</p>
                    <p class="info-cell__value">{{ $record['tanggal_pencatatan'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Status</p>
                    <p class="info-cell__value">{{ $record['status'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Keterangan Akhir</p>
                    <p class="info-cell__value">{{ $record['keterangan_akhir'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Keterangan Tambahan</p>
                    <p class="info-cell__value">{{ $record['keterangan_tambahan'] ?? '-' }}</p>
                </div>

                <div class="info-cell info-cell--span-2">
                    <p class="info-cell__label">Lokasi Simpan</p>
                    <p class="info-cell__value">{{ $record['lokasi_simpan'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Masa Simpan Aktif</p>
                    <p class="info-cell__value">{{ $record['masa_simpan_aktif'] }}</p>
                </div>
                <div class="info-cell info-cell--end">
                    <p class="info-cell__label">Masa Simpan Inaktif</p>
                    <p class="info-cell__value">{{ $record['masa_simpan_inaktif'] }}</p>
                </div>

                <div class="info-cell info-cell--last-row">
                    <p class="info-cell__label">Sisa Masa Aktif</p>
                    <p class="info-cell__value">{{ $record['sisa_aktif'] }}</p>
                </div>
                <div class="info-cell info-cell--span-3 info-cell--last-row" aria-hidden="true"></div>
            </div>
        </section>

        {{-- Daftar Isi Berkas --}}
        <section class="card">
            <div class="card__header--light">
                <div>
                    <h2 class="card__title--dark">DAFTAR ISI BERKAS</h2>
                    <p class="card__subtitle--muted">Seluruh isi dari berkas {{ $record['nama_berkas'] }}</p>
                </div>

                <div class="card__header-actions">
                    <button type="button" id="btnOpenTambahIsi" class="btn btn--secondary btn--sm">
                        Tambah Isi Berkas
                    </button>
                    <span class="badge badge--info">{{ $isiCount }} Dokumen</span>
                </div>
            </div>

            <div class="table-card-wrap">
                <div class="table-wrap">
                    <table class="data-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 54px;">No.</th>
                            <th class="text-center" style="width: 110px;">No. Item</th>
                            <th>Judul Isi Berkas</th>
                            <th class="text-center">Jumlah Item</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($record['isi_berkas'] as $itemIndex => $item)
                            @php
                                $itemJumlah = $item['jumlah_item'] ?? (int) (preg_replace('/\D+/', '', (string) ($item['jumlah'] ?? '1')) ?: 1);
                            @endphp
                            <tr>
                                <td class="text-center">{{ $itemIndex + 1 }}</td>
                                <td class="text-center">{{ $item['nomor_dokumen'] }}</td>
                                <td class="cell-wrap">{{ $item['uraian'] }}</td>
                                <td class="text-center">{{ $itemJumlah }}</td>
                                <td class="text-center">{{ $item['tanggal'] }}</td>
                                <td class="text-center">
                                    <div class="table-actions">
                                        <button
                                            type="button"
                                            class="btn btn--ghost-primary"
                                            data-edit-isi
                                            data-index="{{ $itemIndex }}"
                                            data-judul="{{ $item['uraian'] }}"
                                            data-jumlah="{{ $itemJumlah }}"
                                            data-tanggal="{{ $item['tanggal_raw'] }}"
                                            title="Edit"
                                            aria-label="Edit"
                                        >
                                            <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="16" height="16">
                                        </button>

                                        <form method="POST" action="{{ route('arsip.isi.destroy', [$record['id'], $itemIndex]) }}" data-confirm-delete="Apakah Anda yakin ingin menghapus item isi berkas ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn--ghost-danger" title="Hapus" aria-label="Hapus">
                                                <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="16" height="16">
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="table-empty">Belum menampilkan data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>

            <div class="table-footer">
                <span>Menampilkan {{ $isiCount }} isi berkas</span>
            </div>
        </section>
    </div>

    {{-- Modal: Tambah / Edit Isi Berkas Arsip --}}
    <div id="modalIsiBerkas" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalIsiTitle">
        <div class="modal">
            <div class="modal__header">
                <h3 id="modalIsiTitle" class="modal__title">TAMBAH ISI BERKAS ARSIP</h3>
                <button type="button" class="modal__close" id="btnCloseModalIsi" aria-label="Tutup">&times;</button>
            </div>

            <form method="POST" action="{{ route('arsip.isi.store', $record['id']) }}" data-confirm-edit-input="isi_editing_index" data-confirm-edit-message="Apakah Anda yakin ingin memperbarui item isi berkas ini?">
                @csrf
                <input type="hidden" name="editing_index" id="isi_editing_index" value="">

                <div class="modal__body">
                    <p class="modal__subtitle">Masukkan informasi sederhana tanpa mengunggah file asli.</p>

                    <div class="form-group">
                        <label class="form-label" for="judul_isi_berkas">Judul Isi Berkas</label>
                        <input
                            type="text"
                            id="judul_isi_berkas"
                            name="judul_isi_berkas"
                            class="form-control"
                            placeholder="Contoh: Surat Tugas Tim Penyusun"
                            required
                        >
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="isi_jumlah_item">Jumlah Item</label>
                            <input
                                type="number"
                                min="1"
                                id="isi_jumlah_item"
                                name="jumlah_item"
                                class="form-control"
                                value="1"
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="isi_tanggal">Tanggal</label>
                            <input
                                type="date"
                                id="isi_tanggal"
                                name="tanggal"
                                class="form-control"
                            >
                        </div>
                    </div>
                </div>

                <div class="modal__footer">
                    <button type="button" id="btnCancelModalIsi" class="btn btn--secondary btn--sm">BATAL</button>
                    <button type="submit" class="btn btn--primary btn--sm">SIMPAN</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalIsiBerkas');
    const modalTitle = document.getElementById('modalIsiTitle');
    const editingIndexInput = document.getElementById('isi_editing_index');
    const judulInput = document.getElementById('judul_isi_berkas');
    const jumlahInput = document.getElementById('isi_jumlah_item');
    const tanggalInput = document.getElementById('isi_tanggal');

    function openModal() {
        modal.classList.add('is-open');
    }

    function closeModal() {
        modal.classList.remove('is-open');
    }

    document.getElementById('btnOpenTambahIsi').addEventListener('click', () => {
        modalTitle.textContent = 'TAMBAH ISI BERKAS ARSIP';
        editingIndexInput.value = '';
        judulInput.value = '';
        jumlahInput.value = '1';
        tanggalInput.value = '';
        openModal();
        judulInput.focus();
    });

    document.querySelectorAll('[data-edit-isi]').forEach((btn) => {
        btn.addEventListener('click', () => {
            modalTitle.textContent = 'EDIT ISI BERKAS ARSIP';
            editingIndexInput.value = btn.dataset.index;
            judulInput.value = btn.dataset.judul;
            jumlahInput.value = btn.dataset.jumlah || '1';
            tanggalInput.value = btn.dataset.tanggal || '';
            openModal();
            judulInput.focus();
        });
    });

    document.getElementById('btnCloseModalIsi').addEventListener('click', closeModal);
    document.getElementById('btnCancelModalIsi').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
});
</script>
@endpush
