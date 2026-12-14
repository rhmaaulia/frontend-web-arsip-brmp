@php
    $years = collect($years ?? [])->filter()->unique()->sortDesc()->values();
    $statuses = collect($statuses ?? [])->filter()->unique()->values();
    $keterangans = collect($keterangans ?? [])->filter()->unique()->values();
@endphp

<div id="{{ $prefix }}FilterBar" class="filter-bar" data-filter-bar="{{ $prefix }}">
    <div class="filter-bar__fields">
        <div class="filter-field">
            <label for="{{ $prefix }}FilterTahun">Tahun</label>
            <select id="{{ $prefix }}FilterTahun" class="form-control" data-filter-control="tahun">
                <option value="">Semua Tahun</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        @if ($statuses->isNotEmpty())
            <div class="filter-field">
                <label for="{{ $prefix }}FilterStatus">Status</label>
                <select id="{{ $prefix }}FilterStatus" class="form-control" data-filter-control="status">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $statusOption)
                        <option value="{{ strtolower($statusOption) }}">{{ $statusOption }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if ($keterangans->isNotEmpty())
            <div class="filter-field">
                <label for="{{ $prefix }}FilterKeterangan">Keterangan Akhir</label>
                <select id="{{ $prefix }}FilterKeterangan" class="form-control" data-filter-control="keterangan">
                    <option value="">Semua Keterangan</option>
                    @foreach ($keterangans as $ketOption)
                        <option value="{{ strtolower($ketOption) }}">{{ $ketOption }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>

    <button type="button" id="{{ $prefix }}FilterReset" class="btn btn--secondary btn--sm" data-filter-reset>
        Reset Filter
    </button>
</div>
