@extends('layouts.app')

@section('title', 'Dashboard | Arsip BRMP Agroklimat')

@section('content')
    <section class="page-heading">
        <div class="page-heading__main">
            <div class="page-heading__mark page-heading__mark--crest" aria-hidden="true">
                <img src="{{ asset('assets/page1/bf2eb.svg') }}" alt="" width="58" height="58">
            </div>
            <div>
                <p class="eyebrow">Sistem Informasi Kearsipan</p>
                <h1>DASHBOARD ADMIN ARSIP</h1>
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

    <section class="dashboard-grid" aria-label="Menu pengelolaan arsip">
        <a href="{{ route('arsip.create') }}" class="dashboard-tile tone-blue">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'input-arsip', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">INPUT DATA ARSIP</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Input data arsip baru ke dalam sistem.</p>
        </a>

        <a href="{{ route('jra.create') }}" class="dashboard-tile tone-amber">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'input-jra', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">INPUT DATA JRA</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Kelola jadwal retensi dan keterangan akhir arsip.</p>
        </a>

        <a href="{{ route('klasifikasi.create') }}" class="dashboard-tile tone-indigo">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'input-klasifikasi', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">INPUT KODE KLASIFIKASI</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Kelola kode klasifikasi untuk pengelompokan arsip.</p>
        </a>

        <a href="{{ route('arsip.aktif') }}" class="dashboard-tile tone-green">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'arsip-aktif', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">ARSIP AKTIF</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang masih aktif digunakan.</p>
        </a>

        <a href="{{ route('arsip.inaktif') }}" class="dashboard-tile tone-orange">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'arsip-inaktif', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">ARSIP INAKTIF</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang sudah tidak aktif namun belum diserahkan.</p>
        </a>

        <a href="{{ route('arsip.usul-serah') }}" class="dashboard-tile tone-purple">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'usul-serah', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">USUL SERAH</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang diusulkan untuk diserahkan.</p>
        </a>

        <a href="{{ route('arsip.usul-musnah') }}" class="dashboard-tile tone-pink">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'usul-musnah', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">USUL MUSNAH</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang diusulkan untuk dimusnahkan.</p>
        </a>

        <a href="{{ route('arsip.serah') }}" class="dashboard-tile tone-teal">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'arsip-serah', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">ARSIP SERAH</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang telah diserahkan.</p>
        </a>

        <a href="{{ route('arsip.musnah') }}" class="dashboard-tile tone-slate">
            <span class="dashboard-tile__icon">
                @include('partials.nav-icon', ['name' => 'arsip-musnah', 'variant' => 'colored', 'size' => 28])
            </span>
            <h2 class="dashboard-tile__title">ARSIP MUSNAH</h2>
            <span class="dashboard-tile__rule"></span>
            <p class="dashboard-tile__description">Daftar arsip yang telah dimusnahkan.</p>
        </a>
    </section>
@endsection
