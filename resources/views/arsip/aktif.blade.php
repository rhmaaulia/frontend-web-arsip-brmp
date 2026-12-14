@extends('layouts.app')

@section('title', 'Arsip Aktif | Arsip BRMP Agroklimat')

@section('content')
    <div class="page-stack">
        <section class="card page-banner">
            <div class="page-banner__main">
                <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                    @include('partials.nav-icon', ['name' => 'arsip-aktif', 'size' => 22])
                </div>
                <div>
                    <h1 class="page-banner__title">ARSIP AKTIF</h1>
                    <p class="page-banner__subtitle">Daftar arsip yang masih dalam masa simpan aktif</p>
                </div>
            </div>
        </section>

        <section class="stat-grid" aria-label="Ringkasan arsip aktif" style="margin-bottom: 0;">
            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--blue" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Total Arsip Aktif</p>
                    <p class="stat-card__value"><span id="statTotalAktif">{{ $totalAktif }}</span><span class="stat-card__unit">Berkas</span></p>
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
                    <p class="stat-card__value"><span id="statAkanBerakhir">{{ $akanBerakhirCount }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>

            <article class="card stat-card">
                <div class="stat-card__icon stat-card__icon--amber" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="4" rx="1"/>
                        <path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"/>
                        <path d="M10 12h4"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-card__label">Telah Berakhir (Siap Pindah)</p>
                    <p class="stat-card__value"><span id="statTelahBerakhir">{{ $telahBerakhirCount }}</span><span class="stat-card__unit">Berkas</span></p>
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
                    <p class="stat-card__value"><span id="statProcessedAktif">{{ $processedCount }}</span><span class="stat-card__unit">Berkas</span></p>
                </div>
            </article>
        </section>

        <section class="card">
            <div class="list-toolbar">
                <div class="list-toolbar__left">
                    <div class="list-toolbar__search">
                        <input
                            type="text"
                            id="searchArsipAktif"
                            class="form-control"
                            placeholder="Cari judul kegiatan..."
                            aria-label="Cari judul kegiatan"
                        >
                        <button type="button" id="btnSearchArsipAktif" class="btn btn--brand btn--icon" aria-label="Cari">
                            <img src="{{ asset('assets/archive-lists/e80b1.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                        </button>
                    </div>
                    <button type="button" class="btn btn--secondary btn--sm filter-toggle-btn" data-filter-toggle="aktif" aria-expanded="false">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                        </svg>
                        <span>Filter</span>
                        <span class="filter-count-badge" data-filter-badge="aktif" style="display: none;">0</span>
                    </button>
                </div>

                <div class="toolbar__actions">
                    <button type="button" id="btnStartBulkMoveAktif" class="btn btn--secondary btn--sm">Pindahkan Massal</button>
                    <button type="button" id="btnCancelBulkMoveAktif" class="btn btn--secondary btn--sm" style="display: none;">Batal</button>
                    <button type="button" id="btnOpenBulkMoveAktif" class="btn btn--brand btn--sm" style="display: none;" disabled>
                        Pindahkan (<span id="bulkSelectedCountAktif">0</span>)
                    </button>
                    @include('partials.export-dropdown', ['exportLabel' => 'Arsip Aktif'])
                </div>
            </div>

            @include('partials.table-filter-bar', [
                'prefix' => 'aktif',
                'years' => collect($arsipRecords)->pluck('tahun'),
                'statuses' => ['Aktif', 'Akan Berakhir', 'Berakhir'],
                'keterangans' => collect(['Permanen', 'Musnah', 'Dinilai Kembali', 'Lainnya'])->merge(collect($arsipRecords)->pluck('keterangan_akhir')),
            ])

            <div class="table-card-wrap">
                <div class="table-wrap">
                    <table id="arsipAktifTable" class="data-table">
                    <thead>
                        <tr>
                            <th class="text-center col-select" style="width: 38px;">
                                <input type="checkbox" id="checkAllArsip" aria-label="Pilih semua arsip">
                            </th>
                            <th class="text-center" style="width: 44px;">No.</th>
                            <th>Kode Klasifikasi</th>
                            <th>Uraian Arsip</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Tanggal Pencatatan</th>
                            <th class="text-center">Masa Simpan Aktif</th>
                            <th class="text-center">Sisa Aktif</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Keterangan Akhir</th>
                            <th>Lokasi Simpan</th>
                            <th class="text-center" style="width: 68px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="arsipAktifBody">
                        @forelse ($arsipRecords as $index => $record)
                            @php
                                $badgeClass = match ($record['status']) {
                                    'Akan Berakhir' => 'badge--warning',
                                    'Berakhir' => 'badge--danger',
                                    default => 'badge--success',
                                };
                            @endphp
                            <tr
                                data-arsip-row
                                data-kode="{{ $record['kode_klasifikasi'] }}"
                                data-judul="{{ $record['judul'] }}"
                                data-tahun="{{ $record['tahun'] }}"
                                data-status="{{ $record['status'] }}"
                                data-keterangan="{{ $record['keterangan_akhir'] }}"
                                data-search="{{ strtolower($record['judul'] . ' ' . $record['kode_klasifikasi'] . ' ' . $record['lokasi_simpan']) }}"
                            >
                                <td class="text-center col-select">
                                    <input type="checkbox" class="arsip-row-check" value="{{ $record['id'] }}" aria-label="Pilih {{ $record['judul'] }}">
                                </td>
                                <td class="text-center" data-row-no>{{ $index + 1 }}</td>
                                <td>{{ $record['kode_klasifikasi'] }}</td>
                                <td class="cell-wrap">
                                    <a href="{{ route('arsip.show', $record['id']) }}" class="table-link">
                                        {{ $record['judul'] }}
                                    </a>
                                </td>
                                <td class="text-center">{{ $record['tahun'] }}</td>
                                <td class="text-center">{{ $record['tanggal_pencatatan'] }}</td>
                                <td class="text-center">{{ $record['masa_simpan_aktif'] }}</td>
                                <td class="text-center">{{ $record['sisa_aktif'] }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $badgeClass }}">{{ $record['status'] }}</span>
                                </td>
                                <td class="text-center">{{ $record['keterangan_akhir'] }}</td>
                                <td class="cell-wrap">{{ $record['lokasi_simpan'] }}</td>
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
                                            <button type="button" class="action-menu__item action-menu__item--primary" data-single-move-aktif role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                                    <polyline points="10 17 15 12 10 7"/>
                                                    <line x1="15" y1="12" x2="3" y2="12"/>
                                                </svg>
                                                <span>Pindahkan</span>
                                            </button>
                                            <form method="POST" action="{{ route('arsip.destroy', $record['id']) }}" data-confirm-delete="Apakah Anda yakin ingin menghapus data arsip ini?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-menu__item action-menu__item--danger" role="menuitem">
                                                    <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                            <a href="{{ route('arsip.show', $record['id']) }}" class="action-menu__item" role="menuitem">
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
                        @empty
                            <tr id="arsipAktifStaticEmpty">
                                <td colspan="12" class="table-empty">Belum menampilkan data</td>
                            </tr>
                        @endforelse
                        <tr id="arsipAktifEmptyRow" style="display: none;">
                            <td colspan="12" class="table-empty">Belum menampilkan data</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>

            <div class="table-footer">
                <span id="arsipAktifSummary">Menampilkan {{ $totalAktif > 0 ? '1 - ' . $totalAktif : '0' }} dari {{ $totalAktif }} data</span>
                <div class="pagination" aria-label="Paginasi arsip aktif">
                    <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                    <button type="button" class="page-btn is-active" aria-current="page">1</button>
                    <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                </div>
            </div>
        </section>
    </div>

    {{-- Modal: Pindahkan Arsip ke Arsip Inaktif --}}
    <div id="modalMoveAktif" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalMoveAktifTitle">
        <div class="modal modal--md">
            <div class="modal__header">
                <h3 id="modalMoveAktifTitle" class="modal__title">Pindahkan Arsip</h3>
                <button type="button" class="modal__close" data-close-move-aktif aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <div class="move-summary-box">
                    <p class="move-summary-box__count"><span id="moveAktifCountText">0 arsip dipilih</span></p>
                    <p class="move-summary-box__target">Tujuan: Arsip Inaktif</p>
                </div>

                <p class="modal__subtitle">
                    Arsip hanya dapat bergerak ke tahap berikutnya dan tidak dapat dikembalikan ke tahap sebelumnya.
                </p>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 84px;">Kode</th>
                                <th>Uraian Arsip</th>
                                <th class="text-center" style="width: 72px;">Tahun</th>
                            </tr>
                        </thead>
                        <tbody id="moveAktifPreviewBody"></tbody>
                    </table>
                </div>

                <div class="form-group">
                    <label class="form-label" for="moveAktifLocationNote">Catatan Lokasi Baru (opsional)</label>
                    <input type="text" id="moveAktifLocationNote" class="form-control" placeholder="Boleh dikosongkan">
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary btn--sm" data-close-move-aktif>Batal</button>
                <button type="button" id="btnConfirmMoveAktif" class="btn btn--brand btn--sm">Pindahkan</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchArsipAktif');
    const searchBtn = document.getElementById('btnSearchArsipAktif');
    const summaryEl = document.getElementById('arsipAktifSummary');
    const emptySearchRow = document.getElementById('arsipAktifEmptyRow');
    const tableEl = document.getElementById('arsipAktifTable');
    const checkAll = document.getElementById('checkAllArsip');

    const btnStartBulk = document.getElementById('btnStartBulkMoveAktif');
    const btnCancelBulk = document.getElementById('btnCancelBulkMoveAktif');
    const btnOpenBulk = document.getElementById('btnOpenBulkMoveAktif');
    const bulkCountEl = document.getElementById('bulkSelectedCountAktif');

    const modalMove = document.getElementById('modalMoveAktif');
    const moveCountText = document.getElementById('moveAktifCountText');
    const movePreviewBody = document.getElementById('moveAktifPreviewBody');
    const moveLocationNote = document.getElementById('moveAktifLocationNote');
    const btnConfirmMove = document.getElementById('btnConfirmMoveAktif');

    const statTotalEl = document.getElementById('statTotalAktif');
    const statAkanEl = document.getElementById('statAkanBerakhir');
    const statTelahEl = document.getElementById('statTelahBerakhir');
    const statProcessedEl = document.getElementById('statProcessedAktif');

    let pendingMoveRows = [];

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function getRows() {
        return Array.from(document.querySelectorAll('[data-arsip-row]'));
    }

    function refreshStats(extraMoved = 0) {
        const allRows = getRows();
        if (statTotalEl) statTotalEl.textContent = String(allRows.length);
        if (statAkanEl) statAkanEl.textContent = String(allRows.filter((r) => r.dataset.status === 'Akan Berakhir').length);
        if (statTelahEl) statTelahEl.textContent = String(allRows.filter((r) => r.dataset.status === 'Berakhir').length);
        if (statProcessedEl && extraMoved > 0) {
            statProcessedEl.textContent = String((Number(statProcessedEl.textContent) || 0) + extraMoved);
        }
    }

    function updateSelectionState() {
        const visibleChecks = getRows()
            .filter((row) => row.style.display !== 'none')
            .map((row) => row.querySelector('.arsip-row-check'))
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
            document.querySelectorAll('.arsip-row-check').forEach((cb) => {
                cb.checked = false;
            });
        }
        updateSelectionState();
    }

    const tableFilter = window.setupTableFilter({
        prefix: 'aktif',
        searchInput,
        searchBtn,
        rowSelector: '[data-arsip-row]',
        emptyRow: emptySearchRow,
        summaryEl,
        noAttr: 'data-row-no',
        checkSelector: '.arsip-row-check',
        onAfterFilter: updateSelectionState,
    });

    function openMoveModal(rowsToMove) {
        if (!rowsToMove || rowsToMove.length === 0) return;

        pendingMoveRows = rowsToMove;
        moveCountText.textContent = `${rowsToMove.length} arsip dipilih`;
        moveLocationNote.value = '';
        movePreviewBody.innerHTML = rowsToMove.map((row) => `
            <tr>
                <td>${escapeHtml(row.dataset.kode)}</td>
                <td class="cell-wrap">${escapeHtml(row.dataset.judul)}</td>
                <td class="text-center">${escapeHtml(row.dataset.tahun)}</td>
            </tr>
        `).join('');

        modalMove.classList.add('is-open');
    }

    function closeMoveModal() {
        modalMove.classList.remove('is-open');
        pendingMoveRows = [];
    }

    if (btnStartBulk) btnStartBulk.addEventListener('click', () => setBulkMode(true));
    if (btnCancelBulk) btnCancelBulk.addEventListener('click', () => setBulkMode(false));

    if (btnOpenBulk) {
        btnOpenBulk.addEventListener('click', () => {
            const selectedRows = getRows().filter((row) => {
                const cb = row.querySelector('.arsip-row-check');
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
                    const cb = row.querySelector('.arsip-row-check');
                    if (cb) cb.checked = checkAll.checked;
                });
            updateSelectionState();
        });
    }

    document.querySelectorAll('.arsip-row-check').forEach((cb) => {
        cb.addEventListener('change', updateSelectionState);
    });

    document.querySelectorAll('[data-single-move-aktif]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-arsip-row]');
            if (row) openMoveModal([row]);
        });
    });

    document.querySelectorAll('[data-close-move-aktif]').forEach((btn) => {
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
            if (movedCount === 0) return;

            pendingMoveRows.forEach((row) => row.remove());
            closeMoveModal();
            setBulkMode(false);
            tableFilter.apply();
            refreshStats(movedCount);

            window.AppDialog.success(`${movedCount} arsip berhasil dipindahkan ke Arsip Inaktif.`);
        });
    }
});
</script>
@endpush
