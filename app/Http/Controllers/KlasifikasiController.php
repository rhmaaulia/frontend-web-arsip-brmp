<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KlasifikasiController extends Controller
{
    private const SESSION_KEY = 'klasifikasi_records';

    /**
     * Tampilkan halaman input dan daftar kode klasifikasi arsip.
     */
    public function create(Request $request): View
    {
        $klasifikasiRecords = self::resolveRecords($request);

        return view('klasifikasi.create', [
            'klasifikasiRecords' => $klasifikasiRecords,
        ]);
    }

    /**
     * Simpan data kode klasifikasi baru atau perbarui data yang sedang diedit.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_klasifikasi' => ['required', 'string', 'max:50'],
            'nama_klasifikasi' => ['required', 'string', 'max:255'],
            'uraian' => ['nullable', 'string', 'max:1000'],
            'editing_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $records = self::resolveRecords($request);
        $entry = [
            'kode_klasifikasi' => $validated['kode_klasifikasi'],
            'nama_klasifikasi' => $validated['nama_klasifikasi'],
            'uraian' => (string) ($validated['uraian'] ?? ''),
        ];

        $editingIndex = $validated['editing_index'] ?? null;

        if ($editingIndex !== null && array_key_exists($editingIndex, $records)) {
            $records[$editingIndex] = $entry;
            $message = 'Kode klasifikasi berhasil diperbarui.';
        } else {
            $records[] = $entry;
            $message = 'Kode klasifikasi berhasil disimpan.';
        }

        $request->session()->put(self::SESSION_KEY, array_values($records));

        return redirect()
            ->route('klasifikasi.create')
            ->with('status', $message);
    }

    /**
     * Hapus data kode klasifikasi berdasarkan indeks daftar.
     */
    public function destroy(Request $request, int $index): RedirectResponse
    {
        $records = self::resolveRecords($request);

        if (array_key_exists($index, $records)) {
            unset($records[$index]);
            $request->session()->put(self::SESSION_KEY, array_values($records));
        }

        return redirect()
            ->route('klasifikasi.create')
            ->with('status', 'Kode klasifikasi berhasil dihapus.');
    }

    /**
     * Ambil daftar kode klasifikasi dari session atau isi awal default.
     *
     * @return list<array{kode_klasifikasi: string, nama_klasifikasi: string, uraian: string}>
     */
    public static function resolveRecords(Request $request): array
    {
        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, [
                [
                    'kode_klasifikasi' => 'KU.01',
                    'nama_klasifikasi' => 'Perencanaan',
                    'uraian' => 'Dokumen perencanaan program dan kegiatan',
                ],
                [
                    'kode_klasifikasi' => 'KU.02',
                    'nama_klasifikasi' => 'Kepegawaian',
                    'uraian' => 'Dokumen administrasi dan pembinaan pegawai',
                ],
                [
                    'kode_klasifikasi' => 'KU.03',
                    'nama_klasifikasi' => 'Keuangan',
                    'uraian' => 'Dokumen anggaran dan pertanggungjawaban keuangan',
                ],
            ]);
        }

        return $request->session()->get(self::SESSION_KEY, []);
    }
}
