<header class="topbar">
    <div class="topbar__left">
        <button
            class="topbar__menu"
            type="button"
            id="btnToggleSidebar"
            title="Buka atau tutup sidebar"
            aria-label="Buka atau tutup sidebar"
            aria-expanded="true"
        >
            <img src="{{ asset('assets/page1/785c7.svg') }}" alt="" width="20" height="20">
        </button>
    </div>

    <div class="topbar__right">
        <div class="notif-menu" data-notif-menu>
            <button
                type="button"
                id="btnNotifications"
                class="topbar__search"
                data-notif-trigger
                title="Notifikasi"
                aria-label="Notifikasi"
                aria-expanded="false"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </button>
            <div class="notif-dropdown" role="dialog" aria-label="Daftar notifikasi">
                <div class="notif-dropdown__header">
                    <strong>Notifikasi</strong>
                    <span>0 belum dibaca</span>
                </div>
                <div class="notif-dropdown__empty">
                    <div class="notif-dropdown__empty-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                    </div>
                    <p>Belum ada notifikasi</p>
                    <small>Pemberitahuan sistem akan muncul di sini.</small>
                </div>
            </div>
        </div>
        <span class="topbar__divider"></span>
        <div class="profile-menu" data-profile-menu>
            <button
                type="button"
                id="btnAdminProfile"
                class="profile-trigger"
                data-profile-trigger
                aria-haspopup="menu"
                aria-expanded="false"
                title="Profil Admin"
            >
                <span class="topbar__avatar">
                    <img src="{{ asset('assets/page1/9c954.png') }}" alt="Foto profil John Doe" width="30" height="30">
                </span>
                <div class="topbar__user">
                    <strong>John Doe</strong>
                    <span>Admin</span>
                </div>
                <svg class="profile-trigger__caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>

            <div class="profile-dropdown" role="menu" aria-label="Menu profil admin">
                <div class="profile-dropdown__header">
                    <span class="profile-dropdown__avatar">
                        <img src="{{ asset('assets/page1/9c954.png') }}" alt="Foto profil John Doe" width="38" height="38">
                    </span>
                    <div class="profile-dropdown__info">
                        <strong>John Doe</strong>
                        <span>Administrator Arsip</span>
                    </div>
                </div>
                <div class="profile-dropdown__meta">
                    <div class="profile-dropdown__meta-row">
                        <span>Username</span>
                        <strong>admin</strong>
                    </div>
                    <div class="profile-dropdown__meta-row">
                        <span>Unit Kerja</span>
                        <strong>BRMP Agroklimat</strong>
                    </div>
                </div>
                <div class="profile-dropdown__footer">
                    <a href="{{ route('login') }}" class="profile-dropdown__logout" role="menuitem">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
