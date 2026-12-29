<?php

namespace Tests\Feature\Perbandingan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BandingkanUmkmTest extends TestCase
{
    use RefreshDatabase;

    public function test_investor_bisa_membandingkan_dua_umkm(): void
    {
        $kopi = $this->siapkanUmkm(['nama_usaha' => 'Kopi Senja']);
        $batik = $this->siapkanUmkm(['nama_usaha' => 'Batik Melati']);
        $this->masukInvestor($this->siapkanInvestor());
        $this->get('/investor/umkm-compare')->assertOk();

        $response = $this->post('/investor/umkm-compare', [
            'umkm_ids' => [$kopi->id_UMKM, $batik->id_UMKM],
        ]);

        $response->assertSee('Kopi Senja');
        $response->assertSee('Batik Melati');
    }

    public function test_perbandingan_gagal_kalau_hanya_memilih_satu_umkm(): void
    {
        $kopi = $this->siapkanUmkm();
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->post('/investor/umkm-compare', ['umkm_ids' => [$kopi->id_UMKM]]);

        $response->assertSessionHasErrors('umkm_ids');
    }
}
