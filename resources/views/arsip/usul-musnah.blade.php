@extends('layouts.app')

@section('title', 'Usul Musnah | Arsip BRMP Agroklimat')

@section('content')
    @include('arsip.partials.workflow-list', [
        'icon' => 'usul-musnah',
        'detailFrom' => 'usul-musnah',
        'title' => 'USUL MUSNAH',
        'subtitle' => 'Daftar arsip dalam proses usulan pemusnahan',
        'primaryAction' => null,
        'moveTarget' => 'Arsip Musnah',
        'hideStatus' => true,
        'dateLabel' => 'Tanggal Usul Musnah',
        'noteLabel' => 'Keterangan Akhir',
        'items' => [
            [
                'kode' => '05.02.03',
                'uraian' => 'Kliping Berita Kegiatan Tahun 2019',
                'tahun' => '2019',
                'tanggal' => '05/05/2025',
                'status' => 'Selesai',
                'badge' => 'badge--purple',
                'note' => 'Musnah',
                'lokasi' => 'Gedung B - Rak 2 - Boks 1 - Folder 04',
            ],
            [
                'kode' => '04.02.01',
                'uraian' => 'Dokumen Keuangan Kegiatan Tahun 2021',
                'tahun' => '2021',
                'tanggal' => '27/05/2025',
                'status' => 'Selesai',
                'badge' => 'badge--purple',
                'note' => 'Musnah',
                'lokasi' => 'Gedung B - Rak 2 - Boks 2 - Folder 01',
            ],
        ],
    ])
@endsection
