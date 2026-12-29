<?php

namespace Tests\Feature\Akun;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengaturanAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_umkm_bisa_melihat_profilnya(): void
    {
        $this->masukUmkm($this->siapkanUmkm(['nama_usaha' => 'Batik Melati']));

        $response = $this->get('/umkm/profil');

        $response->assertOk();
        $response->assertSee('Batik Melati');
    }

    public function test_umkm_bisa_ganti_username_dan_password(): void
    {
        $umkm = $this->siapkanUmkm();
        $this->masukUmkm($umkm);

        $this->post('/umkm/akun', [
            'username' => 'nama_baru',
            'password_lama' => 'rahasia123',
            'password_baru' => 'sandibaru1',
            'password_baru_confirmation' => 'sandibaru1',
        ]);

        $umkm->refresh();
        $this->assertEquals('nama_baru', $umkm->username);
        $this->assertTrue(Hash::check('sandibaru1', $umkm->password));
    }

    public function test_umkm_gagal_ganti_akun_kalau_password_lama_salah(): void
    {
        $this->masukUmkm($this->siapkanUmkm());

        $response = $this->post('/umkm/akun', [
            'username' => 'nama_baru',
            'password_lama' => 'salah',
        ]);

        $response->assertSessionHasErrors('password_lama');
    }

    public function test_investor_bisa_ganti_username_dan_password(): void
    {
        $investor = $this->siapkanInvestor();
        $this->masukInvestor($investor);

        $this->post('/investor/akun', [
            'username' => 'nama_baru',
            'password_lama' => 'rahasia123',
            'password_baru' => 'sandibaru1',
            'password_baru_confirmation' => 'sandibaru1',
        ]);

        $investor->refresh();
        $this->assertEquals('nama_baru', $investor->username);
        $this->assertTrue(Hash::check('sandibaru1', $investor->password));
    }

    public function test_investor_gagal_ganti_akun_kalau_password_lama_salah(): void
    {
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->post('/investor/akun', [
            'username' => 'nama_baru',
            'password_lama' => 'salah',
        ]);

        $response->assertSessionHasErrors('password_lama');
    }
}
