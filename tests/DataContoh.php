<?php

namespace Tests;

use App\Models\Inovasi;
use App\Models\Investor;
use App\Models\Pemerintah;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;
use App\Models\Umkm;

trait DataContoh
{
    protected function siapkanUmkm($data = [])
    {
        $nomor = Umkm::count() + 1;

        return Umkm::create($data + [
            'username' => 'umkm' . $nomor,
            'password' => 'rahasia123',
            'nama_usaha' => 'Usaha ' . $nomor,
            'NIB' => 3000000000000 + $nomor,
            'bidang_usaha' => 'Kuliner',
            'alamat' => 'Jl. Contoh',
            'status_verifikasi' => 'Terverifikasi',
        ]);
    }

    protected function siapkanInvestor($data = [])
    {
        $nomor = Investor::count() + 1;

        return Investor::create($data + [
            'username' => 'investor' . $nomor,
            'password' => 'rahasia123',
            'nama_investor' => 'Investor ' . $nomor,
            'dana_tersedia' => 100000000,
            'jenis_investor' => 'Perusahaan',
            'status_verifikasi' => 'Terverifikasi',
        ]);
    }

    protected function siapkanPemerintah()
    {
        return Pemerintah::create([
            'username' => 'admin_dinas',
            'password' => 'rahasia123',
        ]);
    }

    protected function siapkanInovasi($umkm, $nama = 'Inovasi')
    {
        return Inovasi::create([
            'id_UMKM' => $umkm->id_UMKM,
            'nama_inovasi' => $nama,
            'kategori' => 'Kuliner',
            'deskripsi' => 'Deskripsi inovasi',
            'status' => 'Rencana',
        ]);
    }

    protected function siapkanProposal($umkm, $data = [])
    {
        return Proposal::create($data + [
            'id_UMKM' => $umkm->id_UMKM,
            'judul' => 'Proposal',
            'deskripsi_inovasi' => 'Deskripsi proposal',
            'dana_dibutuhkan' => 20000000,
            'tanggal_pengajuan' => '2026-12-01',
            'file_proposal' => 'proposals/contoh.pdf',
        ]);
    }

    protected function siapkanPenawaran($proposal, $investor, $status = 'menunggu')
    {
        return PenawaranPendanaan::create([
            'id_proposal' => $proposal->id_proposal,
            'id_investor' => $investor->id_investor,
            'jumlah_dana' => 20000000,
            'persyaratan' => 'Laporan bulanan',
            'tanggal_penawaran' => '2026-12-02',
            'status' => $status,
        ]);
    }
}
