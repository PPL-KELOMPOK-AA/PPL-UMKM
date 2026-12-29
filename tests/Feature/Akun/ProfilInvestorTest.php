<?php

namespace Tests\Feature\Akun;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfilInvestorTest extends TestCase
{
    use RefreshDatabase;

    public function test_investor_bisa_melihat_profilnya(): void
    {
        $this->masukInvestor($this->siapkanInvestor(['nama_investor' => 'Dana Maju']));

        $response = $this->get('/investor/profil');

        $response->assertOk();
        $response->assertSee('Dana Maju');
    }

    public function test_investor_harus_diverifikasi_ulang_setelah_mengubah_profil(): void
    {
        $investor = $this->siapkanInvestor();
        $this->masukInvestor($investor);

        $this->post('/investor/profil', [
            'nama_investor' => 'Nama Baru',
            'jenis_investor' => 'Perusahaan',
            'dana_tersedia' => 250000000,
        ]);

        $investor->refresh();
        $this->assertEquals('Nama Baru', $investor->nama_investor);
        $this->assertEquals('Menunggu Verifikasi', $investor->status_verifikasi);
    }

    public function test_profil_investor_gagal_disimpan_kalau_dana_minus(): void
    {
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->post('/investor/profil', [
            'nama_investor' => 'Nama Baru',
            'jenis_investor' => 'Perusahaan',
            'dana_tersedia' => -1,
        ]);

        $response->assertSessionHasErrors('dana_tersedia');
    }
}
