<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArsipDetailViewTest extends TestCase
{
    public function test_arsip_aktif_page_renders_list_stats_and_detail_links(): void
    {
        $response = $this->get(route('arsip.aktif'));

        $response->assertStatus(200)
            ->assertSee('ARSIP AKTIF')
            ->assertSee('Total Arsip Aktif')
            ->assertSee('Pengembangan Sistem Informasi Kearsipan Terintegrasi')
            ->assertSee(route('arsip.show', 1))
            ->assertSee('Detail')
            ->assertSee('Pindahkan Massal')
            ->assertSee('aktifFilterBar')
            ->assertSee('Semua Tahun')
            ->assertSee('Semua Status')
            ->assertSee('Semua Keterangan')
            ->assertSee('Reset Filter')
            ->assertSee('Export')
            ->assertSee('Export Excel (.xlsx)')
            ->assertSee('Export PDF (.pdf)')
            ->assertSee('No.')
            ->assertSee('Kode Klasifikasi')
            ->assertSee('col-select')
            ->assertSee('Pindahkan Arsip')
            ->assertSee('Tujuan: Arsip Inaktif')
            ->assertSee('Catatan Lokasi Baru (opsional)')
            ->assertSee('assets/archive-lists/e80b1.svg')
            ->assertSee('assets/archive-lists/a4274.svg')
            ->assertSee('assets/archive-workflow/f7ad8.svg');

        foreach ([
            'assets/archive-lists/e80b1.svg',
            'assets/archive-lists/a4274.svg',
            'assets/archive-workflow/f7ad8.svg',
        ] as $assetPath) {
            $this->assertFileExists(public_path($assetPath));
        }
    }

    public function test_detail_arsip_page_renders_informasi_and_daftar_isi_berkas(): void
    {
        $response = $this->get(route('arsip.show', 1));

        $response->assertStatus(200)
            ->assertSee('Kembali ke Arsip Aktif')
            ->assertSee('01.01.01')
            ->assertSee('Pengembangan Sistem Informasi Kearsipan Terintegrasi')
            ->assertSee('INFORMASI ARSIP')
            ->assertSee('Keterangan Tambahan')
            ->assertSee('Tata Usaha')
            ->assertSee('10 Berkas')
            ->assertSee('Gedung A - Rak 1 - Boks 1 - Folder 01')
            ->assertSee('580 Hari')
            ->assertSee('DAFTAR ISI BERKAS')
            ->assertSee('4 Dokumen')
            ->assertSee('Surat pengantar dan lembar disposisi kegiatan')
            ->assertSee('Tambah Isi Berkas')
            ->assertSee('TAMBAH ISI BERKAS ARSIP')
            ->assertSee('Judul Isi Berkas')
            ->assertSee('Jumlah Item')
            ->assertSee('Tanggal')
            ->assertSee('assets/input-data/c720a.svg')
            ->assertSee('assets/input-data/0643c.svg');
    }

    public function test_detail_arsip_supports_adding_editing_and_deleting_isi_berkas(): void
    {
        $createResponse = $this->post(route('arsip.isi.store', 1), [
            'judul_isi_berkas' => 'Berita acara serah terima aplikasi',
            'jumlah_item' => 5,
            'tanggal' => '2025-03-05',
        ]);

        $createResponse->assertRedirect(route('arsip.show', 1))
            ->assertSessionHas('status', 'Isi berkas berhasil ditambahkan.');

        $this->get(route('arsip.show', 1))
            ->assertSee('005')
            ->assertSee('Berita acara serah terima aplikasi')
            ->assertSee('5 Dokumen');

        $updateResponse = $this->post(route('arsip.isi.store', 1), [
            'editing_index' => 4,
            'judul_isi_berkas' => 'Berita acara serah terima sistem final',
            'jumlah_item' => 6,
            'tanggal' => '2025-03-06',
        ]);

        $updateResponse->assertRedirect(route('arsip.show', 1))
            ->assertSessionHas('status', 'Isi berkas berhasil diperbarui.');

        $this->get(route('arsip.show', 1))
            ->assertSee('Berita acara serah terima sistem final')
            ->assertSee('6 Maret 2025');

        $deleteResponse = $this->delete(route('arsip.isi.destroy', [1, 4]));

        $deleteResponse->assertRedirect(route('arsip.show', 1))
            ->assertSessionHas('status', 'Isi berkas berhasil dihapus.');

        $this->get(route('arsip.show', 1))
            ->assertDontSee('Berita acara serah terima sistem final')
            ->assertSee('4 Dokumen');
    }

    public function test_arsip_aktif_supports_deleting_record(): void
    {
        $deleteResponse = $this->delete(route('arsip.destroy', 4));

        $deleteResponse->assertRedirect(route('arsip.aktif'))
            ->assertSessionHas('status', 'Data arsip berhasil dihapus.');

        $this->get(route('arsip.aktif'))
            ->assertDontSee('Penyusunan Rencana Kerja Tahunan');
    }
}
