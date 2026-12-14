<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArsipInputViewTest extends TestCase
{
    public function test_input_data_arsip_page_renders_all_sections(): void
    {
        $response = $this->get(route('arsip.create'));

        $response->assertStatus(200)
            ->assertSee('INPUT DATA ARSIP')
            ->assertSee('DATA IDENTITAS ARSIP')
            ->assertSee('DAFTAR BERKAS')
            ->assertSee('DAFTAR ISI BERKAS')
            ->assertSee('DATA LAINNYA')
            ->assertSee('JUMLAH ARSIP')
            ->assertSee('LOKASI SIMPAN')
            ->assertSee('MASA SIMPAN ARSIP')
            ->assertSee('Dinilai Kembali')
            ->assertSee('Lainnya')
            ->assertSee('keterangan_akhir_lainnya')
            ->assertSee('klasifikasiSuggestions')
            ->assertSee('jraSuggestions')
            ->assertDontSee('formValidationAlert')
            ->assertSee('2. Unit Kerja<span class="form-required">*</span>', false)
            ->assertSee('3. Kode Klasifikasi<span class="form-required">*</span>', false)
            ->assertSee('4. Judul Arsip<span class="form-required">*</span>', false)
            ->assertSee('Nama Berkas<span class="form-required">*</span>', false)
            ->assertSee('Judul Isi Berkas<span class="form-required">*</span>', false)
            ->assertDontSee('<datalist', false)
            ->assertSee('data-keterangan="Musnah"', false)
            ->assertSee('TAMBAH BERKAS')
            ->assertSee('TAMBAH ISI BERKAS ARSIP')
            ->assertSee('Masukkan informasi sederhana tanpa mengunggah file asli.')
            ->assertSee('Judul Isi Berkas')
            ->assertSee('Belum menampilkan data')
            ->assertSee('Notifikasi')
            ->assertSee('Belum ada notifikasi')
            ->assertDontSee('modalGlobalSearch')
            ->assertDontSee('PENCARIAN CEPAT')
            ->assertSee('DAFTAR KODE KLASIFIKASI ARSIP')
            ->assertSee('DAFTAR JADWAL RETENSI ARSIP')
            ->assertSee('KU.01')
            ->assertSee('Perencanaan')
            ->assertSee('JRA-001')
            ->assertSee('Proposal Kegiatan')
            ->assertSee('PILIH')
            ->assertSee('CARI')
            ->assertSee('SIMPAN')
            ->assertSee('DRAFT')
            ->assertSee('RESET')
            ->assertDontSee('berkasSummary')
            ->assertSee('isiBerkasSummary')
            ->assertSee('isiBerkasPagination')
            ->assertSee('ISI_PAGE_SIZE = 5')
            ->assertDontSee('sidebar__brand-mark')
            ->assertSee('assets/input-data/9d000.svg')
            ->assertSee('assets/input-data/51198.svg')
            ->assertSee('assets/input-data/c720a.svg')
            ->assertSee('assets/input-data/0643c.svg');
    }

    public function test_input_data_arsip_modals_reflect_created_klasifikasi_and_jra(): void
    {
        $this->post(route('klasifikasi.store'), [
            'kode_klasifikasi' => 'OT.09',
            'nama_klasifikasi' => 'Tata Naskah Dinas',
            'uraian' => 'Pedoman persuratan',
        ]);

        $this->post(route('jra.store'), [
            'kode_jra' => 'JRA-099',
            'jenis_arsip' => 'Nota Dinas Khusus',
            'masa_aktif' => 3,
            'masa_inaktif' => 4,
            'keterangan_akhir' => 'Musnah',
        ]);

        $this->get(route('arsip.create'))
            ->assertStatus(200)
            ->assertSee('OT.09')
            ->assertSee('Tata Naskah Dinas')
            ->assertSee('JRA-099')
            ->assertSee('Nota Dinas Khusus');
    }

    public function test_dashboard_renders_exported_icon_and_emblem_assets(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertSee('btnToggleSidebar')
            ->assertSee('INPUT DATA ARSIP')
            ->assertSee('INPUT DATA JRA')
            ->assertSee('INPUT KODE KLASIFIKASI')
            ->assertSee('liveClock')
            ->assertSee('assets/input-data/bb315.svg')
            ->assertSee('assets/input-data/a5cee.svg')
            ->assertSee('assets/page1/bf2eb.svg')
            ->assertSee('assets/page1/166ce.svg')
            ->assertSee('assets/page1/45b9d.svg')
            ->assertSee('assets/page1/b9e00.svg')
            ->assertSee('assets/page1/b9dbc.svg')
            ->assertSee('assets/page1/e1319.svg')
            ->assertSee('assets/page1/8edcf.svg')
            ->assertSee('assets/page1/ab212.svg');

        $referencedAssets = [
            'assets/page1/469c3.svg',
            'assets/page1/bf2eb.svg',
            'assets/page1/9c954.png',
            'assets/page1/785c7.svg',
            'assets/page1/e4bf4.svg',
            'assets/page1/e850c.svg',
            'assets/page1/0d623.svg',
            'assets/page1/18344.svg',
            'assets/page1/a0715.svg',
            'assets/page1/37d7c.svg',
            'assets/page1/7da0f.svg',
            'assets/page1/166ce.svg',
            'assets/page1/45b9d.svg',
            'assets/page1/b9e00.svg',
            'assets/page1/b9dbc.svg',
            'assets/page1/e1319.svg',
            'assets/page1/8edcf.svg',
            'assets/page1/ab212.svg',
            'assets/input-data/2bb52.svg',
            'assets/input-data/bb315.svg',
            'assets/input-data/a5cee.svg',
            'assets/input-data/9d000.svg',
            'assets/input-data/51198.svg',
            'assets/input-data/0643c.svg',
        ];

        foreach ($referencedAssets as $relativePath) {
            $this->assertFileExists(public_path($relativePath));
        }
    }

    public function test_input_data_arsip_accepts_draft_and_final_submissions(): void
    {
        $draftResponse = $this->post(route('arsip.store'), [
            'status_simpan' => 'draft',
            'unit_kerja' => 'Subbagian Tata Usaha',
        ]);

        $draftResponse->assertRedirect(route('arsip.create'))
            ->assertSessionHas('status', 'Data arsip disimpan sementara sebagai draft.');

        $finalResponse = $this->post(route('arsip.store'), [
            'status_simpan' => 'final',
            'unit_kerja' => 'Kelompok Substansi Agroklimat',
            'kode_klasifikasi' => 'PL.03.04',
        ]);

        $finalResponse->assertRedirect(route('arsip.create'))
            ->assertSessionHas('status', 'Data arsip siap disimpan ke sistem.');
    }

    public function test_input_data_arsip_button_order_dialog_and_single_empty_row(): void
    {
        $response = $this->withSession([
            'klasifikasi_records' => [],
            'jra_records' => [],
        ])->get(route('arsip.create'));

        $response->assertStatus(200)
            ->assertSeeInOrder(['RESET', 'DRAFT', 'SIMPAN'])
            ->assertSee('appDialogBackdrop')
            ->assertSee('data-lookup-empty="1"', false);

        $html = $response->getContent();
        $this->assertSame(2, substr_count($html, 'data-lookup-empty="1"'));

        $this->get(route('jra.create'))
            ->assertStatus(200)
            ->assertSee('data-confirm-delete', false)
            ->assertSee('data-confirm-edit-input', false);

        $this->get(route('klasifikasi.create'))
            ->assertStatus(200)
            ->assertSee('data-confirm-delete', false)
            ->assertSee('data-confirm-edit-input', false);
    }
}
