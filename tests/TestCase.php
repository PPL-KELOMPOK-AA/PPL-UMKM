<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use DataContoh;

    protected function masukUmkm($umkm)
    {
        $this->withSession(['auth_role' => 'umkm', 'auth_id' => $umkm->id_UMKM]);
    }

    protected function masukInvestor($investor)
    {
        $this->withSession(['auth_role' => 'investor', 'auth_id' => $investor->id_investor]);
    }

    protected function masukPemerintah()
    {
        $this->withSession(['auth_role' => 'pemerintah', 'auth_username' => 'admin_dinas']);
    }
}
