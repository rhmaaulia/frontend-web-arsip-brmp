@extends('layouts.app')

@section('title', 'Arsip Serah | Arsip BRMP Agroklimat')

@section('content')
    @include('arsip.partials.workflow-list', [
        'icon' => 'arsip-serah',
        'detailFrom' => 'arsip-serah',
        'title' => 'ARSIP SERAH',
        'subtitle' => 'Daftar arsip yang telah selesai diproses',
        'primaryAction' => null,
        'moveTarget' => null,
        'hideStatus' => true,
        'hideNoteColumn' => true,
        'showKeteranganColumn' => true,
        'dateLabel' => 'Tanggal Serah',
        'noteLabel' => 'Keterangan Akhir',
        'items' => [
            [
                'kode' => '08.01.01',
                'uraian' => 'Laporan kegiatan 2020',
                'tahun' => '2020',
                'tanggal' => '10/05/2024',
                'status' => 'Selesai',
                'badge' => 'badge--purple',
                'note' => 'Permanen',
                'lokasi' => 'Gedung B - Rak 1 - Boks 3 - Folder 01',
                'keterangan' => 'Arsip telah diserahkan untuk penyimpanan permanen.',
            ],
        ],
    ])
@endsection
