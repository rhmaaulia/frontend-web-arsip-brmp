<div class="export-menu" data-export-menu>
    <button
        type="button"
        class="btn btn--secondary btn--sm export-menu__trigger"
        data-export-trigger
        aria-haspopup="menu"
        aria-expanded="false"
    >
        <img src="{{ asset('assets/archive-lists/a4274.svg') }}" alt="" width="12" height="12" aria-hidden="true">
        <span>Export</span>
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="6 9 12 15 18 9"/>
        </svg>
    </button>
    <div class="export-menu__dropdown" role="menu">
        <button
            type="button"
            class="export-menu__item"
            data-export-format="excel"
            data-export-label="{{ $exportLabel ?? 'Data Arsip' }}"
            role="menuitem"
        >
            <span class="export-menu__badge export-menu__badge--excel">XLS</span>
            <span>Export Excel (.xlsx)</span>
        </button>
        <button
            type="button"
            class="export-menu__item"
            data-export-format="pdf"
            data-export-label="{{ $exportLabel ?? 'Data Arsip' }}"
            role="menuitem"
        >
            <span class="export-menu__badge export-menu__badge--pdf">PDF</span>
            <span>Export PDF (.pdf)</span>
        </button>
    </div>
</div>
