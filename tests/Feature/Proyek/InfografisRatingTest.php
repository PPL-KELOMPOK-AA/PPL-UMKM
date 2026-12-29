<?php

namespace Tests\Feature\Proyek;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InfografisRatingTest extends TestCase
{
    use RefreshDatabase;

    private $investor;
    private $proposal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->investor = $this->siapkanInvestor();
        $this->proposal = $this->siapkanProposal($this->siapkanUmkm(), ['judul' => 'Mesin Kopi']);
        $this->siapkanPenawaran($this->proposal, $this->investor, 'disetujui_pemerintah');
    }

    private function siapkanPekerjaan($status)
    {
        $this->proposal->detailPekerjaan()->create([
            'nama_pekerjaan' => 'Beli mesin',
            'jumlah_pekerjaan' => 1,
            'status' => $status,
        ]);
    }

    public function test_investor_bisa_melihat_infografis_proyeknya(): void
    {
        $this->masukInvestor($this->investor);

        $this->get('/investor/infografis')->assertSee('Mesin Kopi');
        $this->get('/investor/infografis/' . $this->proposal->id_proposal)->assertSee('Mesin Kopi');
    }

    public function test_investor_bisa_memberi_rating_setelah_proyek_selesai(): void
    {
        $this->siapkanPekerjaan('selesai');
        $this->masukInvestor($this->investor);

        $this->post('/investor/infografis/' . $this->proposal->id_proposal . '/rating', [
            'rating' => 4,
            'ulasan' => 'Laporannya rapi',
        ]);

        $this->assertDatabaseHas('rating_umkms', ['rating' => 4, 'ulasan' => 'Laporannya rapi']);
    }

    public function test_investor_tidak_bisa_memberi_rating_sebelum_proyek_selesai(): void
    {
        $this->siapkanPekerjaan('belum_dikerjakan');
        $this->masukInvestor($this->investor);

        $this->post('/investor/infografis/' . $this->proposal->id_proposal . '/rating', ['rating' => 4]);

        $this->assertDatabaseCount('rating_umkms', 0);
    }

    public function test_rating_gagal_kalau_lebih_dari_lima(): void
    {
        $this->siapkanPekerjaan('selesai');
        $this->masukInvestor($this->investor);

        $response = $this->post('/investor/infografis/' . $this->proposal->id_proposal . '/rating', ['rating' => 6]);

        $response->assertSessionHasErrors('rating');
    }
}
