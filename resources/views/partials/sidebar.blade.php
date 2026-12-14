<aside class="sidebar">
    <a href="{{ url('/') }}" class="sidebar__brand">
        <span class="sidebar__brand-name">ARSIP BRMP AGROKLIMAT</span>
    </a>

    <nav class="sidebar__nav" aria-label="Navigasi utama">
        <section class="sidebar__section">
            <p class="sidebar__section-title">Menu Utama</p>

            <a href="{{ url('/') }}" class="sidebar__link {{ request()->is('/') ? 'is-active' : '' }}" title="Dashboard">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'dashboard', 'size' => 17])</span><span class="sidebar__label">Dashboard</span>
            </a>
            <a href="{{ route('arsip.aktif') }}" class="sidebar__link {{ request()->routeIs('arsip.aktif', 'arsip.show') ? 'is-active' : '' }}" title="Arsip Aktif">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'arsip-aktif', 'size' => 17])</span><span class="sidebar__label">Arsip Aktif</span>
            </a>
            <a href="{{ route('arsip.inaktif') }}" class="sidebar__link {{ request()->routeIs('arsip.inaktif', 'arsip.inaktif.show') ? 'is-active' : '' }}" title="Arsip Inaktif">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'arsip-inaktif', 'size' => 17])</span><span class="sidebar__label">Arsip Inaktif</span>
            </a>
            <a href="{{ route('arsip.usul-serah') }}" class="sidebar__link {{ request()->routeIs('arsip.usul-serah') ? 'is-active' : '' }}" title="Usul Serah">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'usul-serah', 'size' => 17])</span><span class="sidebar__label">Usul Serah</span>
            </a>
            <a href="{{ route('arsip.usul-musnah') }}" class="sidebar__link {{ request()->routeIs('arsip.usul-musnah') ? 'is-active' : '' }}" title="Usul Musnah">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'usul-musnah', 'size' => 17])</span><span class="sidebar__label">Usul Musnah</span>
            </a>
            <a href="{{ route('arsip.serah') }}" class="sidebar__link {{ request()->routeIs('arsip.serah') ? 'is-active' : '' }}" title="Arsip Serah">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'arsip-serah', 'size' => 17])</span><span class="sidebar__label">Arsip Serah</span>
            </a>
            <a href="{{ route('arsip.musnah') }}" class="sidebar__link {{ request()->routeIs('arsip.musnah') ? 'is-active' : '' }}" title="Arsip Musnah">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'arsip-musnah', 'size' => 17])</span><span class="sidebar__label">Arsip Musnah</span>
            </a>
        </section>

        <section class="sidebar__section">
            <p class="sidebar__section-title">Input Data</p>
            <a href="{{ route('arsip.create') }}" class="sidebar__link {{ request()->routeIs('arsip.create') ? 'is-active' : '' }}" title="Input Data Arsip">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'input-arsip', 'size' => 17])</span><span class="sidebar__label">Input Data Arsip</span>
            </a>
            <a href="{{ route('jra.create') }}" class="sidebar__link {{ request()->routeIs('jra.create') ? 'is-active' : '' }}" title="Input Data JRA">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'input-jra', 'size' => 17])</span><span class="sidebar__label">Input Data JRA</span>
            </a>
            <a href="{{ route('klasifikasi.create') }}" class="sidebar__link {{ request()->routeIs('klasifikasi.create') ? 'is-active' : '' }}" title="Input Kode Klasifikasi">
                <span class="sidebar__icon">@include('partials.nav-icon', ['name' => 'input-klasifikasi', 'size' => 17])</span><span class="sidebar__label">Input Kode Klasifikasi</span>
            </a>
        </section>
    </nav>

    <div class="sidebar__footer">
        <a href="{{ route('login') }}" class="sidebar__logout">
            <span class="sidebar__icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </span><span class="sidebar__logout-label">Logout</span>
        </a>
    </div>
</aside>
