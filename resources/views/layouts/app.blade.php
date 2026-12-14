<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Arsip BRMP Agroklimat')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/page1/bf2eb.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <script>
        if (localStorage.getItem('arsip_sidebar_collapsed') === '1') {
            document.body.classList.add('is-sidebar-collapsed');
        }
    </script>
    <div class="app-shell">
        @include('partials.sidebar')

        <div class="app-main">
            @include('partials.topbar')

            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>

    @if (session('status'))
        <div id="sessionStatusPayload" data-status="{{ session('status') }}" hidden>{{ session('status') }}</div>
    @endif

    {{-- Popup SweetAlert-style Terpusat (Sukses & Konfirmasi Hapus/Edit) --}}
    <div id="appDialogBackdrop" class="modal-backdrop app-dialog-backdrop" role="dialog" aria-modal="true" aria-labelledby="appDialogTitle">
        <div class="app-dialog">
            <div id="appDialogIcon" class="app-dialog__icon app-dialog__icon--success" aria-hidden="true"></div>
            <h3 id="appDialogTitle" class="app-dialog__title">Berhasil!</h3>
            <p id="appDialogMessage" class="app-dialog__message"></p>
            <div id="appDialogActions" class="app-dialog__actions"></div>
        </div>
    </div>

    <script>
    (() => {
        const backdrop = document.getElementById('appDialogBackdrop');
        const iconEl = document.getElementById('appDialogIcon');
        const titleEl = document.getElementById('appDialogTitle');
        const messageEl = document.getElementById('appDialogMessage');
        const actionsEl = document.getElementById('appDialogActions');

        const ICONS = {
            success: '<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
            warning: '<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
            danger: '<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        };

        let activeResolve = null;

        function closeDialog(result = false) {
            if (!backdrop) return;
            backdrop.classList.remove('is-open');
            if (activeResolve) {
                const resolve = activeResolve;
                activeResolve = null;
                resolve(result);
            }
        }

        function showDialog({ title, message, tone = 'success', buttons = [] }) {
            if (!backdrop) return Promise.resolve(false);
            iconEl.className = `app-dialog__icon app-dialog__icon--${tone}`;
            iconEl.innerHTML = ICONS[tone] || ICONS.success;
            titleEl.textContent = title;
            messageEl.textContent = message;
            actionsEl.innerHTML = '';

            return new Promise((resolve) => {
                activeResolve = resolve;
                buttons.forEach((cfg) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `btn ${cfg.className}`;
                    btn.textContent = cfg.label;
                    btn.addEventListener('click', () => closeDialog(cfg.value));
                    actionsEl.appendChild(btn);
                });
                backdrop.classList.add('is-open');
                const firstBtn = actionsEl.querySelector('button:last-child');
                if (firstBtn) firstBtn.focus();
            });
        }

        window.AppDialog = {
            success(message, title = 'Berhasil!') {
                return showDialog({
                    title,
                    message,
                    tone: 'success',
                    buttons: [{ label: 'OK', className: 'btn--primary', value: true }],
                });
            },
            confirm({
                title = 'Konfirmasi',
                message = 'Apakah Anda yakin?',
                confirmText = 'Ya',
                cancelText = 'Batal',
                tone = 'danger',
            } = {}) {
                const confirmClass = tone === 'danger' ? 'btn--danger' : 'btn--primary';
                return showDialog({
                    title,
                    message,
                    tone,
                    buttons: [
                        { label: cancelText, className: 'btn--secondary', value: false },
                        { label: confirmText, className: confirmClass, value: true },
                    ],
                });
            },
        };

        if (backdrop) {
            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop) closeDialog(false);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const sidebarToggleBtn = document.getElementById('btnToggleSidebar');
            if (sidebarToggleBtn) {
                sidebarToggleBtn.setAttribute(
                    'aria-expanded',
                    document.body.classList.contains('is-sidebar-collapsed') ? 'false' : 'true',
                );
                sidebarToggleBtn.addEventListener('click', () => {
                    const isCollapsed = document.body.classList.toggle('is-sidebar-collapsed');
                    sidebarToggleBtn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
                    localStorage.setItem('arsip_sidebar_collapsed', isCollapsed ? '1' : '0');
                });
            }

            const liveClockEl = document.getElementById('liveClock');
            if (liveClockEl) {
                const pad = (n) => String(n).padStart(2, '0');
                const tickClock = () => {
                    const now = new Date();
                    liveClockEl.textContent = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
                };
                setInterval(tickClock, 1000);
            }

            const sessionEl = document.getElementById('sessionStatusPayload');
            if (sessionEl && sessionEl.dataset.status) {
                window.AppDialog.success(sessionEl.dataset.status);
            }

            document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
                form.addEventListener('submit', async (event) => {
                    if (form.dataset.confirmed === '1') return;
                    event.preventDefault();
                    const ok = await window.AppDialog.confirm({
                        title: 'Hapus Data?',
                        message: form.dataset.confirmDelete || 'Apakah Anda yakin ingin menghapus data ini?',
                        confirmText: 'Ya, Hapus',
                        cancelText: 'Batal',
                        tone: 'danger',
                    });
                    if (ok) {
                        form.dataset.confirmed = '1';
                        form.submit();
                    }
                });
            });

            document.querySelectorAll('form[data-confirm-edit-input]').forEach((form) => {
                form.addEventListener('submit', async (event) => {
                    if (form.dataset.confirmed === '1') return;
                    const idxInput = document.getElementById(form.dataset.confirmEditInput);
                    if (!idxInput || idxInput.value === '') return;

                    event.preventDefault();
                    const ok = await window.AppDialog.confirm({
                        title: 'Simpan Perubahan?',
                        message: form.dataset.confirmEditMessage || 'Apakah Anda yakin ingin memperbarui data ini?',
                        confirmText: 'Ya, Simpan',
                        cancelText: 'Batal',
                        tone: 'warning',
                    });
                    if (ok) {
                        form.dataset.confirmed = '1';
                        form.submit();
                    }
                });
            });

            function closeAllFloatingMenus() {
                document.querySelectorAll('[data-action-menu].is-open, [data-export-menu].is-open, [data-notif-menu].is-open, [data-profile-menu].is-open').forEach((menu) => {
                    menu.classList.remove('is-open');
                    const btn = menu.querySelector('[data-action-trigger], [data-export-trigger], [data-notif-trigger], [data-profile-trigger]');
                    const dropdown = menu.querySelector('.action-menu__dropdown, .export-menu__dropdown, .notif-dropdown, .profile-dropdown');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                    if (dropdown) {
                        dropdown.style.top = '';
                        dropdown.style.left = '';
                    }
                });
            }

            function positionFloatingDropdown(trigger, dropdown) {
                const rect = trigger.getBoundingClientRect();
                const gap = 4;
                const margin = 8;

                dropdown.style.top = '0px';
                dropdown.style.left = '0px';

                const ddRect = dropdown.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom - margin;
                const spaceAbove = rect.top - margin;

                let top = rect.bottom + gap;
                if (spaceBelow < ddRect.height && spaceAbove > spaceBelow) {
                    top = Math.max(margin, rect.top - ddRect.height - gap);
                } else if (spaceBelow < ddRect.height) {
                    top = Math.max(margin, window.innerHeight - ddRect.height - margin);
                }

                const left = Math.min(
                    window.innerWidth - ddRect.width - margin,
                    Math.max(margin, rect.right - ddRect.width),
                );

                dropdown.style.top = `${Math.round(top)}px`;
                dropdown.style.left = `${Math.round(left)}px`;
            }

            document.addEventListener('click', (event) => {
                const trigger = event.target.closest('[data-action-trigger], [data-export-trigger], [data-notif-trigger], [data-profile-trigger]');
                if (trigger) {
                    event.stopPropagation();
                    const isExport = trigger.hasAttribute('data-export-trigger');
                    const isNotif = trigger.hasAttribute('data-notif-trigger');
                    const isProfile = trigger.hasAttribute('data-profile-trigger');
                    const menuSelector = isProfile ? '[data-profile-menu]' : (isNotif ? '[data-notif-menu]' : (isExport ? '[data-export-menu]' : '[data-action-menu]'));
                    const ddSelector = isProfile ? '.profile-dropdown' : (isNotif ? '.notif-dropdown' : (isExport ? '.export-menu__dropdown' : '.action-menu__dropdown'));
                    const menu = trigger.closest(menuSelector);
                    const dropdown = menu ? menu.querySelector(ddSelector) : null;
                    const willOpen = menu ? !menu.classList.contains('is-open') : false;

                    closeAllFloatingMenus();

                    if (willOpen && menu && dropdown) {
                        menu.classList.add('is-open');
                        trigger.setAttribute('aria-expanded', 'true');
                        positionFloatingDropdown(trigger, dropdown);
                    }
                    return;
                }

                const exportItem = event.target.closest('[data-export-format]');
                if (exportItem) {
                    const format = exportItem.dataset.exportFormat === 'excel' ? 'Excel (.xlsx)' : 'PDF (.pdf)';
                    const label = exportItem.dataset.exportLabel || 'Data Arsip';
                    closeAllFloatingMenus();
                    window.AppDialog.success(`${label} siap diekspor ke format ${format}.`);
                    return;
                }

                if (event.target.closest('button.action-menu__item') || (!event.target.closest('.action-menu__dropdown') && !event.target.closest('.export-menu__dropdown') && !event.target.closest('.notif-dropdown') && !event.target.closest('.profile-dropdown'))) {
                    closeAllFloatingMenus();
                }
            });

            window.addEventListener('scroll', closeAllFloatingMenus, { passive: true });
            window.addEventListener('resize', closeAllFloatingMenus, { passive: true });
            document.querySelectorAll('.table-wrap').forEach((wrap) => {
                wrap.addEventListener('scroll', closeAllFloatingMenus, { passive: true });
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeAllFloatingMenus();
            });
        });

        window.setupTableFilter = function setupTableFilter({
            prefix,
            searchInput,
            searchBtn,
            rowSelector,
            emptyRow,
            summaryEl,
            noAttr,
            checkSelector,
            onAfterFilter,
        }) {
            const toggleBtn = document.querySelector(`[data-filter-toggle="${prefix}"]`);
            const badgeEl = document.querySelector(`[data-filter-badge="${prefix}"]`);
            const filterBar = document.getElementById(`${prefix}FilterBar`);
            const resetBtn = document.getElementById(`${prefix}FilterReset`);
            const controls = filterBar ? Array.from(filterBar.querySelectorAll('[data-filter-control]')) : [];

            function updateBadge() {
                const activeCount = controls.filter((c) => c.value !== '').length;
                if (badgeEl) {
                    badgeEl.textContent = String(activeCount);
                    badgeEl.style.display = activeCount > 0 ? 'inline-grid' : 'none';
                }
                if (toggleBtn) {
                    toggleBtn.classList.toggle('has-active', activeCount > 0);
                }
            }

            function apply() {
                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                const filters = {};
                controls.forEach((c) => {
                    filters[c.dataset.filterControl] = c.value.trim().toLowerCase();
                });

                const rows = Array.from(document.querySelectorAll(rowSelector));
                let visibleCount = 0;

                rows.forEach((row) => {
                    const matchesSearch = !query || (row.dataset.search || '').includes(query);
                    const matchesTahun = !filters.tahun || (row.dataset.tahun || '') === filters.tahun;
                    const matchesStatus = !filters.status || (row.dataset.status || '').toLowerCase() === filters.status;
                    const matchesKet = !filters.keterangan || (row.dataset.keterangan || '').toLowerCase() === filters.keterangan;
                    const matches = matchesSearch && matchesTahun && matchesStatus && matchesKet;

                    row.style.display = matches ? '' : 'none';
                    if (matches) {
                        visibleCount += 1;
                        if (noAttr) {
                            const noCell = row.querySelector(`[${noAttr}]`);
                            if (noCell) noCell.textContent = String(visibleCount);
                        }
                    } else if (checkSelector) {
                        const cb = row.querySelector(checkSelector);
                        if (cb) cb.checked = false;
                    }
                });

                if (emptyRow) {
                    emptyRow.style.display = visibleCount === 0 ? '' : 'none';
                }

                if (summaryEl) {
                    summaryEl.textContent = visibleCount > 0
                        ? `Menampilkan 1 - ${visibleCount} dari ${visibleCount} data`
                        : 'Menampilkan 0 dari 0 data';
                }

                updateBadge();
                if (typeof onAfterFilter === 'function') onAfterFilter();
            }

            if (toggleBtn && filterBar) {
                toggleBtn.addEventListener('click', () => {
                    const isOpen = filterBar.classList.toggle('is-open');
                    toggleBtn.classList.toggle('is-open', isOpen);
                    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }

            if (searchInput) searchInput.addEventListener('input', apply);
            if (searchBtn) searchBtn.addEventListener('click', apply);
            controls.forEach((control) => control.addEventListener('change', apply));

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    controls.forEach((c) => {
                        c.value = '';
                    });
                    apply();
                });
            }

            return { apply };
        };
    })();
    </script>

    @stack('scripts')
</body>
</html>
