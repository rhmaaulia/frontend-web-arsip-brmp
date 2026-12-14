<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JraController extends Controller
{
    private const SESSION_KEY = 'jra_records';

    /**
     * Tampilkan halaman input dan daftar Jadwal Retensi Arsip (JRA).
     */
    public function create(Request $request): View
    {
        $jraRecords = self::resolveRecords($request);

        return view('jra.create', [
            'jraRecords' => $jraRecords,
        ]);
    }

    /**
     * Simpan data JRA baru atau perbarui data yang sedang diedit.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_jra' => ['required', 'string', 'max:50'],
            'jenis_arsip' => ['required', 'string', 'max:255'],
            'masa_aktif' => ['nullable', 'integer', 'min:0'],
            'masa_inaktif' => ['nullable', 'integer', 'min:0'],
            'keterangan_akhir' => ['required', 'in:Musnah,Permanen'],
            'editing_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $records = self::resolveRecords($request);
        $entry = [
            'kode_jra' => $validated['kode_jra'],
            'jenis_arsip' => $validated['jenis_arsip'],
            'masa_aktif' => (int) ($validated['masa_aktif'] ?? 0),
            'masa_inaktif' => (int) ($validated['masa_inaktif'] ?? 0),
            'keterangan_akhir' => $validated['keterangan_akhir'],
        ];

        $editingIndex = $validated['editing_index'] ?? null;

        if ($editingIndex !== null && array_key_exists($editingIndex, $records)) {
            $records[$editingIndex] = $entry;
            $message = 'Data JRA berhasil diperbarui.';
        } else {
            $records[] = $entry;
            $message = 'Data JRA berhasil disimpan.';
        }

        $request->session()->put(self::SESSION_KEY, array_values($records));

        return redirect()
            ->route('jra.create')
            ->with('status', $message);
    }

    /**
     * Hapus data JRA berdasarkan indeks daftar.
     */
    public function destroy(Request $request, int $index): RedirectResponse
    {
        $records = self::resolveRecords($request);

        if (array_key_exists($index, $records)) {
            unset($records[$index]);
            $request->session()->put(self::SESSION_KEY, array_values($records));
        }

        return redirect()
            ->route('jra.create')
            ->with('status', 'Data JRA berhasil dihapus.');
    }

    /**
     * Ambil daftar JRA dari session atau isi awal default.
     *
     * @return list<array{kode_jra: string, jenis_arsip: string, masa_aktif: int, masa_inaktif: int, keterangan_akhir: string}>
     */
    public static function resolveRecords(Request $request): array
    {
        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, [
                [
                    'kode_jra' => 'JRA-001',
                    'jenis_arsip' => 'Proposal Kegiatan',
                    'masa_aktif' => 2,
                    'masa_inaktif' => 3,
                    'keterangan_akhir' => 'Musnah',
                ],
                [
                    'kode_jra' => 'JRA-002',
                    'jenis_arsip' => 'Laporan Tengah Tahun',
                    'masa_aktif' => 2,
                    'masa_inaktif' => 3,
                    'keterangan_akhir' => 'Permanen',
                ],
                [
                    'kode_jra' => 'JRA-003',
                    'jenis_arsip' => 'Laporan Akhir Tahun',
                    'masa_aktif' => 2,
                    'masa_inaktif' => 3,
                    'keterangan_akhir' => 'Permanen',
                ],
            ]);
        }

        return $request->session()->get(self::SESSION_KEY, []);
    }
}
