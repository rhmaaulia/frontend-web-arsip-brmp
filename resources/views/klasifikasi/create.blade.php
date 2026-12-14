@extends('layouts.app')

@section('title', 'Input Kode Klasifikasi | Arsip BRMP Agroklimat')

@section('content')
    <section class="page-heading">
        <div class="page-heading__main">
            <div class="page-heading__mark page-heading__mark--primary" aria-hidden="true">
                @include('partials.nav-icon', ['name' => 'input-klasifikasi', 'size' => 22])
            </div>
            <div>
                <h1>INPUT KODE KLASIFIKASI</h1>
                <p>Kelola kode klasifikasi untuk pengelompokan arsip</p>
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
        {{-- Kolom Kiri: Form Tambah / Edit Kode Klasifikasi --}}
        <section class="card">
            <div class="card__header">
                <h2 id="klasifikasiFormTitle" class="card__title">TAMBAH KODE KLASIFIKASI</h2>
            </div>
            <div class="card__body">
                <form id="klasifikasiForm" method="POST" action="{{ route('klasifikasi.store') }}" data-confirm-edit-input="editing_index" data-confirm-edit-message="Apakah Anda yakin ingin memperbarui kode klasifikasi ini?">
                    @csrf
                    <input type="hidden" name="editing_index" id="editing_index" value="{{ old('editing_index') }}">

                    <div class="form-rows">
                        <div class="form-group">
                            <label class="form-label" for="kode_klasifikasi">Kode Klasifikasi<span class="form-required">*</span></label>
                            <input
                                type="text"
                                id="kode_klasifikasi"
                                name="kode_klasifikasi"
                                class="form-control"
                                placeholder="Contoh: KU.01"
                                value="{{ old('kode_klasifikasi') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="nama_klasifikasi">Nama Klasifikasi<span class="form-required">*</span></label>
                            <input
                                type="text"
                                id="nama_klasifikasi"
                                name="nama_klasifikasi"
                                class="form-control"
                                placeholder="Contoh: Perencanaan"
                                value="{{ old('nama_klasifikasi') }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="uraian">Uraian</label>
                            <textarea
                                id="uraian"
                                name="uraian"
                                class="form-control form-control--textarea"
                                rows="4"
                                placeholder="Keterangan singkat klasifikasi"
                            >{{ old('uraian') }}</textarea>
                        </div>
                    </div>

                    <div class="form-actions form-actions--end">
                        <button type="button" id="btnResetKlasifikasi" class="btn btn--secondary btn--sm">RESET</button>
                        <button type="submit" id="btnSubmitKlasifikasi" class="btn btn--primary btn--sm">SIMPAN</button>
                    </div>
                </form>
            </div>
        </section>

        {{-- Kolom Kanan: Daftar Kode Klasifikasi --}}
        <section class="card">
            <div class="card__header card__header--stack">
                <h2 class="card__title">DAFTAR KODE KLASIFIKASI</h2>
                <p class="card__subtitle">{{ count($klasifikasiRecords) }} data tersimpan</p>
            </div>

            <div class="card__body">
                <div class="list-toolbar list-toolbar--inline">
                    <div class="list-toolbar__left">
                        <div class="list-toolbar__search">
                            <input
                                type="text"
                                id="searchKlasifikasiTable"
                                class="form-control"
                                placeholder="Cari kode, nama, atau uraian..."
                                aria-label="Cari kode, nama, atau uraian"
                            >
                            <button type="button" id="btnSearchKlasifikasiTable" class="btn btn--brand btn--icon" aria-label="Cari">
                                <img src="{{ asset('assets/archive-lists/e80b1.svg') }}" alt="" width="14" height="14" aria-hidden="true">
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 48px;">No.</th>
                                <th>Kode</th>
                                <th>Nama Klasifikasi</th>
                                <th>Uraian</th>
                                <th class="text-center" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($klasifikasiRecords as $index => $record)
                                <tr
                                    data-klasifikasi-row
                                    data-search="{{ strtolower($record['kode_klasifikasi'] . ' ' . $record['nama_klasifikasi'] . ' ' . $record['uraian']) }}"
                                >
                                    <td class="text-center" data-klasifikasi-no>{{ $index + 1 }}</td>
                                    <td>{{ $record['kode_klasifikasi'] }}</td>
                                    <td>{{ $record['nama_klasifikasi'] }}</td>
                                    <td class="cell-wrap">{{ $record['uraian'] !== '' ? $record['uraian'] : '-' }}</td>
                                    <td class="text-center">
                                        <div class="table-actions">
                                            <button
                                                type="button"
                                                class="btn btn--ghost-primary"
                                                data-edit-klasifikasi
                                                data-index="{{ $index }}"
                                                data-kode="{{ $record['kode_klasifikasi'] }}"
                                                data-nama="{{ $record['nama_klasifikasi'] }}"
                                                data-uraian="{{ $record['uraian'] }}"
                                                title="Edit"
                                                aria-label="Edit"
                                            >
                                                <img src="{{ asset('assets/input-data/c720a.svg') }}" alt="" width="16" height="16">
                                            </button>

                                            <form method="POST" action="{{ route('klasifikasi.destroy', $index) }}" data-confirm-delete="Apakah Anda yakin ingin menghapus kode klasifikasi ini?">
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
                                    <td colspan="5" class="table-empty">Belum menampilkan data</td>
                                </tr>
                            @endforelse
                            <tr id="klasifikasiEmptyFilterRow" style="display: none;">
                                <td colspan="5" class="table-empty">Belum menampilkan data</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-footer">
                @php
                    $totalRecords = count($klasifikasiRecords);
                @endphp
                <span id="klasifikasiTableSummary">Menampilkan {{ $totalRecords > 0 ? '1 - ' . $totalRecords : '0' }} dari {{ $totalRecords }} data</span>
                <div class="pagination" aria-label="Paginasi daftar kode klasifikasi">
                    <button type="button" class="page-btn is-active" aria-current="page">1</button>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const formTitle = document.getElementById('klasifikasiFormTitle');
    const editingIndexInput = document.getElementById('editing_index');
    const kodeInput = document.getElementById('kode_klasifikasi');
    const namaInput = document.getElementById('nama_klasifikasi');
    const uraianInput = document.getElementById('uraian');
    const btnReset = document.getElementById('btnResetKlasifikasi');
    const btnSubmit = document.getElementById('btnSubmitKlasifikasi');

    document.querySelectorAll('[data-edit-klasifikasi]').forEach((btn) => {
        btn.addEventListener('click', () => {
            editingIndexInput.value = btn.dataset.index;
            kodeInput.value = btn.dataset.kode;
            namaInput.value = btn.dataset.nama;
            uraianInput.value = btn.dataset.uraian;

            formTitle.textContent = 'EDIT KODE KLASIFIKASI';
            btnSubmit.textContent = 'PERBARUI';
            kodeInput.focus();
        });
    });

    btnReset.addEventListener('click', () => {
        editingIndexInput.value = '';
        kodeInput.value = '';
        namaInput.value = '';
        uraianInput.value = '';

        formTitle.textContent = 'TAMBAH KODE KLASIFIKASI';
        btnSubmit.textContent = 'SIMPAN';
    });

    const searchKlasifikasiInput = document.getElementById('searchKlasifikasiTable');
    const searchKlasifikasiBtn = document.getElementById('btnSearchKlasifikasiTable');
    const klasifikasiSummaryEl = document.getElementById('klasifikasiTableSummary');
    const klasifikasiEmptyFilterRow = document.getElementById('klasifikasiEmptyFilterRow');

    function filterKlasifikasiRows() {
        const query = (searchKlasifikasiInput ? searchKlasifikasiInput.value : '').trim().toLowerCase();
        const rows = Array.from(document.querySelectorAll('[data-klasifikasi-row]'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const matches = !query || (row.dataset.search || '').includes(query);
            row.style.display = matches ? '' : 'none';
            if (matches) {
                visibleCount += 1;
                const noCell = row.querySelector('[data-klasifikasi-no]');
                if (noCell) noCell.textContent = String(visibleCount);
            }
        });

        if (klasifikasiEmptyFilterRow && rows.length > 0) {
            klasifikasiEmptyFilterRow.style.display = visibleCount === 0 ? '' : 'none';
        }
        if (klasifikasiSummaryEl) {
            klasifikasiSummaryEl.textContent = visibleCount > 0
                ? `Menampilkan 1 - ${visibleCount} dari ${visibleCount} data`
                : 'Menampilkan 0 dari 0 data';
        }
    }

    if (searchKlasifikasiInput) searchKlasifikasiInput.addEventListener('input', filterKlasifikasiRows);
    if (searchKlasifikasiBtn) searchKlasifikasiBtn.addEventListener('click', filterKlasifikasiRows);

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
