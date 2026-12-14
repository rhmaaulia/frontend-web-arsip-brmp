@extends('layouts.app')

@section('title', 'Detail Arsip Inaktif | Arsip BRMP Agroklimat')

@section('content')
    @php
        $from = (string) request()->query('from', 'inaktif');
        $sourceMeta = match ($from) {
            'usul-serah' => [
                'backRoute' => route('arsip.usul-serah'),
                'backLabel' => 'Kembali ke Usul Serah',
                'icon' => 'usul-serah',
                'status' => 'Usul Serah',
                'badgeClass' => 'badge--purple',
                'dateLabel' => 'Tanggal Usul Serah',
                'defaultJenis' => '-',
                'defaultJumlah' => '-',
            ],
            'usul-musnah' => [
                'backRoute' => route('arsip.usul-musnah'),
                'backLabel' => 'Kembali ke Usul Musnah',
                'icon' => 'usul-musnah',
                'status' => 'Usul Musnah',
                'badgeClass' => 'badge--danger',
                'dateLabel' => 'Tanggal Usul Musnah',
                'defaultJenis' => '-',
                'defaultJumlah' => '-',
            ],
            'arsip-serah' => [
                'backRoute' => route('arsip.serah'),
                'backLabel' => 'Kembali ke Arsip Serah',
                'icon' => 'arsip-serah',
                'status' => 'Arsip Serah',
                'badgeClass' => 'badge--info',
                'dateLabel' => 'Tanggal Serah',
                'defaultJenis' => '-',
                'defaultJumlah' => '-',
            ],
            'arsip-musnah' => [
                'backRoute' => route('arsip.musnah'),
                'backLabel' => 'Kembali ke Arsip Musnah',
                'icon' => 'arsip-musnah',
                'status' => 'Arsip Musnah',
                'badgeClass' => 'badge--neutral',
                'dateLabel' => 'Tanggal Musnah',
                'defaultJenis' => '-',
                'defaultJumlah' => '-',
            ],
            default => [
                'backRoute' => route('arsip.inaktif'),
                'backLabel' => 'Kembali ke Arsip Inaktif',
                'icon' => 'arsip-inaktif',
                'status' => 'Inaktif',
                'badgeClass' => 'badge--warning',
                'dateLabel' => 'Tanggal Pencatatan',
                'defaultJenis' => 'Dokumen BMN',
                'defaultJumlah' => '6 Berkas',
            ],
        };

        $detailKode = (string) request()->query('kode', '04.01.03');
        $detailJudul = (string) request()->query('judul', 'Administrasi Pengelolaan Barang Milik Negara');
        $detailTahun = (string) request()->query('tahun', '2023');
        $detailTanggal = (string) request()->query('tanggal', '27/05/2025');
        $detailKeterangan = (string) request()->query('keterangan', 'Permanen');
        $detailTambahan = (string) request()->query('keterangan_tambahan', '-');
        $detailLokasi = (string) request()->query('lokasi', 'Gedung B - Rak 1 - Boks 2 - Folder 03');
        $detailMasaInaktif = (string) request()->query('masa_inaktif', $from === 'inaktif' ? '2 Tahun' : '-');
        $detailSisaWaktu = (string) request()->query('sisa_waktu', $from === 'inaktif' ? '25 Hari' : '-');

        $isiBerkas = [
            [
                'nomor_dokumen' => '001',
                'uraian' => 'Surat pengantar dan lembar disposisi kegiatan',
                'jumlah_item' => 1,
                'tanggal_raw' => '2025-01-10',
                'tanggal' => '10 Januari 2025',
            ],
            [
                'nomor_dokumen' => '002',
                'uraian' => 'Kerangka acuan kerja pelaksanaan kegiatan',
                'jumlah_item' => 1,
                'tanggal_raw' => '2025-01-14',
                'tanggal' => '14 Januari 2025',
            ],
            [
                'nomor_dokumen' => '003',
                'uraian' => 'Notulen rapat koordinasi dan daftar hadir',
                'jumlah_item' => 1,
                'tanggal_raw' => '2025-01-21',
                'tanggal' => '21 Januari 2025',
            ],
            [
                'nomor_dokumen' => '004',
                'uraian' => 'Laporan hasil pelaksanaan kegiatan',
                'jumlah_item' => 1,
                'tanggal_raw' => '2025-02-28',
                'tanggal' => '28 Februari 2025',
            ],
        ];
    @endphp

    <div class="page-stack">
        <div>
            <a href="{{ $sourceMeta['backRoute'] }}" class="btn btn--secondary btn--sm">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12 19 5 12 12 5"/>
                </svg>
                <span>{{ $sourceMeta['backLabel'] }}</span>
            </a>
        </div>

        <section class="card page-banner">
            <div class="page-banner__main">
                <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                    @include('partials.nav-icon', ['name' => $sourceMeta['icon'], 'size' => 22])
                </div>
                <div>
                    <p class="page-banner__eyebrow">{{ $detailKode }}</p>
                    <h1 class="page-banner__title">{{ $detailJudul }}</h1>
                    <p class="page-banner__subtitle">Detail arsip dan daftar isi berkas</p>
                </div>
            </div>
            <span class="badge {{ $sourceMeta['badgeClass'] }}">{{ $sourceMeta['status'] }}</span>
        </section>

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
                    <p class="info-cell__value">{{ $detailKode }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Unit Kerja</p>
                    <p class="info-cell__value">Tata Usaha</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Item / Jenis Arsip</p>
                    <p class="info-cell__value">{{ $sourceMeta['defaultJenis'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Kurun Waktu</p>
                    <p class="info-cell__value">{{ $detailTahun }}</p>
                </div>

                <div class="info-cell">
                    <p class="info-cell__label">Jumlah Arsip</p>
                    <p class="info-cell__value">{{ $sourceMeta['defaultJumlah'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Tingkat Perkembangan</p>
                    <p class="info-cell__value">-</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Media Arsip</p>
                    <p class="info-cell__value">-</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Kondisi</p>
                    <p class="info-cell__value">-</p>
                </div>

                <div class="info-cell">
                    <p class="info-cell__label">{{ $sourceMeta['dateLabel'] }}</p>
                    <p class="info-cell__value">{{ $detailTanggal }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Status</p>
                    <p class="info-cell__value">{{ $sourceMeta['status'] }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Keterangan Akhir</p>
                    <p class="info-cell__value">{{ $detailKeterangan }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Keterangan Tambahan</p>
                    <p class="info-cell__value">{{ $detailTambahan }}</p>
                </div>

                <div class="info-cell info-cell--span-2">
                    <p class="info-cell__label">Lokasi Simpan</p>
                    <p class="info-cell__value">{{ $detailLokasi }}</p>
                </div>
                <div class="info-cell">
                    <p class="info-cell__label">Masa Simpan Aktif</p>
                    <p class="info-cell__value">-</p>
                </div>
                <div class="info-cell info-cell--end">
                    <p class="info-cell__label">Masa Simpan Inaktif</p>
                    <p class="info-cell__value">{{ $detailMasaInaktif }}</p>
                </div>

                <div class="info-cell info-cell--last-row">
                    <p class="info-cell__label">{{ $from === 'inaktif' ? 'Sisa Waktu Inaktif' : 'Sisa Masa Aktif' }}</p>
                    <p class="info-cell__value">{{ $detailSisaWaktu }}</p>
                </div>
                <div class="info-cell info-cell--span-3 info-cell--last-row" aria-hidden="true"></div>
            </div>
        </section>

        {{-- Daftar Isi Berkas --}}
        <section class="card">
            <div class="card__header--light">
                <div>
                    <h2 class="card__title--dark">DAFTAR ISI BERKAS</h2>
                    <p class="card__subtitle--muted">Seluruh isi dari berkas Berkas Utama</p>
                </div>

                <div class="card__header-actions">
                    <button type="button" id="btnOpenTambahIsiInaktif" class="btn btn--secondary btn--sm">
                        Tambah Isi Berkas
                    </button>
                    <span id="inaktifIsiBadge" class="badge badge--info">{{ count($isiBerkas) }} Dokumen</span>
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
                    <tbody
                        id="inaktifIsiBody"
                        data-initial-items='@json($isiBerkas)'
                        data-edit-icon="{{ asset('assets/input-data/c720a.svg') }}"
                        data-delete-icon="{{ asset('assets/input-data/0643c.svg') }}"
                    >
                        @foreach ($isiBerkas as $itemIndex => $item)
                            <tr>
                                <td class="text-center">{{ $itemIndex + 1 }}</td>
                                <td class="text-center">{{ $item['nomor_dokumen'] }}</td>
                                <td class="cell-wrap">{{ $item['uraian'] }}</td>
                                <td class="text-center">{{ $item['jumlah_item'] }}</td>
                                <td class="text-center">{{ $item['tanggal'] }}</td>
                                <td class="text-center">
                                    <div class="table-actions">
                                        <button type="button" class="btn btn--ghost-primary" data-edit-isi="{{ $itemIndex }}" title="Edit" aria-label="Edit">
                                            <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="16" height="16">
                                        </button>
                                        <button type="button" class="btn btn--ghost-danger" data-delete-isi="{{ $itemIndex }}" title="Hapus" aria-label="Hapus">
                                            <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="16" height="16">
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>

            <div class="table-footer">
                <span id="inaktifIsiSummary">Menampilkan {{ count($isiBerkas) }} isi berkas</span>
            </div>
        </section>
    </div>

    {{-- Modal: Tambah / Edit Isi Berkas (Tampilan Frontend) --}}
    <div id="modalIsiInaktif" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalIsiInaktifTitle">
        <div class="modal">
            <div class="modal__header">
                <h3 id="modalIsiInaktifTitle" class="modal__title">TAMBAH ISI BERKAS ARSIP</h3>
                <button type="button" class="modal__close" id="btnCloseModalInaktif" aria-label="Tutup">&times;</button>
            </div>

            <form id="formIsiInaktif">
                <input type="hidden" id="inaktif_editing_index" value="">

                <div class="modal__body">
                    <p class="modal__subtitle">Masukkan informasi sederhana tanpa mengunggah file asli.</p>

                    <div class="form-group">
                        <label class="form-label" for="inaktif_judul_isi">Judul Isi Berkas</label>
                        <input
                            type="text"
                            id="inaktif_judul_isi"
                            class="form-control"
                            placeholder="Contoh: Surat Tugas Tim Penyusun"
                            required
                        >
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="inaktif_jumlah_item">Jumlah Item</label>
                            <input type="number" min="1" id="inaktif_jumlah_item" class="form-control" value="1">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="inaktif_tanggal_isi">Tanggal</label>
                            <input type="date" id="inaktif_tanggal_isi" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal__footer">
                    <button type="button" id="btnCancelModalInaktif" class="btn btn--secondary btn--sm">BATAL</button>
                    <button type="submit" class="btn btn--primary btn--sm">SIMPAN</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('inaktifIsiBody');
    const badgeEl = document.getElementById('inaktifIsiBadge');
    const summaryEl = document.getElementById('inaktifIsiSummary');
    const modal = document.getElementById('modalIsiInaktif');
    const modalTitle = document.getElementById('modalIsiInaktifTitle');
    const form = document.getElementById('formIsiInaktif');

    const editIconUrl = tbody.dataset.editIcon || '';
    const deleteIconUrl = tbody.dataset.deleteIcon || '';
    const editingIndexInput = document.getElementById('inaktif_editing_index');
    const judulInput = document.getElementById('inaktif_judul_isi');
    const jumlahInput = document.getElementById('inaktif_jumlah_item');
    const tanggalInput = document.getElementById('inaktif_tanggal_isi');

    let items = JSON.parse(tbody.dataset.initialItems || '[]');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function formatDate(raw) {
        if (!raw) return '-';
        const date = new Date(raw + 'T00:00:00');
        if (Number.isNaN(date.getTime())) return raw;
        return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }

    function openModal() { modal.classList.add('is-open'); }
    function closeModal() { modal.classList.remove('is-open'); }

    function renderRows() {
        badgeEl.textContent = `${items.length} Dokumen`;
        summaryEl.textContent = `Menampilkan ${items.length} isi berkas`;

        if (items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="table-empty">Belum menampilkan data</td></tr>';
            return;
        }

        tbody.innerHTML = items.map((item, idx) => `
            <tr>
                <td class="text-center">${idx + 1}</td>
                <td class="text-center">${escapeHtml(String(idx + 1).padStart(3, '0'))}</td>
                <td class="cell-wrap">${escapeHtml(item.uraian)}</td>
                <td class="text-center">${escapeHtml(String(item.jumlah_item || 1))}</td>
                <td class="text-center">${escapeHtml(item.tanggal || '-')}</td>
                <td class="text-center">
                    <div class="table-actions">
                        <button type="button" class="btn btn--ghost-primary" data-edit-isi="${idx}" title="Edit" aria-label="Edit">
                            <img src="${editIconUrl}" alt="" width="16" height="16">
                        </button>
                        <button type="button" class="btn btn--ghost-danger" data-delete-isi="${idx}" title="Hapus" aria-label="Hapus">
                            <img src="${deleteIconUrl}" alt="" width="16" height="16">
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');

        tbody.querySelectorAll('[data-edit-isi]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.dataset.editIsi);
                const item = items[idx];
                if (!item) return;

                modalTitle.textContent = 'EDIT ISI BERKAS ARSIP';
                editingIndexInput.value = String(idx);
                judulInput.value = item.uraian;
                jumlahInput.value = String(item.jumlah_item || 1);
                tanggalInput.value = item.tanggal_raw || '';
                openModal();
                judulInput.focus();
            });
        });

        tbody.querySelectorAll('[data-delete-isi]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const ok = await window.AppDialog.confirm({
                    title: 'Hapus Isi Berkas?',
                    message: 'Apakah Anda yakin ingin menghapus item isi berkas ini?',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal',
                    tone: 'danger',
                });
                if (!ok) return;

                items.splice(Number(btn.dataset.deleteIsi), 1);
                renderRows();
                window.AppDialog.success('Isi berkas berhasil dihapus.');
            });
        });
    }

    document.getElementById('btnOpenTambahIsiInaktif').addEventListener('click', () => {
        modalTitle.textContent = 'TAMBAH ISI BERKAS ARSIP';
        editingIndexInput.value = '';
        judulInput.value = '';
        jumlahInput.value = '1';
        tanggalInput.value = '';
        openModal();
        judulInput.focus();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const uraian = judulInput.value.trim();
        if (!uraian) return;

        const editingIdx = editingIndexInput.value !== '' ? Number(editingIndexInput.value) : null;
        if (editingIdx !== null && items[editingIdx]) {
            const ok = await window.AppDialog.confirm({
                title: 'Simpan Perubahan?',
                message: 'Apakah Anda yakin ingin memperbarui item isi berkas ini?',
                confirmText: 'Ya, Simpan',
                cancelText: 'Batal',
                tone: 'warning',
            });
            if (!ok) return;
        }

        const tanggalRaw = tanggalInput.value;
        const jumlahItem = Math.max(1, Number(jumlahInput.value) || 1);

        const entry = {
            nomor_dokumen: String((editingIdx !== null ? editingIdx : items.length) + 1).padStart(3, '0'),
            uraian,
            jumlah_item: jumlahItem,
            tanggal_raw: tanggalRaw,
            tanggal: tanggalRaw ? formatDate(tanggalRaw) : '-',
        };

        const isEdit = editingIdx !== null && items[editingIdx];
        if (isEdit) {
            items[editingIdx] = entry;
        } else {
            items.push(entry);
        }

        renderRows();
        closeModal();
        window.AppDialog.success(isEdit ? 'Isi berkas berhasil diperbarui.' : 'Isi berkas berhasil ditambahkan.');
    });

    document.getElementById('btnCloseModalInaktif').addEventListener('click', closeModal);
    document.getElementById('btnCancelModalInaktif').addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });

    renderRows();
});
</script>
@endpush
