@extends('layouts.app')

@section('title', 'Arsip Musnah | Arsip BRMP Agroklimat')

@section('content')
    @include('arsip.partials.workflow-list', [
        'icon' => 'arsip-musnah',
        'detailFrom' => 'arsip-musnah',
        'title' => 'ARSIP MUSNAH',
        'subtitle' => 'Daftar arsip yang telah selesai diproses',
        'primaryAction' => null,
        'moveTarget' => null,
        'hideStatus' => true,
        'hideNoteColumn' => true,
        'showKeteranganColumn' => true,
        'dateLabel' => 'Tanggal Musnah',
        'noteLabel' => 'Keterangan Akhir',
        'items' => [
            [
                'kode' => '06.02.01',
                'uraian' => 'Surat Undangan Rapat',
                'tahun' => '2020',
                'tanggal' => '10/05/2024',
                'status' => 'Selesai',
                'badge' => 'badge--purple',
                'note' => 'Musnah',
                'lokasi' => 'Gedung B - Rak 2 - Boks 2 - Folder 01',
                'keterangan' => 'Arsip telah selesai diproses untuk dimusnahkan.',
            ],
        ],
    ])
@endsection
