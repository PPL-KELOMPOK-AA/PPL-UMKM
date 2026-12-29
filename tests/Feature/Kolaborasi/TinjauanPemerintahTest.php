<?php

namespace Tests\Feature\Kolaborasi;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TinjauanPemerintahTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemerintah_bisa_menyetujui_kolaborasi(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $penawaran = $this->siapkanPenawaran($proposal, $this->siapkanInvestor(), 'menunggu_pemerintah');
        $this->masukPemerintah();

        $this->put('/pemerintah/kolaborasi/' . $penawaran->id_penawaran . '/tinjau', [
            'status' => 'disetujui_pemerintah',
        ]);

        $this->assertEquals('disetujui_pemerintah', $penawaran->fresh()->status);
        $this->assertDatabaseCount('kerja_sama_pendanaans', 1);
    }

    public function test_dana_investor_kembali_kalau_kolaborasi_ditolak(): void
    {
        $investor = $this->siapkanInvestor(['dana_tersedia' => 80000000]);
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $penawaran = $this->siapkanPenawaran($proposal, $investor, 'menunggu_pemerintah');
        $this->masukPemerintah();

        $this->put('/pemerintah/kolaborasi/' . $penawaran->id_penawaran . '/tinjau', [
            'status' => 'ditolak_pemerintah',
            'catatan_pemerintah' => 'Izin belum lengkap',
        ]);

        $this->assertEquals(100000000, $investor->fresh()->dana_tersedia);
    }

    public function test_penawaran_yang_belum_dipilih_umkm_tidak_bisa_ditinjau(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $penawaran = $this->siapkanPenawaran($proposal, $this->siapkanInvestor());
        $this->masukPemerintah();

        $response = $this->put('/pemerintah/kolaborasi/' . $penawaran->id_penawaran . '/tinjau', [
            'status' => 'disetujui_pemerintah',
        ]);

        $response->assertSessionHasErrors('status');
    }
}
