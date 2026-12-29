<?php

namespace Tests\Feature\Pendanaan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenawaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_investor_bisa_mengajukan_penawaran(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm(), ['judul' => 'Mesin Kopi']);
        $this->masukInvestor($this->siapkanInvestor());
        $this->get('/investor/proposal/' . $proposal->id_proposal . '/penawaran')->assertOk();

        $response = $this->post('/investor/proposal/' . $proposal->id_proposal . '/penawaran', [
            'jumlah_dana' => 20000000,
            'persyaratan' => 'Bagi hasil 10%',
        ]);

        $response->assertRedirect('/investor/penawaran');
        $this->assertDatabaseCount('penawaran_pendanaans', 1);
        $this->get('/investor/penawaran')->assertSee('Mesin Kopi');
    }

    public function test_investor_tidak_bisa_menawar_proposal_yang_sama_dua_kali(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $investor = $this->siapkanInvestor();
        $this->siapkanPenawaran($proposal, $investor);
        $this->masukInvestor($investor);

        $response = $this->post('/investor/proposal/' . $proposal->id_proposal . '/penawaran', [
            'jumlah_dana' => 20000000,
            'persyaratan' => 'Bagi hasil 10%',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('penawaran_pendanaans', 1);
    }

    public function test_penawaran_gagal_kalau_melebihi_dana_investor(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $this->masukInvestor($this->siapkanInvestor(['dana_tersedia' => 5000000]));

        $response = $this->post('/investor/proposal/' . $proposal->id_proposal . '/penawaran', [
            'jumlah_dana' => 6000000,
            'persyaratan' => 'Bagi hasil 10%',
        ]);

        $response->assertSessionHasErrors('jumlah_dana');
    }

    public function test_dana_investor_berkurang_setelah_penawarannya_dipilih(): void
    {
        $umkm = $this->siapkanUmkm();
        $investor = $this->siapkanInvestor(['dana_tersedia' => 100000000]);
        $proposal = $this->siapkanProposal($umkm);
        $penawaran = $this->siapkanPenawaran($proposal, $investor);
        $this->masukUmkm($umkm);
        $this->get('/umkm/penawaran/' . $proposal->id_proposal . '/pilih')->assertOk();

        $this->post('/umkm/penawaran/' . $proposal->id_proposal . '/pilih', [
            'id_penawaran' => $penawaran->id_penawaran,
        ]);

        $this->assertEquals('menunggu_pemerintah', $penawaran->fresh()->status);
        $this->assertEquals(80000000, $investor->fresh()->dana_tersedia);
    }

    public function test_umkm_tidak_bisa_memilih_penawaran_kalau_dana_investor_kurang(): void
    {
        $umkm = $this->siapkanUmkm();
        $investor = $this->siapkanInvestor(['dana_tersedia' => 1000000]);
        $proposal = $this->siapkanProposal($umkm);
        $penawaran = $this->siapkanPenawaran($proposal, $investor);
        $this->masukUmkm($umkm);

        $this->post('/umkm/penawaran/' . $proposal->id_proposal . '/pilih', [
            'id_penawaran' => $penawaran->id_penawaran,
        ]);

        $this->assertEquals('menunggu', $penawaran->fresh()->status);
    }

    public function test_investor_belum_terverifikasi_tidak_bisa_menawar(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());
        $this->masukInvestor($this->siapkanInvestor(['status_verifikasi' => 'Menunggu Verifikasi']));
        $this->get('/investor/proposal/' . $proposal->id_proposal . '/penawaran')->assertRedirect('/investor/proposal');

        $response = $this->post('/investor/proposal/' . $proposal->id_proposal . '/penawaran', [
            'jumlah_dana' => 20000000,
            'persyaratan' => 'Bagi hasil 10%',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('penawaran_pendanaans', 0);
    }
}
