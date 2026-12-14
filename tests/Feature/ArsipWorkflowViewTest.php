<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArsipWorkflowViewTest extends TestCase
{
    public function test_usul_serah_page_renders_correctly(): void
    {
        $this->get(route('arsip.usul-serah'))
            ->assertStatus(200)
            ->assertSee('USUL SERAH')
            ->assertSee('Pindahkan Massal')
            ->assertSee('workflowFilterBar')
            ->assertSee('Semua Tahun')
            ->assertSee('Semua Keterangan')
            ->assertSee('Tanggal Usul Serah')
            ->assertSee('05.01.02')
            ->assertSee('Laporan Program Strategis Tahun 2020')
            ->assertSee('Tujuan: Arsip Serah')
            ->assertSee('Keterangan (opsional)')
            ->assertDontSee('Masa Simpan Aktif')
            ->assertDontSee('Sisa Aktif')
            ->assertDontSee('>Status<', false)
            ->assertSee('Export Excel (.xlsx)')
            ->assertSee('Export PDF (.pdf)')
            ->assertSee('10 / halaman');
    }

    public function test_usul_musnah_page_renders_correctly(): void
    {
        $this->get(route('arsip.usul-musnah'))
            ->assertStatus(200)
            ->assertSee('USUL MUSNAH')
            ->assertSee('Pindahkan Massal')
            ->assertSee('Tanggal Usul Musnah')
            ->assertSee('05.02.03')
            ->assertSee('Kliping Berita Kegiatan Tahun 2019')
            ->assertSee('Tujuan: Arsip Musnah')
            ->assertSee('Keterangan (opsional)')
            ->assertDontSee('Masa Simpan Aktif')
            ->assertDontSee('Sisa Aktif')
            ->assertDontSee('>Status<', false)
            ->assertSee('10 / halaman');
    }

    public function test_arsip_serah_page_renders_correctly(): void
    {
        $this->get(route('arsip.serah'))
            ->assertStatus(200)
            ->assertSee('ARSIP SERAH')
            ->assertSee('Daftar arsip yang telah selesai diproses')
            ->assertSee('Tanggal Serah')
            ->assertSee('>Keterangan<', false)
            ->assertDontSee('Keterangan Akhir')
            ->assertSee('08.01.01')
            ->assertSee('Laporan kegiatan 2020')
            ->assertSee('Arsip telah diserahkan untuk penyimpanan permanen.')
            ->assertSee(route('arsip.detail', [
                'from' => 'arsip-serah',
                'kode' => '08.01.01',
                'judul' => 'Laporan kegiatan 2020',
                'tahun' => '2020',
                'tanggal' => '10/05/2024',
                'keterangan' => 'Permanen',
                'keterangan_tambahan' => 'Arsip telah diserahkan untuk penyimpanan permanen.',
                'lokasi' => 'Gedung B - Rak 1 - Boks 3 - Folder 01',
            ]))
            ->assertDontSee('Pindahkan Massal')
            ->assertDontSee('Masa Simpan Aktif')
            ->assertDontSee('Sisa Aktif')
            ->assertDontSee('>Status<', false);
    }

    public function test_arsip_musnah_page_renders_correctly(): void
    {
        $this->get(route('arsip.musnah'))
            ->assertStatus(200)
            ->assertSee('ARSIP MUSNAH')
            ->assertSee('Daftar arsip yang telah selesai diproses')
            ->assertSee('Tanggal Musnah')
            ->assertSee('>Keterangan<', false)
            ->assertDontSee('Keterangan Akhir')
            ->assertSee('06.02.01')
            ->assertSee('Surat Undangan Rapat')
            ->assertSee('Arsip telah selesai diproses untuk dimusnahkan.')
            ->assertDontSee('Pindahkan Massal')
            ->assertDontSee('Masa Simpan Aktif')
            ->assertDontSee('Sisa Aktif')
            ->assertDontSee('>Status<', false);
    }

    public function test_workflow_detail_page_renders_item_details_and_back_link(): void
    {
        $this->get(route('arsip.detail', [
            'from' => 'usul-serah',
            'kode' => '05.01.02',
            'judul' => 'Laporan Program Strategis Tahun 2020',
            'tahun' => '2020',
            'tanggal' => '10/05/2025',
            'keterangan' => 'Permanen',
            'lokasi' => 'Gedung B - Rak 1 - Boks 2 - Folder 01',
        ]))
            ->assertStatus(200)
            ->assertSee('Kembali ke Usul Serah')
            ->assertSee('05.01.02')
            ->assertSee('Laporan Program Strategis Tahun 2020')
            ->assertSee('Tanggal Usul Serah')
            ->assertSee('Usul Serah')
            ->assertSee('Permanen');
    }
}
