@php
    $isMovable = ! empty($moveTarget);
    $showStatus = empty($hideStatus);
    $showNoteCol = empty($hideNoteColumn);
    $showKeteranganCol = ! empty($showKeteranganColumn);
    $colCount = 7 + ($isMovable ? 1 : 0) + ($showStatus ? 1 : 0) + ($showNoteCol ? 1 : 0) + ($showKeteranganCol ? 1 : 0);
@endphp

<div class="page-stack">
    <section class="card page-banner">
        <div class="page-banner__main">
            <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                @include('partials.nav-icon', ['name' => $icon ?? 'arsip-aktif', 'size' => 22])
            </div>
            <div>
                <h1 class="page-banner__title">{{ $title }}</h1>
                <p class="page-banner__subtitle">{{ $subtitle }}</p>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="list-toolbar">
            <div class="list-toolbar__left">
                <div class="list-toolbar__search">
                    <input
                        type="text"
                        id="workflowSearchInput"
                        class="form-control"
                        placeholder="Cari judul kegiatan..."
                        aria-label="Cari judul kegiatan"
                    >
                    <button type="button" id="workflowSearchBtn" class="btn btn--brand btn--icon" aria-label="Cari">
                        <img src="{{ asset('assets/archive-lists/e80b1.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                    </button>
                </div>
                <button type="button" class="btn btn--secondary btn--sm filter-toggle-btn" data-filter-toggle="workflow" aria-expanded="false">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                    <span>Filter</span>
                    <span class="filter-count-badge" data-filter-badge="workflow" style="display: none;">0</span>
                </button>
            </div>

            <div class="toolbar__actions">
                @if ($isMovable)
                    <button type="button" id="btnStartBulkMoveWorkflow" class="btn btn--secondary btn--sm">Pindahkan Massal</button>
                    <button type="button" id="btnCancelBulkMoveWorkflow" class="btn btn--secondary btn--sm" style="display: none;">Batal</button>
                    <button type="button" id="btnOpenBulkMoveWorkflow" class="btn btn--brand btn--sm" style="display: none;" disabled>
                        Pindahkan (<span id="bulkSelectedCountWorkflow">0</span>)
                    </button>
                @elseif (! empty($primaryAction))
                    <button type="button" class="btn btn--brand btn--sm">{{ $primaryAction }}</button>
                @endif
                @include('partials.export-dropdown', ['exportLabel' => $title])
            </div>
        </div>

        @include('partials.table-filter-bar', [
            'prefix' => 'workflow',
            'years' => collect($items)->pluck('tahun'),
            'statuses' => $showStatus ? collect($items)->pluck('status') : [],
            'keterangans' => $showNoteCol ? collect(['Permanen', 'Musnah', 'Dinilai Kembali', 'Lainnya'])->merge(collect($items)->pluck('note')) : [],
        ])

        <div class="table-card-wrap">
            <div class="table-wrap">
                <table id="workflowTable" class="data-table">
                <thead>
                    <tr>
                        @if ($isMovable)
                            <th class="text-center col-select" style="width: 38px;">
                                <input type="checkbox" id="checkAllWorkflow" aria-label="Pilih semua arsip">
                            </th>
                        @endif
                        <th class="text-center" style="width: 44px;">No.</th>
                        <th>Kode Klasifikasi</th>
                        <th>Uraian Arsip</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">{{ $dateLabel }}</th>
                        @if ($showStatus)
                            <th class="text-center">Status</th>
                        @endif
                        @if ($showNoteCol)
                            <th class="text-center">{{ $noteLabel }}</th>
                        @endif
                        <th>Lokasi Simpan</th>
                        @if ($showKeteranganCol)
                            <th>Keterangan</th>
                        @endif
                        <th class="text-center" style="width: 68px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $index => $item)
                        @php
                            $workflowDetailUrl = route('arsip.detail', [
                                'from' => $detailFrom ?? ($icon ?? 'inaktif'),
                                'kode' => $item['kode'],
                                'judul' => $item['uraian'],
                                'tahun' => $item['tahun'],
                                'tanggal' => $item['tanggal'],
                                'keterangan' => $item['note'],
                                'keterangan_tambahan' => $item['keterangan'] ?? '-',
                                'lokasi' => $item['lokasi'],
                            ]);
                        @endphp
                        <tr
                            data-workflow-row
                            data-kode="{{ $item['kode'] }}"
                            data-judul="{{ $item['uraian'] }}"
                            data-tahun="{{ $item['tahun'] }}"
                            data-status="{{ $item['status'] ?? '' }}"
                            data-keterangan="{{ $item['note'] ?? '' }}"
                            data-search="{{ strtolower($item['kode'] . ' ' . $item['uraian'] . ' ' . $item['note'] . ' ' . ($item['keterangan'] ?? '') . ' ' . $item['lokasi']) }}"
                        >
                            @if ($isMovable)
                                <td class="text-center col-select">
                                    <input type="checkbox" class="workflow-row-check" aria-label="Pilih {{ $item['uraian'] }}">
                                </td>
                            @endif
                            <td class="text-center" data-workflow-no>{{ $index + 1 }}</td>
                            <td>{{ $item['kode'] }}</td>
                            <td class="cell-wrap">
                                <a href="{{ $workflowDetailUrl }}" class="table-link">
                                    {{ $item['uraian'] }}
                                </a>
                            </td>
                            <td class="text-center">{{ $item['tahun'] }}</td>
                            <td class="text-center">{{ $item['tanggal'] }}</td>
                            @if ($showStatus)
                                <td class="text-center">
                                    <span class="badge {{ $item['badge'] }}">{{ $item['status'] }}</span>
                                </td>
                            @endif
                            @if ($showNoteCol)
                                <td class="text-center cell-wrap">{{ $item['note'] }}</td>
                            @endif
                            <td class="cell-wrap">{{ $item['lokasi'] }}</td>
                            @if ($showKeteranganCol)
                                <td class="cell-wrap">{{ $item['keterangan'] ?? '-' }}</td>
                            @endif
                            <td class="text-center">
                                <div class="action-menu" data-action-menu>
                                    <button type="button" class="action-menu__trigger" data-action-trigger aria-expanded="false" aria-label="Menu aksi">
                                        <img src="{{ asset('assets/archive-workflow/f7ad8.svg') }}" alt="" width="12" height="3" aria-hidden="true">
                                    </button>
                                    <div class="action-menu__dropdown" role="menu">
                                        @if ($isMovable)
                                            <a href="{{ route('arsip.create') }}" class="action-menu__item" role="menuitem">
                                                <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                <span>Edit</span>
                                            </a>
                                            <button type="button" class="action-menu__item action-menu__item--primary" data-single-move-workflow role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                                    <polyline points="10 17 15 12 10 7"/>
                                                    <line x1="15" y1="12" x2="3" y2="12"/>
                                                </svg>
                                                <span>Pindahkan</span>
                                            </button>
                                            <button type="button" class="action-menu__item action-menu__item--danger" data-delete-workflow-row role="menuitem">
                                                <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                <span>Hapus</span>
                                            </button>
                                            <a href="{{ $workflowDetailUrl }}" class="action-menu__item" role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                                <span>Detail</span>
                                            </a>
                                        @else
                                            <a href="{{ $workflowDetailUrl }}" class="action-menu__item" role="menuitem">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                                <span>Detail</span>
                                            </a>
                                            <button type="button" class="action-menu__item action-menu__item--danger" data-delete-workflow-row role="menuitem">
                                                <img src="{{ asset('assets/input-data/0643c.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $colCount }}" class="table-empty">Belum menampilkan data</td>
                        </tr>
                    @endforelse
                    <tr id="workflowEmptyRow" style="display: none;">
                        <td colspan="{{ $colCount }}" class="table-empty">Belum menampilkan data</td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>

        <div class="table-footer">
            @php
                $totalItems = count($items);
            @endphp
            <span id="workflowSummary">Menampilkan {{ $totalItems > 0 ? '1 - ' . $totalItems : '0' }} dari {{ $totalItems }} data</span>

            <div class="pagination-bar">
                <div class="pagination" aria-label="Paginasi tabel">
                    <button type="button" class="page-btn" disabled aria-label="Halaman sebelumnya">«</button>
                    <button type="button" class="page-btn is-active" aria-current="page">1</button>
                    <button type="button" class="page-btn" disabled aria-label="Halaman berikutnya">»</button>
                </div>

                <select class="page-size-select" aria-label="Jumlah data per halaman">
                    <option value="10" selected>10 / halaman</option>
                    <option value="25">25 / halaman</option>
                    <option value="50">50 / halaman</option>
                </select>
            </div>
        </div>
    </section>
