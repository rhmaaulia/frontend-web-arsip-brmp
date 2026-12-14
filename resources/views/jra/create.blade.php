@extends('layouts.app')

@section('title', 'Input Data JRA | Arsip BRMP Agroklimat')

@section('content')
    <section class="page-heading">
        <div class="page-heading__main">
            <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                @include('partials.nav-icon', ['name' => 'input-jra', 'size' => 22])
            </div>
            <div>
                <h1>INPUT DATA JRA</h1>
                <p>Kelola jadwal retensi dan keterangan akhir arsip</p>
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

    @if ($errors->any())
        <div class="alert alert--info" role="alert">
            <span>{{ $errors->first() }}</span>
            <button type="button" class="btn btn--secondary btn--sm" onclick="this.parentElement.remove()">Tutup</button>
        </div>
    @endif

    <div class="split-layout split-layout--sidebar-form">
        {{-- Kolom Kiri: Form Tambah / Edit JRA --}}
        <section class="card">
            <div class="card__header">
                <h2 id="jraFormTitle" class="card__title">TAMBAH JADWAL RETENSI ARSIP</h2>
            </div>
            <div class="card__body">
                <form id="jraForm" method="POST" action="{{ route('jra.store') }}" data-confirm-edit-input="editing_index" data-confirm-edit-message="Apakah Anda yakin ingin memperbarui data JRA ini?">
                    @csrf
                    <input type="hidden" name="editing_index" id="editing_index" value="{{ old('editing_index') }}">

                    <div class="form-rows">
                        <div class="form-group">
                            <label class="form-label" for="kode_jra">Kode JRA<span class="form-required">*</span></label>
                            <input
                                type="text"
                                id="kode_jra"
                                name="kode_jra"
                                class="form-control"
                                placeholder="Contoh: JRA-001"
                                value="{{ old('kode_jra') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="jenis_arsip">Jenis Arsip<span class="form-required">*</span></label>
                            <input
                                type="text"
                                id="jenis_arsip"
                                name="jenis_arsip"
                                class="form-control"
                                placeholder="Contoh: Proposal Kegiatan"
                                value="{{ old('jenis_arsip') }}"
                                required
                            >
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="masa_aktif">Masa Aktif</label>
                                <div class="input-inline-unit">
                                    <input
                                        type="number"
                                        min="0"
                                        id="masa_aktif"
                                        name="masa_aktif"
                                        value="{{ old('masa_aktif') }}"
                                    >
                                    <span class="input-inline-unit__label">Tahun</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="masa_inaktif">Masa Inaktif</label>
                                <div class="input-inline-unit">
                                    <input
                                        type="number"
                                        min="0"
                                        id="masa_inaktif"
                                        name="masa_inaktif"
                                        value="{{ old('masa_inaktif') }}"
                                    >
                                    <span class="input-inline-unit__label">Tahun</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="keterangan_akhir">Keterangan Akhir</label>
                            <select id="keterangan_akhir" name="keterangan_akhir" class="form-control">
                                @foreach (['Musnah', 'Permanen'] as $opsi)
                                    <option value="{{ $opsi }}" @selected(old('keterangan_akhir', 'Musnah') === $opsi)>
                                        {{ $opsi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-actions form-actions--end">
                        <button type="button" id="btnResetJra" class="btn btn--secondary btn--sm">RESET</button>
                        <button type="submit" id="btnSubmitJra" class="btn btn--primary btn--sm">SIMPAN</button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Kolom Kanan: Daftar Jadwal Retensi Arsip --}}
        <section class="card">
            <div class="card__header card__header--stack">
                <h2 class="card__title">DAFTAR JADWAL RETENSI ARSIP</h2>
                <p class="card__subtitle">{{ count($jraRecords) }} data tersimpan</p>
            </div>

            <div class="card__body">
                <div class="list-toolbar list-toolbar--inline">
                    <div class="list-toolbar__left">
                        <div class="list-toolbar__search">
                            <input
                                type="text"
                                id="searchJraTable"
                                class="form-control"
                                placeholder="Cari kode atau jenis arsip..."
                                aria-label="Cari kode atau jenis arsip"
                            >
                            <button type="button" id="btnSearchJraTable" class="btn btn--brand btn--icon" aria-label="Cari">
                                <img src="{{ asset('assets/archive-lists/e80b1.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                            </button>
                        </div>
                    </div>
                    <select id="filterJraKeterangan" class="form-control" style="width: auto; min-width: 170px;" aria-label="Filter keterangan akhir JRA">
                        <option value="">Semua Keterangan</option>
                        <option value="musnah">Musnah</option>
                        <option value="permanen">Permanen</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 48px;">No.</th>
                                <th>Kode JRA</th>
                                <th>Jenis Arsip</th>
                                <th>Masa Aktif</th>
                                <th>Masa Inaktif</th>
                                <th>Keterangan Akhir</th>
                                <th class="text-center" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jraRecords as $index => $record)
                                <tr
                                    data-jra-row
                                    data-keterangan="{{ strtolower($record['keterangan_akhir']) }}"
                                    data-search="{{ strtolower($record['kode_jra'] . ' ' . $record['jenis_arsip'] . ' ' . $record['keterangan_akhir']) }}"
                                >
                                    <td class="text-center" data-jra-no>{{ $index + 1 }}</td>
                                    <td>{{ $record['kode_jra'] }}</td>
                                    <td>{{ $record['jenis_arsip'] }}</td>
                                    <td>{{ $record['masa_aktif'] }} Tahun</td>
                                    <td>{{ $record['masa_inaktif'] }} Tahun</td>
                                    <td>{{ $record['keterangan_akhir'] }}</td>
                                    <td class="text-center">
                                        <div class="table-actions">
                                            <button
                                                type="button"
                                                class="btn btn--ghost-primary"
                                                data-edit-jra
                                                data-index="{{ $index }}"
                                                data-kode="{{ $record['kode_jra'] }}"
                                                data-jenis="{{ $record['jenis_arsip'] }}"
                                                data-aktif="{{ $record['masa_aktif'] }}"
                                                data-inaktif="{{ $record['masa_inaktif'] }}"
                                                data-keterangan="{{ $record['keterangan_akhir'] }}"
                                                title="Edit"
                                                aria-label="Edit"
                                            >
                                                <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="16" height="16">
                                            </button>

                                            <form method="POST" action="{{ route('jra.destroy', $index) }}" data-confirm-delete="Apakah Anda yakin ingin menghapus data JRA ini?">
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
                                    <td colspan="7" class="table-empty">Belum menampilkan data</td>
                                </tr>
                            @endforelse
                            <tr id="jraEmptyFilterRow" style="display: none;">
                                <td colspan="7" class="table-empty">Belum menampilkan data</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-footer">
                @php
                    $totalRecords = count($jraRecords);
                @endphp
                <span id="jraTableSummary">Menampilkan {{ $totalRecords > 0 ? '1 - ' . $totalRecords : '0' }} dari {{ $totalRecords }} data</span>
                <div class="pagination" aria-label="Paginasi daftar JRA">
                    <button type="button" class="page-btn is-active" aria-current="page">1</button>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const formTitle = document.getElementById('jraFormTitle');
    const editingIndexInput = document.getElementById('editing_index');
    const kodeJraInput = document.getElementById('kode_jra');
    const jenisArsipInput = document.getElementById('jenis_arsip');
    const masaAktifInput = document.getElementById('masa_aktif');
    const masaInaktifInput = document.getElementById('masa_inaktif');
    const keteranganInput = document.getElementById('keterangan_akhir');
    const btnReset = document.getElementById('btnResetJra');
    const btnSubmit = document.getElementById('btnSubmitJra');

    document.querySelectorAll('[data-edit-jra]').forEach((btn) => {
        btn.addEventListener('click', () => {
            editingIndexInput.value = btn.dataset.index;
            kodeJraInput.value = btn.dataset.kode;
            jenisArsipInput.value = btn.dataset.jenis;
            masaAktifInput.value = btn.dataset.aktif;
            masaInaktifInput.value = btn.dataset.inaktif;
            keteranganInput.value = btn.dataset.keterangan;

            formTitle.textContent = 'EDIT JADWAL RETENSI ARSIP';
            btnSubmit.textContent = 'PERBARUI';
            kodeJraInput.focus();
        });
    });

    btnReset.addEventListener('click', () => {
        editingIndexInput.value = '';
        kodeJraInput.value = '';
        jenisArsipInput.value = '';
        masaAktifInput.value = '';
        masaInaktifInput.value = '';
        keteranganInput.value = 'Musnah';

        formTitle.textContent = 'TAMBAH JADWAL RETENSI ARSIP';
        btnSubmit.textContent = 'SIMPAN';
    });

    const searchJraInput = document.getElementById('searchJraTable');
    const searchJraBtn = document.getElementById('btnSearchJraTable');
    const filterJraKet = document.getElementById('filterJraKeterangan');
    const jraSummaryEl = document.getElementById('jraTableSummary');
    const jraEmptyFilterRow = document.getElementById('jraEmptyFilterRow');

    function filterJraRows() {
        const query = (searchJraInput ? searchJraInput.value : '').trim().toLowerCase();
        const ket = (filterJraKet ? filterJraKet.value : '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('[data-jra-row]'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const matchesQuery = !query || (row.dataset.search || '').includes(query);
            const matchesKet = !ket || (row.dataset.keterangan || '') === ket;
            const matches = matchesQuery && matchesKet;
            row.style.display = matches ? '' : 'none';
            if (matches) {
                visibleCount += 1;
                const noCell = row.querySelector('[data-jra-no]');
                if (noCell) noCell.textContent = String(visibleCount);
            }
        });

        if (jraEmptyFilterRow && rows.length > 0) {
            jraEmptyFilterRow.style.display = visibleCount === 0 ? '' : 'none';
        }
        if (jraSummaryEl) {
            jraSummaryEl.textContent = visibleCount > 0
                ? `Menampilkan 1 - ${visibleCount} dari ${visibleCount} data`
                : 'Menampilkan 0 dari 0 data';
        }
    }

    if (searchJraInput) searchJraInput.addEventListener('input', filterJraRows);
    if (searchJraBtn) searchJraBtn.addEventListener('click', filterJraRows);
    if (filterJraKet) filterJraKet.addEventListener('change', filterJraRows);

    const clockEl = document.getElementById('liveClock');
    if (clockEl) {
        setInterval(() => {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            clockEl.textContent = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
        }, 1000);
    }
});
</script>
@endpush
