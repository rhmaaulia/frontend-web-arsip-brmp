<?php

namespace Tests\Feature;

use Tests\TestCase;

class JraInputViewTest extends TestCase
{
    public function test_input_data_jra_page_renders_form_and_default_list(): void
    {
        $response = $this->get(route('jra.create'));

        $response->assertStatus(200)
            ->assertSee('INPUT DATA JRA')
            ->assertSee('TAMBAH JADWAL RETENSI ARSIP')
            ->assertSee('DAFTAR JADWAL RETENSI ARSIP')
            ->assertSee('JRA-001')
            ->assertSee('Proposal Kegiatan')
            ->assertSee('JRA-002')
            ->assertSee('Laporan Tengah Tahun')
            ->assertSee('JRA-003')
            ->assertSee('Laporan Akhir Tahun')
            ->assertSee('Musnah')
            ->assertSee('Permanen');
    }

    public function test_input_data_jra_supports_create_update_and_delete(): void
    {
        $createResponse = $this->post(route('jra.store'), [
            'kode_jra' => 'JRA-004',
            'jenis_arsip' => 'Surat Keputusan',
            'masa_aktif' => 3,
            'masa_inaktif' => 7,
            'keterangan_akhir' => 'Permanen',
        ]);

        $createResponse->assertRedirect(route('jra.create'))
            ->assertSessionHas('status', 'Data JRA berhasil disimpan.');

        $this->get(route('jra.create'))
            ->assertSee('JRA-004')
            ->assertSee('Surat Keputusan')
            ->assertSee('4 data tersimpan');

        $updateResponse = $this->post(route('jra.store'), [
            'editing_index' => 3,
            'kode_jra' => 'JRA-004',
            'jenis_arsip' => 'Surat Keputusan Direksi',
            'masa_aktif' => 4,
            'masa_inaktif' => 6,
            'keterangan_akhir' => 'Musnah',
        ]);

        $updateResponse->assertRedirect(route('jra.create'))
            ->assertSessionHas('status', 'Data JRA berhasil diperbarui.');

        $this->get(route('jra.create'))
            ->assertSee('Surat Keputusan Direksi');

        $deleteResponse = $this->delete(route('jra.destroy', 3));

        $deleteResponse->assertRedirect(route('jra.create'))
            ->assertSessionHas('status', 'Data JRA berhasil dihapus.');

        $this->get(route('jra.create'))
            ->assertDontSee('JRA-004')
            ->assertSee('3 data tersimpan');
    }
}