</div>

@if ($isMovable)
    {{-- Modal: Pindahkan Usulan ke Arsip Serah / Arsip Musnah --}}
    <div id="modalMoveWorkflow" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalMoveWorkflowTitle" data-move-target="{{ $moveTarget }}">
        <div class="modal modal--md">
            <div class="modal__header">
                <h3 id="modalMoveWorkflowTitle" class="modal__title">Pindahkan Arsip</h3>
                <button type="button" class="modal__close" data-close-move-workflow aria-label="Tutup">&times;</button>
            </div>
            <div class="modal__body">
                <div class="move-summary-box">
                    <p class="move-summary-box__count"><span id="moveWorkflowCountText">0 arsip dipilih</span></p>
                    <p class="move-summary-box__target">Tujuan: {{ $moveTarget }}</p>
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
                        <tbody id="moveWorkflowPreviewBody"></tbody>
                    </table>
                </div>

                <div class="form-group">
                    <label class="form-label" for="moveWorkflowNote">Keterangan (opsional)</label>
                    <input type="text" id="moveWorkflowNote" class="form-control" placeholder="Boleh dikosongkan">
                </div>
            </div>
            <div class="modal__footer">
                <button type="button" class="btn btn--secondary btn--sm" data-close-move-workflow>Batal</button>
                <button type="button" id="btnConfirmMoveWorkflow" class="btn btn--brand btn--sm">Pindahkan</button>
            </div>
        </div>
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('workflowSearchInput');
    const searchBtn = document.getElementById('workflowSearchBtn');
    const summaryEl = document.getElementById('workflowSummary');
    const emptySearchRow = document.getElementById('workflowEmptyRow');
    const tableEl = document.getElementById('workflowTable');
    const checkAll = document.getElementById('checkAllWorkflow');

    const btnStartBulk = document.getElementById('btnStartBulkMoveWorkflow');
    const btnCancelBulk = document.getElementById('btnCancelBulkMoveWorkflow');
    const btnOpenBulk = document.getElementById('btnOpenBulkMoveWorkflow');
    const bulkCountEl = document.getElementById('bulkSelectedCountWorkflow');

    const modalMove = document.getElementById('modalMoveWorkflow');
    const moveTarget = modalMove ? modalMove.dataset.moveTarget : '';
    const moveCountText = document.getElementById('moveWorkflowCountText');
    const movePreviewBody = document.getElementById('moveWorkflowPreviewBody');
    const moveNoteInput = document.getElementById('moveWorkflowNote');
    const btnConfirmMove = document.getElementById('btnConfirmMoveWorkflow');

    let pendingMoveRows = [];

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function getRows() {
        return Array.from(document.querySelectorAll('[data-workflow-row]'));
    }

    function updateSelectionState() {
        if (!btnOpenBulk) return;

        const visibleChecks = getRows()
            .filter((row) => row.style.display !== 'none')
            .map((row) => row.querySelector('.workflow-row-check'))
            .filter(Boolean);
        const selectedCount = visibleChecks.filter((cb) => cb.checked).length;

        if (bulkCountEl) bulkCountEl.textContent = String(selectedCount);
        btnOpenBulk.disabled = selectedCount === 0;
        if (checkAll) {
            checkAll.checked = visibleChecks.length > 0 && selectedCount === visibleChecks.length;
        }
    }

    function setBulkMode(enabled) {
        if (!tableEl || !btnStartBulk || !btnCancelBulk || !btnOpenBulk) return;

        tableEl.classList.toggle('is-bulk-selecting', enabled);
        btnStartBulk.style.display = enabled ? 'none' : '';
        btnCancelBulk.style.display = enabled ? '' : 'none';
        btnOpenBulk.style.display = enabled ? '' : 'none';

        if (!enabled) {
            if (checkAll) checkAll.checked = false;
            document.querySelectorAll('.workflow-row-check').forEach((cb) => {
                cb.checked = false;
            });
        }
        updateSelectionState();
    }

    const tableFilter = window.setupTableFilter({
        prefix: 'workflow',
        searchInput,
        searchBtn,
        rowSelector: '[data-workflow-row]',
        emptyRow: emptySearchRow,
        summaryEl,
        noAttr: 'data-workflow-no',
        checkSelector: '.workflow-row-check',
        onAfterFilter: updateSelectionState,
    });

    function openMoveModal(rowsToMove) {
        if (!modalMove || !rowsToMove || rowsToMove.length === 0) return;

        pendingMoveRows = rowsToMove;
        moveCountText.textContent = `${rowsToMove.length} arsip dipilih`;
        if (moveNoteInput) moveNoteInput.value = '';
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
        if (!modalMove) return;
        modalMove.classList.remove('is-open');
        pendingMoveRows = [];
    }

    document.querySelectorAll('[data-delete-workflow-row]').forEach((btn) => {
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
            window.AppDialog.success('Data arsip berhasil dihapus.');
        });
    });

    if (btnStartBulk) btnStartBulk.addEventListener('click', () => setBulkMode(true));
    if (btnCancelBulk) btnCancelBulk.addEventListener('click', () => setBulkMode(false));

    if (btnOpenBulk) {
        btnOpenBulk.addEventListener('click', () => {
            const selectedRows = getRows().filter((row) => {
                const cb = row.querySelector('.workflow-row-check');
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
                    const cb = row.querySelector('.workflow-row-check');
                    if (cb) cb.checked = checkAll.checked;
                });
            updateSelectionState();
        });
    }

    document.querySelectorAll('.workflow-row-check').forEach((cb) => {
        cb.addEventListener('change', updateSelectionState);
    });

    document.querySelectorAll('[data-single-move-workflow]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('[data-workflow-row]');
            if (row) openMoveModal([row]);
        });
    });

    document.querySelectorAll('[data-close-move-workflow]').forEach((btn) => {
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

            window.AppDialog.success(`${movedCount} arsip berhasil dipindahkan ke ${moveTarget}.`);
        });
    }
});
</script>
@endpush
