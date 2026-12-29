<?php

namespace Tests\Feature\Pendanaan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProposalTest extends TestCase
{
    use RefreshDatabase;

    public function test_proposal_gagal_diajukan_kalau_dokumen_bukan_pdf_atau_word(): void
    {
        $this->masukUmkm($this->siapkanUmkm());

        $response = $this->post('/umkm/proposal/ajukan', [
            'judul' => 'Mesin Kopi',
            'deskripsi_inovasi' => 'Beli mesin kopi',
            'dana_dibutuhkan' => 5000000,
            'file_proposal' => UploadedFile::fake()->create('foto.png', 10, 'image/png'),
        ]);

        $response->assertSessionHasErrors('file_proposal');
        $this->assertDatabaseCount('proposals', 0);
    }

    public function test_investor_bisa_melihat_daftar_proposal(): void
    {
        $this->siapkanProposal($this->siapkanUmkm(), ['judul' => 'Mesin Kopi']);
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->get('/investor/proposal');

        $response->assertOk();
        $response->assertSee('Mesin Kopi');
    }

    public function test_investor_bisa_mencari_proposal(): void
    {
        $umkm = $this->siapkanUmkm();
        $this->siapkanProposal($umkm, ['judul' => 'Mesin Kopi']);
        $this->siapkanProposal($umkm, ['judul' => 'Mesin Jahit']);
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->get('/investor/proposal?q=Kopi');

        $response->assertSee('Mesin Kopi');
        $response->assertDontSee('Mesin Jahit');
    }

    public function test_investor_bisa_melihat_detail_proposal(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm(), ['judul' => 'Mesin Kopi']);
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->get('/investor/proposal/' . $proposal->id_proposal);

        $response->assertOk();
        $response->assertSee('Mesin Kopi');
    }

    public function test_dashboard_investor_menampilkan_jumlah_proposal(): void
    {
        $this->siapkanProposal($this->siapkanUmkm());
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->get('/investor/dashboard');

        $response->assertViewHas('totalInovasi', 1);
    }

    public function test_umkm_bisa_melihat_riwayat_proposal(): void
    {
        $umkm = $this->siapkanUmkm();
        $proposal = $this->siapkanProposal($umkm, ['judul' => 'Mesin Kopi']);
        $this->siapkanPenawaran($proposal, $this->siapkanInvestor(), 'disetujui_pemerintah');
        $this->masukUmkm($umkm);

        $this->get('/umkm/riwayat')->assertSee('Mesin Kopi');
        $this->get('/umkm/riwayat/' . $proposal->id_proposal)->assertSee('Mesin Kopi');
    }

    public function test_proposal_tidak_bisa_dibuka_sebelum_login(): void
    {
        $proposal = $this->siapkanProposal($this->siapkanUmkm());

        $this->get('/investor/proposal')->assertRedirect('/');
        $this->get('/investor/proposal/' . $proposal->id_proposal)->assertRedirect('/');
    }
}
