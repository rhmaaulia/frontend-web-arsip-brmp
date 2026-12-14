@extends('layouts.app')

@section('title', 'Usul Serah | Arsip BRMP Agroklimat')

@section('content')
    @include('arsip.partials.workflow-list', [
        'icon' => 'usul-serah',
        'detailFrom' => 'usul-serah',
        'title' => 'USUL SERAH',
        'subtitle' => 'Daftar arsip dalam proses usulan penyerahan ke arsip statis',
        'primaryAction' => null,
        'moveTarget' => 'Arsip Serah',
        'hideStatus' => true,
        'dateLabel' => 'Tanggal Usul Serah',
        'noteLabel' => 'Keterangan Akhir',
        'items' => [
            [
                'kode' => '05.01.02',
                'uraian' => 'Laporan Program Strategis Tahun 2020',
                'tahun' => '2020',
                'tanggal' => '10/05/2025',
                'status' => 'Disetujui',
                'badge' => 'badge--success',
                'note' => 'Permanen',
                'lokasi' => 'Gedung B - Rak 1 - Boks 2 - Folder 01',
            ],
            [
                'kode' => '04.01.03',
                'uraian' => 'Administrasi Pengelolaan Barang Milik Negara',
                'tahun' => '2023',
                'tanggal' => '18/05/2025',
                'status' => 'Disetujui',
                'badge' => 'badge--success',
                'note' => 'Permanen',
                'lokasi' => 'Gedung B - Rak 1 - Boks 2 - Folder 03',
            ],
        ],
    ])
@endsection
