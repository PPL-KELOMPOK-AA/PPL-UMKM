<?php

namespace Tests\Feature\Inovasi;

use App\Models\Inovasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KatalogInovasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_umkm_bisa_melihat_inovasinya(): void
    {
        $umkm = $this->siapkanUmkm();
        $this->siapkanInovasi($umkm, 'Oven Hemat Gas');
        $this->masukUmkm($umkm);

        $response = $this->get('/umkm/inovasi');

        $response->assertOk();
        $response->assertSee('Oven Hemat Gas');
    }

    public function test_umkm_bisa_menambah_inovasi(): void
    {
        $this->masukUmkm($this->siapkanUmkm());
        $this->get('/umkm/inovasi/create')->assertOk();

        $response = $this->post('/umkm/inovasi', [
            'nama_inovasi' => 'Oven Hemat Gas',
            'kategori' => 'Kuliner',
            'deskripsi' => 'Oven untuk roti rumahan',
            'status' => 'Rencana',
        ]);

        $response->assertRedirect('/umkm/inovasi');
        $this->assertDatabaseHas('inovasis', ['nama_inovasi' => 'Oven Hemat Gas']);
    }

    public function test_umkm_bisa_mengunggah_gambar_inovasi(): void
    {
        Storage::fake('public');
        $this->masukUmkm($this->siapkanUmkm());

        $this->post('/umkm/inovasi', [
            'nama_inovasi' => 'Oven Hemat Gas',
            'kategori' => 'Kuliner',
            'deskripsi' => 'Oven untuk roti rumahan',
            'status' => 'Rencana',
            'gambar' => UploadedFile::fake()->create('oven.jpg', 100, 'image/jpeg'),
        ]);

        $inovasi = Inovasi::first();
        Storage::disk('public')->assertExists($inovasi->gambar);
        $this->get('/storage/' . $inovasi->gambar)->assertOk();
    }

    public function test_inovasi_gagal_disimpan_kalau_nama_kosong(): void
    {
        $this->masukUmkm($this->siapkanUmkm());

        $response = $this->post('/umkm/inovasi', ['nama_inovasi' => '']);

        $response->assertSessionHasErrors('nama_inovasi');
        $this->assertDatabaseCount('inovasis', 0);
    }

    public function test_umkm_bisa_mengubah_inovasi(): void
    {
        $umkm = $this->siapkanUmkm();
        $inovasi = $this->siapkanInovasi($umkm);
        $this->masukUmkm($umkm);
        $this->get('/umkm/inovasi/' . $inovasi->id_inovasi . '/edit')->assertOk();

        $this->put('/umkm/inovasi/' . $inovasi->id_inovasi, [
            'nama_inovasi' => 'Oven Listrik',
            'kategori' => 'Kuliner',
            'deskripsi' => 'Oven listrik',
            'status' => 'Berjalan',
        ]);

        $this->assertDatabaseHas('inovasis', ['nama_inovasi' => 'Oven Listrik']);
    }

    public function test_umkm_bisa_menghapus_inovasi(): void
    {
        $umkm = $this->siapkanUmkm();
        $inovasi = $this->siapkanInovasi($umkm);
        $this->masukUmkm($umkm);

        $this->delete('/umkm/inovasi/' . $inovasi->id_inovasi);

        $this->assertDatabaseCount('inovasis', 0);
    }

    public function test_umkm_tidak_bisa_menghapus_inovasi_umkm_lain(): void
    {
        $inovasi = $this->siapkanInovasi($this->siapkanUmkm());
        $this->masukUmkm($this->siapkanUmkm());

        $this->delete('/umkm/inovasi/' . $inovasi->id_inovasi);

        $this->assertDatabaseCount('inovasis', 1);
    }

    public function test_dashboard_umkm_menampilkan_jumlah_inovasi(): void
    {
        $umkm = $this->siapkanUmkm();
        $this->siapkanInovasi($umkm);
        $this->siapkanInovasi($umkm);
        $this->masukUmkm($umkm);

        $response = $this->get('/umkm/dashboard');

        $response->assertViewHas('totalInovasi', 2);
    }
}
