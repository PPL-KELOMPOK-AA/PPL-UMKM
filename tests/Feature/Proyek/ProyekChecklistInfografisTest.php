<?php

namespace Tests\Feature\Proyek;

use App\Models\DetailPekerjaanProyek;
use App\Models\Inovasi;
use App\Models\Investor;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;
use App\Models\SubPekerjaanProyek;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProyekChecklistInfografisTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    private function buatUmkm(string $nama = 'Kopi Nusantara'): Umkm
    {
        $this->seq++;

        return Umkm::create([
            'username'          => 'umkm_test_' . $this->seq,
            'password'          => 'password123',
            'nama_usaha'        => $nama,
            'NIB'               => str_pad((string) (2000000000000 + $this->seq), 13, '0', STR_PAD_LEFT),
            'bidang_usaha'      => 'Kuliner & Minuman',
            'alamat'            => 'Jl. Merdeka No. 10',
            'status_verifikasi' => Umkm::STATUS_TERVERIFIKASI,
        ]);
    }

    private function buatInvestor(string $nama = 'PT Modal Bangsa'): Investor
    {
        $this->seq++;

        return Investor::create([
            'username'          => 'inv_test_' . $this->seq,
            'password'          => 'password123',
            'nama_investor'     => $nama,
            'dana_tersedia'     => 500000000,
            'jenis_investor'    => 'Perusahaan',
            'status_verifikasi' => 'Terverifikasi',
        ]);
    }

    private function buatProposal(Umkm $umkm, string $judul = 'Mesin Sangrai Otomatis'): Proposal
    {
        return Proposal::create([
            'id_UMKM'           => $umkm->id_UMKM,
            'judul'             => $judul,
            'deskripsi_inovasi' => 'Pengembangan mesin sangrai kopi hemat energi.',
            'dana_dibutuhkan'   => 25000000,
            'tanggal_pengajuan' => now()->toDateString(),
            'file_proposal'     => 'proposals/sample.pdf',
        ]);
    }

    private function sebagaiUmkm(Umkm $umkm): self
    {
        return $this->withSession([
            'auth_role'     => 'umkm',
            'auth_id'       => $umkm->id_UMKM,
            'auth_username' => $umkm->username,
        ]);
    }

    private function sebagaiPemerintah(): self
    {
        return $this->withSession([
            'auth_role'     => 'pemerintah',
            'auth_username' => 'admin_pemerintah',
        ]);
    }

    public function test_pemerintah_mendapat_403_saat_membuka_infografis_investor(): void
    {
        $this->sebagaiPemerintah()
            ->get(route('investor.infografis.index'))
            ->assertForbidden();

        $this->sebagaiPemerintah()
            ->get(route('investor.infografis.show', 1))
            ->assertForbidden();
    }

    public function test_persetujuan_pemerintah_memasukkan_identitas_proyek_ke_inovasi_saya(): void
    {
        $umkm = $this->buatUmkm();
        $investor = $this->buatInvestor();
        $proposal = $this->buatProposal($umkm, 'Mesin Sangrai IoT');

        $penawaran = PenawaranPendanaan::create([
            'id_proposal'       => $proposal->id_proposal,
            'id_investor'       => $investor->id_investor,
            'jumlah_dana'       => 25000000,
            'persyaratan'       => 'Laporan progres bulanan',
            'tanggal_penawaran' => now()->toDateString(),
            'status'            => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH,
        ]);

        // Pemerintah menyetujui kolaborasi
        $this->sebagaiPemerintah()
            ->put(route('pemerintah.kolaborasi.tinjau', $penawaran->id_penawaran), [
                'status' => PenawaranPendanaan::STATUS_DISETUJUI,
            ])
            ->assertRedirect(route('pemerintah.kolaborasi.index'));

        // Identitas proyek otomatis masuk ke tabel inovasis
        $this->assertDatabaseHas('inovasis', [
            'id_UMKM'      => $umkm->id_UMKM,
            'id_proposal'  => $proposal->id_proposal,
            'nama_inovasi' => 'Mesin Sangrai IoT',
            'kategori'     => 'Kuliner & Minuman',
            'status'       => 'Berjalan',
        ]);

        $inovasi = Inovasi::where('id_proposal', $proposal->id_proposal)->firstOrFail();

        // Tampil di halaman Inovasi Saya dan memiliki link ke Checklist Program
        $this->sebagaiUmkm($umkm)
            ->get(route('umkm.inovasi.index'))
            ->assertOk()
            ->assertSee('Mesin Sangrai IoT')
            ->assertSee(route('umkm.inovasi.checklist', $inovasi->id_inovasi), false);
    }

    public function test_proposal_disetujui_yang_sudah_ada_otomatis_tersinkron_saat_buka_inovasi_saya(): void
    {
        $umkm = $this->buatUmkm();
        $investor = $this->buatInvestor();
        $proposal = $this->buatProposal($umkm, 'Kemasan Ramah Lingkungan');

        PenawaranPendanaan::create([
            'id_proposal'       => $proposal->id_proposal,
            'id_investor'       => $investor->id_investor,
            'jumlah_dana'       => 15000000,
            'persyaratan'       => 'Bagi hasil 10%',
            'tanggal_penawaran' => now()->toDateString(),
            'status'            => PenawaranPendanaan::STATUS_DISETUJUI,
        ]);

        $this->assertDatabaseMissing('inovasis', ['id_proposal' => $proposal->id_proposal]);

        $this->sebagaiUmkm($umkm)
            ->get(route('umkm.inovasi.index'))
            ->assertOk()
            ->assertSee('Kemasan Ramah Lingkungan');

        $this->assertDatabaseHas('inovasis', [
            'id_proposal'  => $proposal->id_proposal,
            'nama_inovasi' => 'Kemasan Ramah Lingkungan',
        ]);
    }

    public function test_umkm_membuat_checklist_dan_menggenerate_infografis_proyek(): void
    {
        $umkm = $this->buatUmkm();
        $investor = $this->buatInvestor();
        $proposal = $this->buatProposal($umkm, 'Sistem Irigasi Pintar');

        PenawaranPendanaan::create([
            'id_proposal'       => $proposal->id_proposal,
            'id_investor'       => $investor->id_investor,
            'jumlah_dana'       => 25000000,
            'persyaratan'       => 'Laporan rutin',
            'tanggal_penawaran' => now()->toDateString(),
            'status'            => PenawaranPendanaan::STATUS_DISETUJUI,
        ]);

        $inovasi = Inovasi::buatDariProposalDisetujui($proposal);

        // 1. Buka halaman checklist
        $this->sebagaiUmkm($umkm)
            ->get(route('umkm.inovasi.checklist', $inovasi->id_inovasi))
            ->assertOk()
            ->assertSee('Sistem Irigasi Pintar')
            ->assertSee('Buat Program');

        // 2. Tambah pekerjaan dengan nama_pekerjaan, jumlah_pekerjaan = 2, dan 2 sub_pekerjaan
        $this->sebagaiUmkm($umkm)
            ->post(route('umkm.inovasi.checklist.pekerjaan.store', $inovasi->id_inovasi), [
                'nama_pekerjaan'   => 'Pengadaan Sensor & Pompa',
                'jumlah_pekerjaan' => 2,
                'sub_pekerjaan'    => ['Beli sensor kelembaban', 'Rakit panel kontrol'],
            ])
            ->assertRedirect(route('umkm.inovasi.checklist', $inovasi->id_inovasi));

        $pekerjaan = DetailPekerjaanProyek::where('id_proposal', $proposal->id_proposal)->firstOrFail();
        $this->assertSame('Pengadaan Sensor & Pompa', $pekerjaan->nama_pekerjaan);
        $this->assertSame(2, $pekerjaan->jumlah_pekerjaan);
        $this->assertSame('belum_dikerjakan', $pekerjaan->status);

        $subs = SubPekerjaanProyek::where('id_pekerjaan', $pekerjaan->id_pekerjaan)->get();
        $this->assertCount(2, $subs);

        // 3. Centang sub-pekerjaan pertama (AJAX JSON) -> status jadi berlangsung, progres 50%
        $res = $this->sebagaiUmkm($umkm)
            ->patchJson(route('umkm.inovasi.checklist.sub.toggle', [$inovasi->id_inovasi, $subs[0]->id_sub_pekerjaan]), [
                'is_selesai' => true,
            ]);

        $res->assertOk()
            ->assertJson([
                'ok'               => true,
                'is_selesai'       => true,
                'pekerjaan_status' => 'berlangsung',
                'ringkasan'        => [
                    'persentase'  => 50,
                    'unit_selesai' => 1,
                    'total_unit'  => 2,
                ],
            ]);

        // Infografis Proyek langsung ter-update menampilkan 50% dan detail pekerjaan
        $this->sebagaiUmkm($umkm)
            ->get(route('umkm.infografis.index'))
            ->assertOk()
            ->assertSee('Sistem Irigasi Pintar')
            ->assertSee('50%')
            ->assertSee('Pengadaan Sensor &amp; Pompa', false)
            ->assertSee('Beli sensor kelembaban')
            ->assertSee('Pekerjaan Sedang Berlangsung (1)');

        // 4. Centang sub-pekerjaan kedua -> status pekerjaan selesai, inovasi Selesai, progres 100%
        $this->sebagaiUmkm($umkm)
            ->patchJson(route('umkm.inovasi.checklist.sub.toggle', [$inovasi->id_inovasi, $subs[1]->id_sub_pekerjaan]), [
                'is_selesai' => true,
            ])
            ->assertOk()
            ->assertJson([
                'pekerjaan_status' => 'selesai',
                'inovasi_status'   => 'Selesai',
                'ringkasan'        => [
                    'persentase' => 100,
                ],
            ]);

        $this->sebagaiUmkm($umkm)
            ->get(route('umkm.infografis.index'))
            ->assertOk()
            ->assertSee('100%')
            ->assertSee('Pekerjaan Selesai (1)');
    }

    public function test_umkm_lain_tidak_dapat_mengakses_checklist_proyek_orang_lain(): void
    {
        $pemilik = $this->buatUmkm('Usaha Pemilik');
        $penyusup = $this->buatUmkm('Usaha Penyusup');
        $proposal = $this->buatProposal($pemilik, 'Proyek Rahasia');
        $inovasi = Inovasi::buatDariProposalDisetujui($proposal);

        $this->sebagaiUmkm($penyusup)
            ->get(route('umkm.inovasi.checklist', $inovasi->id_inovasi))
            ->assertRedirect(route('umkm.inovasi.index'));
    }
}
