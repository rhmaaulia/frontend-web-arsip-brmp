<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArsipController extends Controller
{
    private const SESSION_KEY = 'arsip_records';

    private const INAKTIF_SESSION_KEY = 'arsip_inaktif_records';

    /**
     * Tampilkan daftar arsip aktif.
     */
    public function indexAktif(Request $request): View
    {
        $records = self::resolveRecords($request);
        $processedCount = (int) $request->session()->get('arsip_processed_count', 0);

        return view('arsip.aktif', [
            'arsipRecords' => $records,
            'totalAktif' => count($records),
            'akanBerakhirCount' => count(array_filter($records, static fn (array $r): bool => $r['status'] === 'Akan Berakhir')),
            'telahBerakhirCount' => count(array_filter($records, static fn (array $r): bool => $r['status'] === 'Berakhir')),
            'processedCount' => $processedCount,
        ]);
    }

    /**
     * Tampilkan daftar arsip inaktif beserta perhitungan masa simpan inaktif.
     */
    public function indexInaktif(Request $request): View
    {
        $items = self::resolveInaktifRecords($request);

        return view('arsip.inaktif', [
            'inaktifItems' => $items,
            'totalInaktif' => count($items),
            'akanBerakhirCount' => count(array_filter($items, static fn (array $r): bool => $r['status'] === 'Akan Berakhir')),
            'telahBerakhirCount' => count(array_filter($items, static fn (array $r): bool => $r['status'] === 'Berakhir')),
            'processedCount' => (int) $request->session()->get('arsip_inaktif_processed_count', 0),
        ]);
    }

    /**
     * Tampilkan halaman input data arsip baru.
     */
    public function create(Request $request): View
    {
        return view('arsip.create', [
            'klasifikasiRecords' => KlasifikasiController::resolveRecords($request),
            'jraRecords' => JraController::resolveRecords($request),
        ]);
    }

    /**
     * Tangani pengiriman form input data arsip (simpan atau draft).
     */
    public function store(Request $request): RedirectResponse
    {
        $isDraft = $request->input('status_simpan') === 'draft';

        if (! $isDraft) {
            $request->validate([
                'unit_kerja' => ['required', 'string', 'max:255'],
                'kode_klasifikasi' => ['required', 'string', 'max:100'],
            ]);

            $records = self::resolveRecords($request);
            $nextId = empty($records) ? 1 : (max(array_column($records, 'id')) + 1);
            $judul = trim((string) $request->input('judul_arsip')) ?: 'Arsip Baru #'.$nextId;

            $lokasiParts = array_filter([
                $request->input('lokasi_gedung') ? 'Gedung '.$request->input('lokasi_gedung') : null,
                $request->input('lokasi_lemari') ? 'Lemari '.$request->input('lokasi_lemari') : null,
                $request->input('lokasi_rak') ? 'Rak '.$request->input('lokasi_rak') : null,
                $request->input('lokasi_baris') ? 'Baris '.$request->input('lokasi_baris') : null,
                $request->input('lokasi_boks') ? 'Boks '.$request->input('lokasi_boks') : null,
                $request->input('lokasi_folder') ? 'Folder '.$request->input('lokasi_folder') : null,
            ]);

            $isiRaw = json_decode((string) $request->input('daftar_isi_berkas', '[]'), true);
            $isiBerkas = [];

            if (is_array($isiRaw)) {
                foreach ($isiRaw as $idx => $item) {
                    $tanggalRaw = (string) ($item['tanggal'] ?? '');
                    $isiBerkas[] = [
                        'nomor_dokumen' => (string) ($item['noItem'] ?? str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)),
                        'uraian' => (string) ($item['judul'] ?? ($item['uraian'] ?? '-')),
                        'tanggal_raw' => $tanggalRaw,
                        'tanggal' => $tanggalRaw !== '' ? $this->formatIndonesianDate($tanggalRaw) : '-',
                        'jumlah_item' => max(1, (int) ($item['jumlahItem'] ?? 1)),
                        'jumlah' => (string) max(1, (int) ($item['jumlahItem'] ?? 1)),
                        'keterangan' => (string) ($request->input('tingkat_perkembangan') ?: 'Asli'),
                    ];
                }
            }

            $currentYear = now('Asia/Jakarta')->year;
            $rawKurunAkhir = trim((string) $request->input('kurun_waktu_akhir', ''));
            $rawKurunAwal = trim((string) $request->input('kurun_waktu_awal', ''));
            $parsedYear = (int) ($rawKurunAkhir !== '' ? $rawKurunAkhir : $rawKurunAwal);
            $baseYear = ($parsedYear >= 1900 && $parsedYear <= 2100) ? $parsedYear : $currentYear;

            $masaAktifYears = $request->filled('masa_simpan_aktif') ? max(0, (int) $request->input('masa_simpan_aktif')) : null;
            $masaInaktifYears = $request->filled('masa_simpan_inaktif') ? max(0, (int) $request->input('masa_simpan_inaktif')) : null;
            $schedule = $this->computeRetentionSchedule($baseYear, $masaAktifYears, $masaInaktifYears);

            $keteranganAkhir = (string) ($request->input('keterangan_akhir') ?: 'Permanen');
            $lokasiSimpan = empty($lokasiParts) ? '-' : implode(' - ', $lokasiParts);

            if ($schedule['is_active_expired']) {
                $inaktifRecords = self::resolveInaktifRecords($request);
                $inaktifRecords[] = [
                    'kode' => (string) $request->input('kode_klasifikasi'),
                    'judul' => $judul,
                    'tahun' => (string) ($rawKurunAwal !== '' ? $rawKurunAwal : $baseYear),
                    'tanggal_pindah' => now('Asia/Jakarta')->format('d/m/Y'),
                    'masa_inaktif' => $masaInaktifYears !== null ? $masaInaktifYears.' Tahun' : '-',
                    'sisa_waktu' => $schedule['sisa_inaktif'],
                    'status' => $schedule['inaktif_status'],
                    'badge' => $schedule['inaktif_badge'],
                    'keterangan_akhir' => $keteranganAkhir,
                    'lokasi' => $lokasiSimpan,
                ];
                $request->session()->put(self::INAKTIF_SESSION_KEY, array_values($inaktifRecords));

                return redirect()
                    ->route('arsip.create')
                    ->withInput()
                    ->with('status', 'Masa simpan aktif telah berakhir. Data arsip otomatis dimasukkan ke Arsip Inaktif.');
            }

            $records[] = [
                'id' => $nextId,
                'kode_klasifikasi' => (string) $request->input('kode_klasifikasi'),
                'judul' => $judul,
                'unit_kerja' => (string) $request->input('unit_kerja'),
                'item_jenis' => (string) ($request->input('jadwal_retensi_arsip') ?: '-'),
                'tahun' => (string) ($rawKurunAwal !== '' ? $rawKurunAwal : $baseYear),
                'jumlah_arsip' => trim(((string) $request->input('jumlah', '1')).' '.((string) $request->input('satuan', 'Berkas'))),
                'tingkat_perkembangan' => (string) ($request->input('tingkat_perkembangan') ?: '-'),
                'media_arsip' => (string) ($request->input('media_arsip') ?: '-'),
                'kondisi' => (string) ($request->input('kondisi') ?: '-'),
                'tanggal_pencatatan' => now('Asia/Jakarta')->format('d/m/Y'),
                'masa_simpan_aktif' => $masaAktifYears !== null ? $masaAktifYears.' Tahun' : '-',
                'masa_simpan_inaktif' => $masaInaktifYears !== null ? $masaInaktifYears.' Tahun' : '-',
                'sisa_aktif' => $schedule['sisa_aktif'],
                'status' => $schedule['aktif_status'],
                'keterangan_akhir' => $keteranganAkhir,
                'keterangan_tambahan' => $keteranganAkhir === 'Lainnya'
                    ? (string) ($request->input('keterangan_akhir_lainnya') ?: '-')
                    : '-',
                'lokasi_simpan' => $lokasiSimpan,
                'nama_berkas' => 'Berkas Utama',
                'isi_berkas' => $isiBerkas,
            ];

            $request->session()->put(self::SESSION_KEY, array_values($records));
        }

        $message = $isDraft
            ? 'Data arsip disimpan sementara sebagai draft.'
            : 'Data arsip siap disimpan ke sistem.';

        return redirect()
            ->route('arsip.create')
            ->withInput()
            ->with('status', $message);
    }

    /**
     * Tampilkan detail arsip beserta daftar isi berkas.
     */
    public function show(Request $request, int $id): View
    {
        $records = self::resolveRecords($request);
        $record = $this->findRecord($records, $id);

        if ($record === null) {
            abort(404);
        }

        return view('arsip.show', [
            'record' => $record,
        ]);
    }

    /**
     * Simpan atau perbarui item daftar isi berkas pada arsip tertentu.
     */
    public function storeIsiBerkas(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_dokumen' => ['nullable', 'string', 'max:50'],
            'tanggal' => ['nullable', 'string', 'max:50'],
            'tanggal_dokumen' => ['nullable', 'string', 'max:50'],
            'judul_isi_berkas' => ['required_without:uraian_informasi', 'nullable', 'string', 'max:1000'],
            'uraian_informasi' => ['required_without:judul_isi_berkas', 'nullable', 'string', 'max:1000'],
            'jumlah_item' => ['nullable', 'integer', 'min:1'],
            'jumlah' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:100'],
            'editing_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $records = self::resolveRecords($request);
        $recordIndex = $this->findRecordIndex($records, $id);

        if ($recordIndex === null) {
            abort(404);
        }

        $isiBerkas = $records[$recordIndex]['isi_berkas'];
        $editingIndex = $validated['editing_index'] ?? null;

        $nomorInput = trim((string) ($validated['nomor_dokumen'] ?? ''));
        if ($nomorInput === '' || strcasecmp($nomorInput, 'Otomatis') === 0) {
            $nextNumber = count($isiBerkas) + 1;
            $nomorDokumen = str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        } else {
            $nomorDokumen = $nomorInput;
        }

        $tanggalRaw = trim((string) ($validated['tanggal'] ?? ($validated['tanggal_dokumen'] ?? '')));
        $judulIsi = trim((string) ($validated['judul_isi_berkas'] ?? ($validated['uraian_informasi'] ?? '')));
        $jumlahItem = isset($validated['jumlah_item'])
            ? max(1, (int) $validated['jumlah_item'])
            : max(1, (int) preg_replace('/\D+/', '', (string) ($validated['jumlah'] ?? '1')) ?: 1);

        $entry = [
            'nomor_dokumen' => $nomorDokumen,
            'uraian' => $judulIsi,
            'tanggal_raw' => $tanggalRaw,
            'tanggal' => $tanggalRaw !== '' ? $this->formatIndonesianDate($tanggalRaw) : '-',
            'jumlah_item' => $jumlahItem,
            'jumlah' => trim((string) ($validated['jumlah'] ?? '')) ?: (string) $jumlahItem,
            'keterangan' => trim((string) ($validated['keterangan'] ?? '')) ?: 'Asli',
        ];

        if ($editingIndex !== null && array_key_exists($editingIndex, $isiBerkas)) {
            if ($nomorInput === '' || strcasecmp($nomorInput, 'Otomatis') === 0) {
                $entry['nomor_dokumen'] = $isiBerkas[$editingIndex]['nomor_dokumen'];
            }
            $isiBerkas[$editingIndex] = $entry;
            $message = 'Isi berkas berhasil diperbarui.';
        } else {
            $isiBerkas[] = $entry;
            $message = 'Isi berkas berhasil ditambahkan.';
        }

        $records[$recordIndex]['isi_berkas'] = array_values($isiBerkas);
        $request->session()->put(self::SESSION_KEY, array_values($records));

        return redirect()
            ->route('arsip.show', $id)
            ->with('status', $message);
    }

    /**
     * Hapus item dari daftar isi berkas pada arsip tertentu.
     */
    public function destroyIsiBerkas(Request $request, int $id, int $itemIndex): RedirectResponse
    {
        $records = self::resolveRecords($request);
        $recordIndex = $this->findRecordIndex($records, $id);

        if ($recordIndex === null) {
            abort(404);
        }

        $isiBerkas = $records[$recordIndex]['isi_berkas'];

        if (array_key_exists($itemIndex, $isiBerkas)) {
            unset($isiBerkas[$itemIndex]);
            $records[$recordIndex]['isi_berkas'] = array_values($isiBerkas);
            $request->session()->put(self::SESSION_KEY, array_values($records));
        }

        return redirect()
            ->route('arsip.show', $id)
            ->with('status', 'Isi berkas berhasil dihapus.');
    }

    /**
     * Hapus data arsip aktif dari daftar.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $records = self::resolveRecords($request);
        $recordIndex = $this->findRecordIndex($records, $id);

        if ($recordIndex !== null) {
            unset($records[$recordIndex]);
            $request->session()->put(self::SESSION_KEY, array_values($records));
        }

        return redirect()
            ->route('arsip.aktif')
            ->with('status', 'Data arsip berhasil dihapus.');
    }

    /**
     * Ambil daftar arsip dari session atau data bawaan awal.
     *
     * @return list<array<string, mixed>>
     */
    public static function resolveRecords(Request $request): array
    {
        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, [
                [
                    'id' => 1,
                    'kode_klasifikasi' => '01.01.01',
                    'judul' => 'Pengembangan Sistem Informasi Kearsipan Terintegrasi',
                    'unit_kerja' => 'Tata Usaha',
                    'item_jenis' => 'Proposal',
                    'tahun' => '2025',
                    'jumlah_arsip' => '10 Berkas',
                    'tingkat_perkembangan' => '-',
                    'media_arsip' => '-',
                    'kondisi' => '-',
                    'tanggal_pencatatan' => '10/01/2025',
                    'masa_simpan_aktif' => '2 Tahun',
                    'masa_simpan_inaktif' => '-',
                    'sisa_aktif' => '580 Hari',
                    'status' => 'Aktif',
                    'keterangan_akhir' => 'Permanen',
                    'keterangan_tambahan' => '-',
                    'lokasi_simpan' => 'Gedung A - Rak 1 - Boks 1 - Folder 01',
                    'nama_berkas' => 'Berkas Utama',
                    'isi_berkas' => [
                        [
                            'nomor_dokumen' => '001',
                            'uraian' => 'Surat pengantar dan lembar disposisi kegiatan',
                            'tanggal_raw' => '2025-01-10',
                            'tanggal' => '10 Januari 2025',
                            'jumlah' => '2 Lembar',
                            'keterangan' => 'Asli',
                        ],
                        [
                            'nomor_dokumen' => '002',
                            'uraian' => 'Kerangka acuan kerja pelaksanaan kegiatan',
                            'tanggal_raw' => '2025-01-14',
                            'tanggal' => '14 Januari 2025',
                            'jumlah' => '12 Lembar',
                            'keterangan' => 'Asli',
                        ],
                        [
                            'nomor_dokumen' => '003',
                            'uraian' => 'Notulen rapat koordinasi dan daftar hadir',
                            'tanggal_raw' => '2025-01-21',
                            'tanggal' => '21 Januari 2025',
                            'jumlah' => '8 Lembar',
                            'keterangan' => 'Salinan',
                        ],
                        [
                            'nomor_dokumen' => '004',
                            'uraian' => 'Laporan hasil pelaksanaan kegiatan',
                            'tanggal_raw' => '2025-02-28',
                            'tanggal' => '28 Februari 2025',
                            'jumlah' => '24 Lembar',
                            'keterangan' => 'Asli',
                        ],
                    ],
                ],
                [
                    'id' => 2,
                    'kode_klasifikasi' => '01.02.03',
                    'judul' => 'Digitalisasi Arsip dan Penyusunan Database Arsip',
                    'unit_kerja' => 'Tata Usaha',
                    'item_jenis' => 'Dokumen Teknis',
                    'tahun' => '2025',
                    'jumlah_arsip' => '6 Berkas',
                    'tingkat_perkembangan' => 'Asli',
                    'media_arsip' => 'Elektronik / Digital',
                    'kondisi' => 'Baik',
                    'tanggal_pencatatan' => '15/01/2025',
                    'masa_simpan_aktif' => '2 Tahun',
                    'masa_simpan_inaktif' => '3 Tahun',
                    'sisa_aktif' => '25 Hari',
                    'status' => 'Akan Berakhir',
                    'keterangan_akhir' => 'Musnah',
                    'keterangan_tambahan' => '-',
                    'lokasi_simpan' => 'Gedung A - Rak 1 - Boks 1 - Folder 02',
                    'nama_berkas' => 'Berkas Digitalisasi',
                    'isi_berkas' => [
                        [
                            'nomor_dokumen' => '001',
                            'uraian' => 'Daftar inventarisasi berkas siap alih media',
                            'tanggal_raw' => '2025-01-15',
                            'tanggal' => '15 Januari 2025',
                            'jumlah' => '10 Lembar',
                            'keterangan' => 'Asli',
                        ],
                    ],
                ],
                [
                    'id' => 3,
                    'kode_klasifikasi' => '02.01.01',
                    'judul' => 'Laporan Monitoring dan Evaluasi',
                    'unit_kerja' => 'Evaluasi',
                    'item_jenis' => 'Laporan',
                    'tahun' => '2024',
                    'jumlah_arsip' => '4 Berkas',
                    'tingkat_perkembangan' => 'Asli',
                    'media_arsip' => 'Kertas',
                    'kondisi' => 'Baik',
                    'tanggal_pencatatan' => '18/07/2024',
                    'masa_simpan_aktif' => '1 Tahun',
                    'masa_simpan_inaktif' => '2 Tahun',
                    'sisa_aktif' => '-',
                    'status' => 'Berakhir',
                    'keterangan_akhir' => 'Permanen',
                    'keterangan_tambahan' => '-',
                    'lokasi_simpan' => 'Gedung A - Rak 2 - Boks 2 - Folder 01',
                    'nama_berkas' => 'Berkas Monev 2024',
                    'isi_berkas' => [
                        [
                            'nomor_dokumen' => '001',
                            'uraian' => 'Rekapitulasi capaian kinerja semester II 2024',
                            'tanggal_raw' => '2024-07-18',
                            'tanggal' => '18 Juli 2024',
                            'jumlah' => '18 Lembar',
                            'keterangan' => 'Asli',
                        ],
                    ],
                ],
                [
                    'id' => 4,
                    'kode_klasifikasi' => '03.01.02',
                    'judul' => 'Penyusunan Rencana Kerja Tahunan',
                    'unit_kerja' => 'Perencanaan',
                    'item_jenis' => 'Dokumen Perencanaan',
                    'tahun' => '2025',
                    'jumlah_arsip' => '8 Berkas',
                    'tingkat_perkembangan' => 'Asli',
                    'media_arsip' => 'Kertas',
                    'kondisi' => 'Baik',
                    'tanggal_pencatatan' => '08/02/2025',
                    'masa_simpan_aktif' => '3 Tahun',
                    'masa_simpan_inaktif' => '2 Tahun',
                    'sisa_aktif' => '890 Hari',
                    'status' => 'Aktif',
                    'keterangan_akhir' => 'Musnah',
                    'keterangan_tambahan' => '-',
                    'lokasi_simpan' => 'Gedung A - Rak 2 - Boks 2 - Folder 04',
                    'nama_berkas' => 'Berkas RKT 2025',
                    'isi_berkas' => [
                        [
                            'nomor_dokumen' => '001',
                            'uraian' => 'Matriks rencana kerja dan anggaran tahunan',
                            'tanggal_raw' => '2025-02-08',
                            'tanggal' => '08 Februari 2025',
                            'jumlah' => '15 Lembar',
                            'keterangan' => 'Asli',
                        ],
                    ],
                ],
            ]);
        }

        return $request->session()->get(self::SESSION_KEY, []);
    }

    /**
     * Ambil daftar arsip inaktif dari session atau data bawaan awal.
     *
     * @return list<array<string, string>>
     */
    public static function resolveInaktifRecords(Request $request): array
    {
        if (! $request->session()->has(self::INAKTIF_SESSION_KEY)) {
            $request->session()->put(self::INAKTIF_SESSION_KEY, [
                [
                    'kode' => '04.01.03',
                    'judul' => 'Administrasi Pengelolaan Barang Milik Negara',
                    'tahun' => '2023',
                    'tanggal_pindah' => '27/05/2025',
                    'masa_inaktif' => '2 Tahun',
                    'sisa_waktu' => '25 Hari',
                    'status' => 'Akan Berakhir',
                    'badge' => 'badge--warning',
                    'keterangan_akhir' => 'Permanen',
                    'lokasi' => 'Gedung B - Rak 1 - Boks 2 - Folder 03',
                ],
                [
                    'kode' => '04.02.01',
                    'judul' => 'Dokumen Keuangan Kegiatan Tahun 2021',
                    'tahun' => '2021',
                    'tanggal_pindah' => '27/05/2025',
                    'masa_inaktif' => '3 Tahun',
                    'sisa_waktu' => '-',
                    'status' => 'Berakhir',
                    'badge' => 'badge--danger',
                    'keterangan_akhir' => 'Musnah',
                    'lokasi' => '-',
                ],
                [
                    'kode' => '04.03.02',
                    'judul' => 'Evaluasi Tata Kelola Kearsipan Tahun 2022',
                    'tahun' => '2022',
                    'tanggal_pindah' => '27/05/2025',
                    'masa_inaktif' => '2 Tahun',
                    'sisa_waktu' => '-',
                    'status' => 'Berakhir',
                    'badge' => 'badge--danger',
                    'keterangan_akhir' => 'Dinilai Kembali',
                    'lokasi' => 'Gedung B - Rak 2 - Boks 1 - Folder 02',
                ],
                [
                    'kode' => '04.04.01',
                    'judul' => 'Laporan Kegiatan Penelitian Lapangan',
                    'tahun' => '2022',
                    'tanggal_pindah' => '27/05/2025',
                    'masa_inaktif' => '3 Tahun',
                    'sisa_waktu' => '180 Hari',
                    'status' => 'Inaktif',
                    'badge' => 'badge--success',
                    'keterangan_akhir' => 'Lainnya',
                    'lokasi' => 'Gedung B - Rak 2 - Boks 3 - Folder 05',
                ],
            ]);
        }

        return $request->session()->get(self::INAKTIF_SESSION_KEY, []);
    }

    /**
     * Hitung sisa masa simpan aktif dan inaktif berdasarkan kurun waktu terhadap hari ini.
     *
     * @return array{is_active_expired: bool, sisa_aktif: string, aktif_status: string, sisa_inaktif: string, inaktif_status: string, inaktif_badge: string}
     */
    private function computeRetentionSchedule(int $baseYear, ?int $masaAktifYears, ?int $masaInaktifYears): array
    {
        $today = now('Asia/Jakarta')->startOfDay();
        $anchorDate = $today->copy()->setYear($baseYear);

        $isActiveExpired = false;
        $sisaAktif = '-';
        $aktifStatus = 'Aktif';
        $activeEnd = $anchorDate->copy();

        if ($masaAktifYears !== null) {
            $activeEnd = $anchorDate->copy()->addYears($masaAktifYears);
            $activeDaysLeft = (int) $today->diffInDays($activeEnd, false);

            if ($activeDaysLeft <= 0) {
                $isActiveExpired = true;
                $aktifStatus = 'Berakhir';
            } elseif ($activeDaysLeft <= 30) {
                $sisaAktif = $activeDaysLeft.' Hari';
                $aktifStatus = 'Akan Berakhir';
            } else {
                $sisaAktif = $activeDaysLeft.' Hari';
            }
        }

        $sisaInaktif = '-';
        $inaktifStatus = $isActiveExpired ? 'Inaktif' : 'Aktif';
        $inaktifBadge = 'badge--success';

        if ($masaInaktifYears !== null) {
            $inactiveEnd = $activeEnd->copy()->addYears($masaInaktifYears);
            $inaktifDaysLeft = (int) $today->diffInDays($inactiveEnd, false);

            if ($inaktifDaysLeft <= 0) {
                $inaktifStatus = 'Berakhir';
                $inaktifBadge = 'badge--danger';
            } elseif ($inaktifDaysLeft <= 30) {
                $sisaInaktif = $inaktifDaysLeft.' Hari';
                $inaktifStatus = 'Akan Berakhir';
                $inaktifBadge = 'badge--warning';
            } else {
                $sisaInaktif = $inaktifDaysLeft.' Hari';
                $inaktifStatus = 'Inaktif';
                $inaktifBadge = 'badge--success';
            }
        }

        return [
            'is_active_expired' => $isActiveExpired,
            'sisa_aktif' => $sisaAktif,
            'aktif_status' => $aktifStatus,
            'sisa_inaktif' => $sisaInaktif,
            'inaktif_status' => $inaktifStatus,
            'inaktif_badge' => $inaktifBadge,
        ];
    }

    /**
     * Cari arsip berdasarkan ID.
     *
     * @param  list<array<string, mixed>>  $records
     * @return array<string, mixed>|null
     */
    private function findRecord(array $records, int $id): ?array
    {
        $index = $this->findRecordIndex($records, $id);

        return $index !== null ? $records[$index] : null;
    }

    /**
     * Cari indeks array arsip berdasarkan ID.
     *
     * @param  list<array<string, mixed>>  $records
     */
    private function findRecordIndex(array $records, int $id): ?int
    {
        foreach ($records as $index => $record) {
            if ((int) ($record['id'] ?? 0) === $id) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Format tanggal ke format Indonesia (contoh: 10 Januari 2025).
     */
    private function formatIndonesianDate(string $dateString): string
    {
        try {
            return Carbon::parse($dateString)->locale('id')->translatedFormat('d F Y');
        } catch (\Throwable) {
            return $dateString;
        }
    }
}
