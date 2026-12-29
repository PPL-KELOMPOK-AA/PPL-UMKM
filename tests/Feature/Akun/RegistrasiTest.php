<?php

namespace Tests\Feature\Akun;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_daftar_bisa_dibuka(): void
    {
        $this->get('/register/umkm')->assertOk();
        $this->get('/register/investor')->assertOk();
    }

    public function test_umkm_bisa_daftar(): void
    {
        $response = $this->post('/register/umkm', [
            'username' => 'kopi_baru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'nama_usaha' => 'Kopi Baru',
            'NIB' => '1234567890123',
            'bidang_usaha' => 'Kuliner',
            'alamat' => 'Jl. Mawar 1',
        ]);

        $response->assertRedirect('/login/umkm');
        $this->assertDatabaseHas('umkms', [
            'username' => 'kopi_baru',
            'status_verifikasi' => 'Menunggu Verifikasi',
        ]);
    }

    public function test_umkm_gagal_daftar_kalau_nib_bukan_13_digit(): void
    {
        $response = $this->post('/register/umkm', ['NIB' => '12345']);

        $response->assertSessionHasErrors('NIB');
        $this->assertDatabaseCount('umkms', 0);
    }

    public function test_investor_bisa_daftar(): void
    {
        $response = $this->post('/register/investor', [
            'username' => 'modal_baru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'nama_investor' => 'Modal Baru',
            'jenis_investor' => 'Individu',
        ]);

        $response->assertRedirect('/login/investor');
        $this->assertDatabaseHas('investors', [
            'username' => 'modal_baru',
            'status_verifikasi' => 'Menunggu Verifikasi',
        ]);
    }

    public function test_investor_gagal_daftar_kalau_username_sudah_dipakai(): void
    {
        $investor = $this->siapkanInvestor();

        $response = $this->post('/register/investor', ['username' => $investor->username]);

        $response->assertSessionHasErrors('username');
        $this->assertDatabaseCount('investors', 1);
    }
}
