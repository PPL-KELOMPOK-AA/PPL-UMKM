<?php

namespace Tests\Feature\Regulasi;

use App\Models\Regulasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegulasiTest extends TestCase
{
    use RefreshDatabase;

    private function siapkanRegulasi()
    {
        return Regulasi::create([
            'judul' => 'Aturan Izin Usaha',
            'jenis_regulasi' => 'Perizinan',
            'deskripsi' => 'Usaha wajib memiliki NIB',
            'tanggal_berlaku' => '2026-01-01',
        ]);
    }

    public function test_pemerintah_bisa_menambah_regulasi(): void
    {
        $this->masukPemerintah();
        $this->get('/pemerintah/regulasi/create')->assertOk();

        $response = $this->post('/pemerintah/regulasi', [
            'judul' => 'Aturan Pajak',
            'jenis_regulasi' => 'Pajak',
            'deskripsi' => 'Aturan pajak UMKM',
            'tanggal_berlaku' => '2026-01-01',
        ]);

        $response->assertRedirect('/pemerintah/regulasi');
        $this->assertDatabaseHas('regulasis', ['judul' => 'Aturan Pajak']);
    }

    public function test_regulasi_gagal_disimpan_kalau_judul_kosong(): void
    {
        $this->masukPemerintah();

        $response = $this->post('/pemerintah/regulasi', ['judul' => '']);

        $response->assertSessionHasErrors('judul');
    }

    public function test_pemerintah_bisa_melihat_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukPemerintah();

        $this->get('/pemerintah/regulasi')->assertSee('Aturan Izin Usaha');
        $this->get('/pemerintah/regulasi/' . $regulasi->id_regulasi)->assertSee('Aturan Izin Usaha');
    }

    public function test_pemerintah_bisa_mengubah_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukPemerintah();
        $this->get('/pemerintah/regulasi/' . $regulasi->id_regulasi . '/edit')->assertOk();

        $this->put('/pemerintah/regulasi/' . $regulasi->id_regulasi, [
            'judul' => 'Aturan Baru',
            'jenis_regulasi' => 'Perizinan',
            'deskripsi' => 'Usaha wajib memiliki NIB',
            'tanggal_berlaku' => '2026-01-01',
        ]);

        $this->assertDatabaseHas('regulasis', ['judul' => 'Aturan Baru']);
    }

    public function test_pemerintah_bisa_menghapus_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukPemerintah();

        $this->delete('/pemerintah/regulasi/' . $regulasi->id_regulasi);

        $this->assertDatabaseCount('regulasis', 0);
    }

    public function test_umkm_bisa_membaca_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukUmkm($this->siapkanUmkm());

        $this->get('/umkm/regulasi')->assertSee('Aturan Izin Usaha');
        $this->get('/umkm/regulasi/' . $regulasi->id_regulasi)->assertSee('Aturan Izin Usaha');
    }

    public function test_investor_bisa_membaca_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukInvestor($this->siapkanInvestor());

        $this->get('/investor/regulasi')->assertSee('Aturan Izin Usaha');
        $this->get('/investor/regulasi/' . $regulasi->id_regulasi)->assertSee('Aturan Izin Usaha');
    }

    public function test_umkm_tidak_bisa_menghapus_regulasi(): void
    {
        $regulasi = $this->siapkanRegulasi();
        $this->masukUmkm($this->siapkanUmkm());

        $this->delete('/pemerintah/regulasi/' . $regulasi->id_regulasi);

        $this->assertDatabaseCount('regulasis', 1);
    }
}
