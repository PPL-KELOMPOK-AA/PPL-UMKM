<?php

namespace Tests\Feature\Akun;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get('/login/umkm')->assertOk();
        $this->get('/login/investor')->assertOk();
        $this->get('/login/pemerintah')->assertOk();
    }

    public function test_umkm_bisa_login(): void
    {
        $umkm = $this->siapkanUmkm();

        $response = $this->post('/login/umkm', [
            'username' => $umkm->username,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/umkm/dashboard');
    }

    public function test_investor_bisa_login(): void
    {
        $investor = $this->siapkanInvestor();

        $response = $this->post('/login/investor', [
            'username' => $investor->username,
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/investor/dashboard');
    }

    public function test_pemerintah_bisa_login(): void
    {
        $this->siapkanPemerintah();

        $response = $this->post('/login/pemerintah', [
            'username' => 'admin_dinas',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('/pemerintah/dashboard');
    }

    public function test_login_gagal_kalau_password_salah(): void
    {
        $umkm = $this->siapkanUmkm();

        $response = $this->post('/login/umkm', [
            'username' => $umkm->username,
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_umkm_bisa_logout(): void
    {
        $this->masukUmkm($this->siapkanUmkm());

        $response = $this->post('/logout/umkm');

        $response->assertRedirect('/');
        $response->assertSessionMissing('auth_role');
    }

    public function test_investor_bisa_logout(): void
    {
        $this->masukInvestor($this->siapkanInvestor());

        $response = $this->post('/logout/investor');

        $response->assertRedirect('/');
        $response->assertSessionMissing('auth_role');
    }

    public function test_pemerintah_bisa_logout(): void
    {
        $this->masukPemerintah();

        $response = $this->post('/logout/pemerintah');

        $response->assertRedirect('/');
        $response->assertSessionMissing('auth_role');
    }

    public function test_dashboard_tidak_bisa_dibuka_sebelum_login(): void
    {
        $this->get('/umkm/dashboard')->assertRedirect('/');
        $this->get('/investor/dashboard')->assertRedirect('/');
    }
}
