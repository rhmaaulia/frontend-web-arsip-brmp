<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArsipInaktifViewTest extends TestCase
{
    public function test_arsip_inaktif_page_renders_table_and_detail_links(): void
    {
        $response = $this->get(route('arsip.inaktif'));

        $response->assertStatus(200)
            ->assertSee('ARSIP INAKTIF')
            ->assertSee('Daftar arsip yang sudah dipindahkan ke penyimpanan inaktif')
            ->assertSee('Total Arsip Inaktif')
            ->assertSee('Sudah Diproses Bulan Ini')
            ->assertSee('table-card-wrap')
            ->assertSee('Masa Simpan Inaktif')
            ->assertSee('Sisa Waktu')
            ->assertDontSee('Masa Simpan Aktif')
            ->assertDontSee('Sisa Aktif')
            ->assertSee('2 Tahun')
            ->assertSee('25 Hari')
            ->assertSee('180 Hari')
            ->assertSee('04.01.03')
            ->assertSee('Administrasi Pengelolaan Barang Milik Negara')
            ->assertSee('04.02.01')
            ->assertSee('Dokumen Keuangan Kegiatan Tahun 2021')
            ->assertSee('27/05/2025')
            ->assertSee('Akan Berakhir')
            ->assertSee('Berakhir')
            ->assertSee('Dinilai Kembali')
            ->assertSee('Lainnya')
            ->assertSee('Export Excel (.xlsx)')
            ->assertSee('Export PDF (.pdf)')
            ->assertSee('Pindahkan Massal')
            ->assertSee('inaktifFilterBar')
            ->assertSee('Semua Tahun')
            ->assertSee('Semua Status')
            ->assertSee('Semua Keterangan')
            ->assertSee('col-select')
            ->assertSee('Pindahkan Arsip Inaktif')
            ->assertSee('Usul Serah')
            ->assertSee('Usul Musnah')
            ->assertSee(route('arsip.inaktif.show'));
    }

    public function test_arsip_inaktif_detail_page_renders_informasi_and_daftar_isi_berkas(): void
    {
        $response = $this->get(route('arsip.inaktif.show'));

        $response->assertStatus(200)
            ->assertSee('Kembali ke Arsip Inaktif')
            ->assertSee('04.01.03')
            ->assertSee('Administrasi Pengelolaan Barang Milik Negara')
            ->assertSee('Inaktif')
            ->assertSee('INFORMASI ARSIP')
            ->assertSee('Dokumen BMN')
            ->assertSee('6 Berkas')
            ->assertSee('Gedung B - Rak 1 - Boks 2 - Folder 03')
            ->assertSee('DAFTAR ISI BERKAS')
            ->assertSee('Tambah Isi Berkas')
            ->assertSee('4 Dokumen');
    }

    public function test_expired_active_retention_input_routes_to_arsip_inaktif_with_calculated_remaining_time(): void
    {
        $expiredKurunYear = now('Asia/Jakarta')->subYears(2)->year;

        $response = $this->post(route('arsip.store'), [
            'status_simpan' => 'final',
            'unit_kerja' => 'Subbagian Umum',
            'kode_klasifikasi' => 'KU.05',
            'judul_arsip' => 'Arsip Kurun Lama Otomatis Inaktif',
            'kurun_waktu_awal' => (string) $expiredKurunYear,
            'kurun_waktu_akhir' => (string) $expiredKurunYear,
            'masa_simpan_aktif' => '1',
            'masa_simpan_inaktif' => '3',
            'keterangan_akhir' => 'Permanen',
        ]);

        $response->assertRedirect(route('arsip.create'))
            ->assertSessionHas('status', 'Masa simpan aktif telah berakhir. Data arsip otomatis dimasukkan ke Arsip Inaktif.');

        $this->get(route('arsip.inaktif'))
            ->assertStatus(200)
            ->assertSee('Arsip Kurun Lama Otomatis Inaktif')
            ->assertSee('3 Tahun')
            ->assertSee('Hari');
    }
}
