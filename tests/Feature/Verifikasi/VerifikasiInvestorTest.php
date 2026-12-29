<?php

namespace Tests\Feature\Verifikasi;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifikasiInvestorTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemerintah_bisa_melihat_data_investor(): void
    {
        $investor = $this->siapkanInvestor(['nama_investor' => 'Dana Maju']);
        $this->masukPemerintah();

        $this->get('/pemerintah/verifikasi/investor')->assertSee('Dana Maju');
        $this->get('/pemerintah/verifikasi/investor/' . $investor->id_investor)->assertSee('Dana Maju');
    }

    public function test_pemerintah_bisa_menyetujui_investor(): void
    {
        $investor = $this->siapkanInvestor(['status_verifikasi' => 'Menunggu Verifikasi']);
        $this->masukPemerintah();

        $this->put('/pemerintah/verifikasi/investor/' . $investor->id_investor, [
            'status_verifikasi' => 'Terverifikasi',
        ]);

        $this->assertEquals('Terverifikasi', $investor->fresh()->status_verifikasi);
    }

    public function test_pemerintah_bisa_menolak_investor_dengan_alasan(): void
    {
        $investor = $this->siapkanInvestor(['status_verifikasi' => 'Menunggu Verifikasi']);
        $this->masukPemerintah();

        $this->put('/pemerintah/verifikasi/investor/' . $investor->id_investor, [
            'status_verifikasi' => 'Ditolak',
            'catatan_verifikasi' => 'Sumber dana belum jelas',
        ]);

        $this->assertEquals('Ditolak', $investor->fresh()->status_verifikasi);
        $this->assertEquals('Sumber dana belum jelas', $investor->fresh()->catatan_verifikasi);
    }

    public function test_penolakan_gagal_kalau_alasan_kosong(): void
    {
        $investor = $this->siapkanInvestor();
        $this->masukPemerintah();

        $response = $this->put('/pemerintah/verifikasi/investor/' . $investor->id_investor, [
            'status_verifikasi' => 'Ditolak',
        ]);

        $response->assertSessionHasErrors('catatan_verifikasi');
    }

    public function test_investor_tidak_bisa_memverifikasi_dirinya_sendiri(): void
    {
        $investor = $this->siapkanInvestor(['status_verifikasi' => 'Menunggu Verifikasi']);
        $this->masukInvestor($investor);

        $this->put('/pemerintah/verifikasi/investor/' . $investor->id_investor, [
            'status_verifikasi' => 'Terverifikasi',
        ]);

        $this->assertEquals('Menunggu Verifikasi', $investor->fresh()->status_verifikasi);
    }
}
