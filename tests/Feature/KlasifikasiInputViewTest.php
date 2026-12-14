<?php

namespace Tests\Feature;

use Tests\TestCase;

class KlasifikasiInputViewTest extends TestCase
{
    public function test_input_kode_klasifikasi_page_renders_form_and_default_list(): void
    {
        $response = $this->get(route('klasifikasi.create'));

        $response->assertStatus(200)
            ->assertSee('INPUT KODE KLASIFIKASI')
            ->assertSee('TAMBAH KODE KLASIFIKASI')
            ->assertSee('DAFTAR KODE KLASIFIKASI')
            ->assertSee('KU.01')
            ->assertSee('Perencanaan')
            ->assertSee('KU.02')
            ->assertSee('Kepegawaian')
            ->assertSee('KU.03')
            ->assertSee('Keuangan');
    }

    public function test_input_kode_klasifikasi_supports_create_update_and_delete(): void
    {
        $createResponse = $this->post(route('klasifikasi.store'), [
            'kode_klasifikasi' => 'PL.01',
            'nama_klasifikasi' => 'Penelitian',
            'uraian' => 'Dokumen hasil penelitian agroklimat',
        ]);

        $createResponse->assertRedirect(route('klasifikasi.create'))
            ->assertSessionHas('status', 'Kode klasifikasi berhasil disimpan.');

        $this->get(route('klasifikasi.create'))
            ->assertSee('PL.01')
            ->assertSee('Penelitian')
            ->assertSee('4 data tersimpan');

        $updateResponse = $this->post(route('klasifikasi.store'), [
            'editing_index' => 3,
            'kode_klasifikasi' => 'PL.01',
            'nama_klasifikasi' => 'Penelitian & Pengkajian',
            'uraian' => 'Dokumen riset agroklimat dan hidrologi',
        ]);

        $updateResponse->assertRedirect(route('klasifikasi.create'))
            ->assertSessionHas('status', 'Kode klasifikasi berhasil diperbarui.');

        $this->get(route('klasifikasi.create'))
            ->assertSee('Penelitian &amp; Pengkajian', false);

        $deleteResponse = $this->delete(route('klasifikasi.destroy', 3));

        $deleteResponse->assertRedirect(route('klasifikasi.create'))
            ->assertSessionHas('status', 'Kode klasifikasi berhasil dihapus.');

        $this->get(route('klasifikasi.create'))
            ->assertDontSee('PL.01')
            ->assertSee('3 data tersimpan');
    }
}
