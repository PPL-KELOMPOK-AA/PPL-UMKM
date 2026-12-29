<?php

namespace Tests\Feature\Proyek;

use App\Models\Inovasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChecklistProyekTest extends TestCase
{
    use RefreshDatabase;

    private $umkm;
    private $inovasi;
    private $pekerjaan;
    private $sub;

    protected function setUp(): void
    {
        parent::setUp();

        $this->umkm = $this->siapkanUmkm();
        $proposal = $this->siapkanProposal($this->umkm);
        $this->inovasi = Inovasi::buatDariProposalDisetujui($proposal);

        $this->pekerjaan = $proposal->detailPekerjaan()->create([
            'nama_pekerjaan' => 'Beli mesin',
            'jumlah_pekerjaan' => 1,
            'status' => 'belum_dikerjakan',
        ]);
        $this->sub = $this->pekerjaan->subPekerjaan()->create([
            'nama_sub_pekerjaan' => 'Survei harga',
            'is_selesai' => false,
        ]);
    }

    public function test_umkm_bisa_menambah_sub_pekerjaan(): void
    {
        $this->masukUmkm($this->umkm);

        $this->post('/umkm/inovasi/' . $this->inovasi->id_inovasi . '/checklist/pekerjaan/' . $this->pekerjaan->id_pekerjaan . '/sub', [
            'nama_sub_pekerjaan' => 'Bayar mesin',
        ]);

        $this->assertDatabaseHas('sub_pekerjaan_proyek', ['nama_sub_pekerjaan' => 'Bayar mesin']);
    }

    public function test_umkm_bisa_mencentang_pekerjaan(): void
    {
        $this->masukUmkm($this->umkm);

        $this->patch('/umkm/inovasi/' . $this->inovasi->id_inovasi . '/checklist/pekerjaan/' . $this->pekerjaan->id_pekerjaan . '/toggle');

        $this->assertEquals('selesai', $this->pekerjaan->fresh()->status);
        $this->assertTrue($this->sub->fresh()->is_selesai);
    }

    public function test_umkm_bisa_menghapus_sub_pekerjaan(): void
    {
        $this->masukUmkm($this->umkm);

        $this->delete('/umkm/inovasi/' . $this->inovasi->id_inovasi . '/checklist/sub/' . $this->sub->id_sub_pekerjaan);

        $this->assertDatabaseCount('sub_pekerjaan_proyek', 0);
    }

    public function test_umkm_bisa_menghapus_pekerjaan(): void
    {
        $this->masukUmkm($this->umkm);

        $this->delete('/umkm/inovasi/' . $this->inovasi->id_inovasi . '/checklist/pekerjaan/' . $this->pekerjaan->id_pekerjaan);

        $this->assertDatabaseCount('detail_pekerjaan_proyek', 0);
    }

    public function test_umkm_lain_tidak_bisa_mencentang_pekerjaan(): void
    {
        $this->masukUmkm($this->siapkanUmkm());

        $this->patch('/umkm/inovasi/' . $this->inovasi->id_inovasi . '/checklist/pekerjaan/' . $this->pekerjaan->id_pekerjaan . '/toggle');

        $this->assertEquals('belum_dikerjakan', $this->pekerjaan->fresh()->status);
    }
}
