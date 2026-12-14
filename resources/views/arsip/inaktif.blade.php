@extends('layouts.app')

@section('title', 'Arsip Inaktif | Arsip BRMP Agroklimat')

@section('content')
    <div class="page-stack">
        <section class="card page-banner">
            <div class="page-banner__main">
                <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                    @include('partials.nav-icon', ['name' => 'arsip-inaktif', 'size' => 22])
                </div>
                <div>
                    <h1 class="page-banner__title">ARSIP INAKTIF</h1>
                    <p class="page-banner__subtitle">Daftar arsip yang sudah dipindahkan ke penyimpanan inaktif</p>
                </div>
            </div>
        </section>

        <section class="stat-grid" aria-label="Ringkasan arsip inaktif" style="margin-bottom: 0;">
            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--blue" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="4" rx="1"/>
                        <path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"/>
                        <path d="M10 12h4"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Total Arsip Inaktif</p>
                    <p class="stat-card__value"><span id="statTotalInaktif">{{ $totalInaktif }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>

            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--green" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Akan Berakhir (&le; 30 Hari)</p>
                    <p class="stat-card__value"><span id="statAkanBerakhirInaktif">{{ $akanBerakhirCount }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>

            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--amber" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15 15"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Telah Berakhir (Siap Usul)</p>
                    <p class="stat-card__value"><span id="statTelahBerakhirInaktif">{{ $telahBerakhirCount }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>

            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--sky" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 4 23 10 17 10"/>
                        <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Sudah Diproses Bulan Ini</p>
                    <p class="stat-card__value"><span id="statProcessedInaktif">{{ $processedCount }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>
        </section>

        <section class="card">
            <div class="list-toolbar">
                <div class="list-toolbar__left">
                    <div class="list-toolbar__search">
                        <input
                            type="text"
                            id="searchArsipInaktif"
                            class="form-control"
                            placeholder="Cari judul kegiatan..."
                            aria-label="Cari judul kegiatan"
                        >
                        <button type="button" id="btnSearchArsipInaktif" class="btn btn--brand btn--icon" aria-label="Cari">
                            <img src="{{ asset('assets/archive-lists/e80b1.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                        </button>
                    </div>
                    <button type="button" class="btn btn--secondary btn--sm filter-toggle-btn" data-filter-toggle="inaktif" aria-expanded="false">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                        </svg>
                        <span>Filter</span>
                        <span class="filter-count-badge" data-filter-badge="inaktif" style="display: none;">0</span>
                    </button>
                </div>

                <div class="toolbar__actions">
                    <button type="button" id="btnStartBulkMoveInaktif" class="btn btn--secondary btn--sm">Pindahkan Massal</button>
                    <button type="button" id="btnCancelBulkMoveInaktif" class="btn btn--secondary btn--sm" style="display: none;">Batal</button>
                    <button type="button" id="btnOpenBulkMoveInaktif" class="btn btn--brand btn--sm" style="display: none;" disabled>
                        Pindahkan (<span id="bulkSelectedCountInaktif">0</span>)
                    </button>
                    @include('partials.export-dropdown', ['exportLabel' => 'Arsip Inaktif'])
                </div>
            </div>

            @include('partials.table-filter-bar', [
                'prefix' => 'inaktif',
                'years' => collect($inaktifItems)->pluck('tahun'),
                'statuses' => ['Inaktif', 'Akan Berakhir', 'Berakhir'],
                'keterangans' => collect(['Permanen', 'Musnah', 'Dinilai Kembali', 'Lainnya'])->merge(collect($inaktifItems)->pluck('keterangan_akhir')),
            ])

            <div class="table-card-wrap">
                <div class="table-wrap">
                    <table id="arsipInaktifTable" class="data-table">
                    <thead>
                        <tr>
                            <th class="text-center col-select" style="width: 38px;">
                                <input type="checkbox" id="checkAllInaktif" aria-label="Pilih semua arsip inaktif">
                            </th>
                            <th class="text-center" style="width: 44px;">No.</th>
                            <th>Kode Klasifikasi</th>
                            <th>Uraian Arsip</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Tanggal Pindah</th>
                            <th class="text-center">Masa Simpan Inaktif</th>
                            <th class="text-center">Sisa Waktu</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Keterangan Akhir</th>
                            <th>Lokasi Simpan</th>
                            <th class="text-center" style="width: 68px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inaktifItems as $index => $item)
                            @php
                                $inaktifDetailUrl = route('arsip.inaktif.show', [
                                    'from' => 'inaktif',
                                    'kode' => $item['kode'],
                                    'judul' => $item['judul'],
                                    'tahun' => $item['tahun'],
                                    'tanggal' => $item['tanggal_pindah'],
                                    'masa_inaktif' => $item['masa_inaktif'],
                                    'sisa_waktu' => $item['sisa_waktu'],
                                    'keterangan' => $item['keterangan_akhir'],
                                    'lokasi' => $item['lokasi'],
                                ]);
                            @endphp
                            <tr
                                data-inaktif-row
                                data-kode="{{ $item['kode'] }}"
                                data-judul="{{ $item['judul'] }}"
                                data-tahun="{{ $item['tahun'] }}"
                                data-status="{{ $item['status'] }}"
                                data-keterangan="{{ $item['keterangan_akhir'] }}"
                                data-search="{{ strtolower($item['kode'] . ' ' . $item['judul'] . ' ' . $item['lokasi'] . ' ' . $item['keterangan_akhir']) }}"
                            >
                                <td class="text-center col-select">
                                    <input type="checkbox" class="inaktif-row-check" aria-label="Pilih {{ $item['judul'] }}">
                                </td>
                                <td class="text-center" data-inaktif-no>{{ $index + 1 }}</td>
                                <td>{{ $item['kode'] }}</td>
                                <td class="cell-wrap">
                                    <a href="{{ $inaktifDetailUrl }}" class="table-link">
                                        {{ $item['judul'] }}
                                    </a>
                                </td>
                                <td class="text-center">{{ $item['tahun'] }}</td>
                                <td class="text-center">{{ $item['tanggal_pindah'] }}</td>
                                <td class="text-center">{{ $item['masa_inaktif'] }}</td>
                                <td class="text-center">{{ $item['sisa_waktu'] }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $item['badge'] }}">{{ $item['status'] }}</span>
                                </td>
                                <td class="text-center">{{ $item['keterangan_akhir'] }}</td>
                                <td class="cell-wrap">{{ $item['lokasi'] }}</td>
                                <td class="text-center">
                                    <div class="action-menu" data-action-menu>
                                        <button type="button" class="action-menu__trigger" data-action-trigger aria-expanded="false" aria-label="Menu aksi">
                                            <img src="{{ asset('assets/archive-workflow/f7ad8.svg') }}" alt="" width="12" height="3" aria-hidden="true">
                                        </button>
                                        <div class="action-menu__dropdown" role="menu">
                                            <a href="{{ route('arsip.create') }}" class="action-menu__item" role="menuitem">
                                                <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                <span>Edit</span>
                                            </a>
                                            <button type="button" class="action-menu__item action-menu__item--primary" data-single-move-inaktif role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                                    <polyline points="10 17 15 12 10 7"/>
                                                    <line x1="15" y1="12" x2="3" y2="12"/>
                                                </svg>
                                                <span>Pindahkan</span>
                                            </button>
                                            <button type="button" class="action-menu__item action-menu__item--danger" data-delete-inaktif-row role="menuitem">
                                                <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                <span>Hapus</span>
                                            </button>
                                            <a href="{{ $inaktifDetailUrl }}" class="action-menu__item" role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                                <span>Detail</span>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="arsipInaktifEmptyRow" style="display: none;">
                            <td colspan="12" class="table-empty">Belum menampilkan data</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>

            <div class="table-footer">
                <span id="arsipInaktifSummary">Menampilkan 1 - {{ count($inaktifItems) }} dari {{ count($inaktifItems) }} data</span>
                <div class="pagination" aria-label="Paginasi arsip inaktif">
                    <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                    <button type="button" class="page-btn is-active" aria-current="page">1</button>
                    <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                </div>
            </div>
        </section>
    </div>

    {{-- Modal: Pindahkan Arsip Inaktif ke Usul Serah / Usul Musnah --}}
    <div id="modalMoveInaktif" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalMoveInaktifTitle">
        <div class="modal modal--md">
            <div class="modal__header">
                <h3 id="modalMoveInaktifTitle" class="modal__title">Pindahkan Arsip Inaktif</h3>
                <button type="button" class="modal__close" data-close-move-inaktif aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <div class="move-summary-box">
                    <p class="move-summary-box__count"><span id="moveInaktifCountText">0 arsip dipilih</span></p>
                    <p class="move-summary-box__target">Pilih tujuan usulan sesuai keterangan akhir</p>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Kode</th>
                                <th>Uraian Arsip</th>
                                <th class="text-center" style="width: 64px;">Tahun</th>
                                <th class="text-center" style="width: 120px;">Keterangan Akhir</th>
                            </tr>
                        </thead>
                        <tbody id="moveInaktifPreviewBody"></tbody>
                    </table>
                </div>

                <div class="dest-grid" role="radiogroup" aria-label="Tujuan usulan arsip inaktif">
                    <button type="button" id="destUsulSerah" class="dest-card" data-dest-card="Usul Serah">
                        <span class="dest-card__title">Usul Serah</span>
                        <span class="dest-card__desc" id="destUsulSerahDesc">Untuk Permanen, Dinilai Kembali, atau Lainnya</span>
                    </button>
                    <button type="button" id="destUsulMusnah" class="dest-card" data-dest-card="Usul Musnah">
                        <span class="dest-card__title">Usul Musnah</span>
                        <span class="dest-card__desc" id="destUsulMusnahDesc">Untuk Musnah, Dinilai Kembali, atau Lainnya</span>
                    </button>
                </div>

                <div id="inaktifMoveMixAlert" class="alert alert--danger" style="display: none; margin-bottom: 0;">
                    <span>Arsip dengan keterangan akhir Permanen dan Musnah tidak dapat dipindahkan bersamaan dalam satu proses.</span>
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary btn--sm" data-close-move-inaktif>Batal</button>
                <button type="button" id="btnConfirmMoveInaktif" class="btn btn--brand btn--sm">Pindahkan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchArsipInaktif');
    const searchBtn = document.getElementById('btnSearchArsipInaktif');
    const summaryEl = document.getElementById('arsipInaktifSummary');
    const emptySearchRow = document.getElementById('arsipInaktifEmptyRow');
    const tableEl = document.getElementById('arsipInaktifTable');
    const checkAll = document.getElementById('checkAllInaktif');

    const btnStartBulk = document.getElementById('btnStartBulkMoveInaktif');
    const btnCancelBulk = document.getElementById('btnCancelBulkMoveInaktif');
    const btnOpenBulk = document.getElementById('btnOpenBulkMoveInaktif');
    const bulkCountEl = document.getElementById('bulkSelectedCountInaktif');

    const modalMove = document.getElementById('modalMoveInaktif');
    const moveCountText = document.getElementById('moveInaktifCountText');
    const movePreviewBody = document.getElementById('moveInaktifPreviewBody');
    const destUsulSerah = document.getElementById('destUsulSerah');
    const destUsulMusnah = document.getElementById('destUsulMusnah');
    const destUsulSerahDesc = document.getElementById('destUsulSerahDesc');
    const destUsulMusnahDesc = document.getElementById('destUsulMusnahDesc');
    const mixAlertEl = document.getElementById('inaktifMoveMixAlert');
    const btnConfirmMove = document.getElementById('btnConfirmMoveInaktif');

    const statTotalEl = document.getElementById('statTotalInaktif');
    const statAkanEl = document.getElementById('statAkanBerakhirInaktif');
    const statTelahEl = document.getElementById('statTelahBerakhirInaktif');
    const statProcessedEl = document.getElementById('statProcessedInaktif');

    let pendingMoveRows = [];
    let selectedDestination = '';

    function refreshStats(extraMoved = 0) {
        const allRows = getRows();
        if (statTotalEl) statTotalEl.textContent = String(allRows.length);
        if (statAkanEl) statAkanEl.textContent = String(allRows.filter((r) => (r.dataset.status || '') === 'Akan Berakhir').length);
        if (statTelahEl) statTelahEl.textContent = String(allRows.filter((r) => (r.dataset.status || '') === 'Berakhir').length);
        if (statProcessedEl && extraMoved > 0) {
            statProcessedEl.textContent = String((Number(statProcessedEl.textContent) || 0) + extraMoved);
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function getRows() {
        return Array.from(document.querySelectorAll('[data-inaktif-row]'));
    }

    function updateSelectionState() {
        const visibleChecks = getRows()
            .filter((row) => row.style.display !== 'none')
            .map((row) => row.querySelector('.inaktif-row-check'))
            .filter(Boolean);
        const selectedCount = visibleChecks.filter((cb) => cb.checked).length;

        if (bulkCountEl) bulkCountEl.textContent = String(selectedCount);
        if (btnOpenBulk) btnOpenBulk.disabled = selectedCount === 0;
        if (checkAll) {
            checkAll.checked = visibleChecks.length > 0 && selectedCount === visibleChecks.length;
        }
    }

    function setBulkMode(enabled) {
        tableEl.classList.toggle('is-bulk-selecting', enabled);
        btnStartBulk.style.display = enabled ? 'none' : '';
        btnCancelBulk.style.display = enabled ? '' : 'none';
        btnOpenBulk.style.display = enabled ? '' : 'none';

        if (!enabled) {
            if (checkAll) checkAll.checked = false;
            document.querySelectorAll('.inaktif-row-check').forEach((cb) => {
                cb.checked = false;
            });
        }
        updateSelectionState();
    }

    const tableFilter = window.setupTableFilter({
        prefix: 'inaktif',
        searchInput,
        searchBtn,
        rowSelector: '[data-inaktif-row]',
        emptyRow: emptySearchRow,
        summaryEl,
        noAttr: 'data-inaktif-no',
        checkSelector: '.inaktif-row-check',
        onAfterFilter: updateSelectionState,
    });

    function setSelectedDestination(dest) {
        selectedDestination = dest;
        destUsulSerah.classList.toggle('is-selected', dest === 'Usul Serah');
        destUsulMusnah.classList.toggle('is-selected', dest === 'Usul Musnah');
        btnConfirmMove.disabled = dest === '';
    }

    function openMoveModal(rowsToMove) {
        if (!rowsToMove || rowsToMove.length === 0) return;

        pendingMoveRows = rowsToMove;
        moveCountText.textContent = `${rowsToMove.length} arsip dipilih`;
        movePreviewBody.innerHTML = rowsToMove.map((row) => `
            <tr>
                <td>${escapeHtml(row.dataset.kode)}</td>
                <td class="cell-wrap">${escapeHtml(row.dataset.judul)}</td>
                <td class="text-center">${escapeHtml(row.dataset.tahun)}</td>
                <td class="text-center">${escapeHtml(row.dataset.keterangan)}</td>
            </tr>
        `).join('');

        const hasPermanen = rowsToMove.some((r) => (r.dataset.keterangan || '').trim().toLowerCase() === 'permanen');
        const hasMusnah = rowsToMove.some((r) => (r.dataset.keterangan || '').trim().toLowerCase() === 'musnah');

        const allowSerah = !hasMusnah;
        const allowMusnah = !hasPermanen;

        destUsulSerah.disabled = !allowSerah;
        destUsulMusnah.disabled = !allowMusnah;
        destUsulSerahDesc.textContent = allowSerah
            ? 'Untuk Permanen, Dinilai Kembali, atau Lainnya'
            : 'Tidak tersedia untuk arsip Musnah';
        destUsulMusnahDesc.textContent = allowMusnah
            ? 'Untuk Musnah, Dinilai Kembali, atau Lainnya'
            : 'Tidak tersedia untuk arsip Permanen';

        mixAlertEl.style.display = (!allowSerah && !allowMusnah) ? 'flex' : 'none';

        if (allowSerah && !allowMusnah) {
            setSelectedDestination('Usul Serah');
        } else if (allowMusnah && !allowSerah) {
            setSelectedDestination('Usul Musnah');
        } else if (allowSerah && allowMusnah) {
            setSelectedDestination('Usul Serah');
        } else {
            setSelectedDestination('');
        }

        modalMove.classList.add('is-open');
    }

    function closeMoveModal() {
        modalMove.classList.remove('is-open');
        pendingMoveRows = [];
    }

    if (destUsulSerah) {
        destUsulSerah.addEventListener('click', () => {
            if (!destUsulSerah.disabled) setSelectedDestination('Usul Serah');
        });
    }

    if (destUsulMusnah) {
        destUsulMusnah.addEventListener('click', () => {
            if (!destUsulMusnah.disabled) setSelectedDestination('Usul Musnah');
        });
    }

    document.querySelectorAll('[data-delete-inaktif-row]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const ok = await window.AppDialog.confirm({
                title: 'Hapus Data?',
                message: 'Apakah Anda yakin ingin menghapus data arsip ini?',
                confirmText: 'Ya, Hapus',
                cancelText: 'Batal',
                tone: 'danger',
            });
            if (!ok) return;

            const row = btn.closest('tr');
            if (row) row.remove();
            tableFilter.apply();
            refreshStats(0);
            window.AppDialog.success('Data arsip berhasil dihapus.');
        });
    });

    if (btnStartBulk) btnStartBulk.addEventListener('click', () => setBulkMode(true));
    if (btnCancelBulk) btnCancelBulk.addEventListener('click', () => setBulkMode(false));

    if (btnOpenBulk) {
        btnOpenBulk.addEventListener('click', () => {
            const selectedRows = getRows().filter((row) => {
                const cb = row.querySelector('.inaktif-row-check');
                return row.style.display !== 'none' && cb && cb.checked;
            });
            openMoveModal(selectedRows);
        });
    }

    if (checkAll) {
        checkAll.addEventListener('change', () => {
            getRows()
                .filter((row) => row.style.display !== 'none')
                .forEach((row) => {
                    const cb = row.querySelector('.inaktif-row-check');
                    if (cb) cb.checked = checkAll.checked;
                });
            updateSelectionState();
        });
    }

    document.querySelectorAll('.inaktif-row-check').forEach((cb) => {
        cb.addEventListener('change', updateSelectionState);
    });

    document.querySelectorAll('[data-single-move-inaktif]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-inaktif-row]');
            if (row) openMoveModal([row]);
        });
    });

    document.querySelectorAll('[data-close-move-inaktif]').forEach((btn) => {
        btn.addEventListener('click', closeMoveModal);
    });

    if (modalMove) {
        modalMove.addEventListener('click', (event) => {
            if (event.target === modalMove) closeMoveModal();
        });
    }

    if (btnConfirmMove) {
        btnConfirmMove.addEventListener('click', () => {
            const movedCount = pendingMoveRows.length;
            if (movedCount === 0 || !selectedDestination) return;

            const destination = selectedDestination;
            pendingMoveRows.forEach((row) => row.remove());
            closeMoveModal();
            setBulkMode(false);
            tableFilter.apply();
            refreshStats(movedCount);

            window.AppDialog.success(`${movedCount} arsip berhasil dipindahkan ke ${destination}.`);
        });
    }
});
</script>
@endpush
