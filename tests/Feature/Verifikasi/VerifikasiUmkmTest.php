<?php

namespace Tests\Feature\Verifikasi;

use App\Models\Investor;
use App\Models\Proposal;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * PKS-18 — Memverifikasi profil dan legalitas UMKM (Pemerintah).
 */
class VerifikasiUmkmTest extends TestCase
{
    use RefreshDatabase;

    private function buatUmkm(array $override = []): Umkm
    {
        static $n = 0;
        $n++;

        return Umkm::create(array_merge([
            'username' => 'umkm' . $n,
            'password' => 'password123',
            'nama_usaha' => 'Usaha ' . $n,
            'NIB' => str_pad((string) (1000000000000 + $n), 13, '0', STR_PAD_LEFT),
            'bidang_usaha' => 'Kuliner',
            'alamat' => 'Jl. Contoh No. ' . $n,
            'status_verifikasi' => Umkm::STATUS_MENUNGGU,
        ], $override));
    }

    private function buatProposal(Umkm $umkm, string $judul = 'Proposal'): Proposal
    {
        return Proposal::create([
            'id_UMKM' => $umkm->id_UMKM,
            'judul' => $judul,
            'deskripsi_inovasi' => 'Deskripsi',
            'dana_dibutuhkan' => 5000000,
            'tanggal_pengajuan' => now()->toDateString(),
            'file_proposal' => 'dummy.pdf',
        ]);
    }

    private function sebagaiPemerintah()
    {
        return $this->withSession(['auth_role' => 'pemerintah', 'auth_username' => 'admin_pemerintah']);
    }

    private function sebagaiUmkm(Umkm $umkm)
    {
        return $this->withSession([
            'auth_role' => 'umkm',
            'auth_id' => $umkm->id_UMKM,
            'auth_username' => $umkm->username,
        ]);
    }

    private function sebagaiInvestor(): self
    {
        $inv = Investor::create([
            'username' => 'inv1', 'password' => 'password123', 'nama_investor' => 'Investor Satu',
            'dana_tersedia' => 100000000, 'jenis_investor' => 'Individu', 'status_verifikasi' => 'Terverifikasi',
        ]);

        return $this->withSession(['auth_role' => 'investor', 'auth_id' => $inv->id_investor, 'auth_username' => 'inv1']);
    }

    // ------------------------------------------------------------------ Pemerintah

    public function test_halaman_verifikasi_umkm_hanya_untuk_pemerintah(): void
    {
        $umkm = $this->buatUmkm();

        $this->get(route('pemerintah.umkm.index'))->assertRedirect(route('pemerintah.login'));
        $this->get(route('pemerintah.umkm.show', $umkm->id_UMKM))->assertRedirect(route('pemerintah.login'));
        $this->put(route('pemerintah.umkm.update', $umkm->id_UMKM), ['status_verifikasi' => 'Terverifikasi'])
            ->assertRedirect(route('pemerintah.login'));

        $this->assertSame(Umkm::STATUS_MENUNGGU, $umkm->fresh()->status_verifikasi);
    }

    public function test_daftar_menampilkan_ringkasan_dan_filter_status(): void
    {
        $this->buatUmkm(['nama_usaha' => 'Warung Menunggu']);
        $this->buatUmkm(['nama_usaha' => 'Toko Sah', 'status_verifikasi' => Umkm::STATUS_TERVERIFIKASI]);
        $this->buatUmkm(['nama_usaha' => 'Kedai Tolak', 'status_verifikasi' => Umkm::STATUS_DITOLAK]);

        $this->sebagaiPemerintah()->get(route('pemerintah.umkm.index'))
            ->assertOk()
            ->assertViewHas('totalUmkm', 3)
            ->assertViewHas('menungguCount', 1)
            ->assertViewHas('terverifikasiCount', 1)
            ->assertViewHas('ditolakCount', 1)
            ->assertSee('Warung Menunggu')->assertSee('Toko Sah')->assertSee('Kedai Tolak');

        $this->sebagaiPemerintah()->get(route('pemerintah.umkm.index', ['status' => 'ditolak']))
            ->assertOk()
            ->assertSee('Kedai Tolak')->assertDontSee('Toko Sah')->assertDontSee('Warung Menunggu');

        $this->sebagaiPemerintah()->get(route('pemerintah.umkm.index', ['status' => 'menunggu']))
            ->assertSee('Warung Menunggu')->assertDontSee('Kedai Tolak');
    }

    public function test_detail_menampilkan_pemeriksaan_nib(): void
    {
        $a = $this->buatUmkm(['NIB' => '1234567890123']);
        $this->buatUmkm(['NIB' => '1234567890123']);           // NIB kembar
        $buruk = $this->buatUmkm(['NIB' => '12345']);          // format salah

        $this->sebagaiPemerintah()->get(route('pemerintah.umkm.show', $a->id_UMKM))
            ->assertOk()
            ->assertSee('Format NIB valid')
            ->assertSee('NIB yang sama dipakai 1 UMKM lain');

        $this->sebagaiPemerintah()->get(route('pemerintah.umkm.show', $buruk->id_UMKM))
            ->assertSee('Format NIB tidak valid');
    }

    public function test_pemerintah_dapat_menyetujui_dan_tercatat_jejak_audit(): void
    {
        $umkm = $this->buatUmkm();

        $this->sebagaiPemerintah()
            ->put(route('pemerintah.umkm.update', $umkm->id_UMKM), ['status_verifikasi' => Umkm::STATUS_TERVERIFIKASI])
            ->assertRedirect(route('pemerintah.umkm.index'))
            ->assertSessionHas('success');

        $umkm->refresh();
        $this->assertTrue($umkm->isTerverifikasi());
        $this->assertSame('admin_pemerintah', $umkm->diverifikasi_oleh);
        $this->assertNotNull($umkm->tanggal_verifikasi);
        $this->assertNull($umkm->catatan_verifikasi);
    }

    public function test_penolakan_wajib_disertai_alasan(): void
    {
        $umkm = $this->buatUmkm();

        $this->sebagaiPemerintah()
            ->put(route('pemerintah.umkm.update', $umkm->id_UMKM), ['status_verifikasi' => Umkm::STATUS_DITOLAK])
            ->assertSessionHasErrors('catatan_verifikasi');
        $this->assertSame(Umkm::STATUS_MENUNGGU, $umkm->fresh()->status_verifikasi);

        $this->sebagaiPemerintah()
            ->put(route('pemerintah.umkm.update', $umkm->id_UMKM), [
                'status_verifikasi' => Umkm::STATUS_DITOLAK,
                'catatan_verifikasi' => 'NIB tidak ditemukan di OSS.',
            ])->assertSessionHasNoErrors();

        $umkm->refresh();
        $this->assertSame(Umkm::STATUS_DITOLAK, $umkm->status_verifikasi);
        $this->assertSame('NIB tidak ditemukan di OSS.', $umkm->catatan_verifikasi);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $umkm = $this->buatUmkm();
        $this->sebagaiPemerintah()
            ->put(route('pemerintah.umkm.update', $umkm->id_UMKM), ['status_verifikasi' => 'Sakti'])
            ->assertSessionHasErrors('status_verifikasi');
    }

    // ------------------------------------------------------------------ UMKM

    public function test_umkm_belum_terverifikasi_tidak_bisa_mengajukan_proposal(): void
    {
        Storage::fake('public');
        $umkm = $this->buatUmkm();

        $this->sebagaiUmkm($umkm)->get(route('umkm.proposal.create'))
            ->assertRedirect(route('umkm.dashboard'))->assertSessionHas('error');

        $this->sebagaiUmkm($umkm)->post(route('umkm.proposal.ajukan'), [
            'judul' => 'X', 'deskripsi_inovasi' => 'Y', 'dana_dibutuhkan' => 5000000,
            'file_proposal' => UploadedFile::fake()->create('p.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('umkm.dashboard'));

        $this->assertDatabaseCount('proposals', 0);
    }

    public function test_umkm_ditolak_juga_diblokir_dengan_pesan_khusus(): void
    {
        $umkm = $this->buatUmkm(['status_verifikasi' => Umkm::STATUS_DITOLAK]);

        $res = $this->sebagaiUmkm($umkm)->get(route('umkm.proposal.create'));
        $res->assertRedirect(route('umkm.dashboard'));
        $this->assertStringContainsString('ditolak', session('error'));
    }

    public function test_umkm_terverifikasi_bisa_mengajukan_proposal(): void
    {
        Storage::fake('public');
        $umkm = $this->buatUmkm(['status_verifikasi' => Umkm::STATUS_TERVERIFIKASI]);

        $this->sebagaiUmkm($umkm)->get(route('umkm.proposal.create'))->assertOk();

        $this->sebagaiUmkm($umkm)->post(route('umkm.proposal.ajukan'), [
            'judul' => 'Mesin Baru', 'deskripsi_inovasi' => 'Beli mesin', 'dana_dibutuhkan' => 5000000,
            'file_proposal' => UploadedFile::fake()->create('p.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('proposals', ['id_UMKM' => $umkm->id_UMKM, 'judul' => 'Mesin Baru']);
    }

    public function test_tamu_tidak_bisa_mengakses_pengajuan_proposal(): void
    {
        $this->get(route('umkm.proposal.create'))->assertRedirect(route('login.pilih'));
    }

    public function test_dashboard_umkm_menampilkan_alasan_penolakan(): void
    {
        $umkm = $this->buatUmkm([
            'status_verifikasi' => Umkm::STATUS_DITOLAK,
            'catatan_verifikasi' => 'Alamat tidak sesuai NIB.',
        ]);

        $this->sebagaiUmkm($umkm)->get(route('umkm.dashboard'))
            ->assertOk()->assertSee('Alamat tidak sesuai NIB.')->assertSee('Perbaiki Profil');
    }

    public function test_umkm_ditolak_memperbaiki_profil_maka_diajukan_ulang(): void
    {
        $umkm = $this->buatUmkm([
            'status_verifikasi' => Umkm::STATUS_DITOLAK,
            'catatan_verifikasi' => 'NIB salah',
            'diverifikasi_oleh' => 'admin_pemerintah',
            'tanggal_verifikasi' => now(),
        ]);

        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), [
            'username' => $umkm->username, 'nama_usaha' => $umkm->nama_usaha, 'NIB' => '9999999999999',
            'bidang_usaha' => $umkm->bidang_usaha, 'alamat' => $umkm->alamat,
        ])->assertRedirect(route('umkm.profil'));

        $umkm->refresh();
        $this->assertSame(Umkm::STATUS_MENUNGGU, $umkm->status_verifikasi);
        $this->assertNull($umkm->catatan_verifikasi);
        $this->assertNull($umkm->diverifikasi_oleh);
        $this->assertSame('9999999999999', $umkm->NIB);
    }

    public function test_umkm_terverifikasi_ubah_data_legalitas_kembali_menunggu_tapi_ubah_username_tidak(): void
    {
        $umkm = $this->buatUmkm(['status_verifikasi' => Umkm::STATUS_TERVERIFIKASI]);
        $data = [
            'username' => $umkm->username, 'nama_usaha' => $umkm->nama_usaha, 'NIB' => $umkm->NIB,
            'bidang_usaha' => $umkm->bidang_usaha, 'alamat' => $umkm->alamat,
        ];

        // hanya username berubah -> tetap terverifikasi
        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), array_merge($data, ['username' => 'baru_user']));
        $this->assertSame(Umkm::STATUS_TERVERIFIKASI, $umkm->fresh()->status_verifikasi);

        // alamat berubah -> verifikasi ulang
        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), array_merge($data, ['username' => 'baru_user', 'alamat' => 'Jl. Pindah']));
        $this->assertSame(Umkm::STATUS_MENUNGGU, $umkm->fresh()->status_verifikasi);
    }

    public function test_nib_lama_bukan_13_digit_tetap_bisa_disimpan_selama_tidak_diubah(): void
    {
        // Data asli: ada UMKM terverifikasi dengan NIB lama 9 digit
        $umkm = $this->buatUmkm(['NIB' => '123456777', 'status_verifikasi' => Umkm::STATUS_TERVERIFIKASI]);
        $data = [
            'username' => $umkm->username, 'nama_usaha' => $umkm->nama_usaha, 'NIB' => '123456777',
            'bidang_usaha' => $umkm->bidang_usaha, 'alamat' => $umkm->alamat,
        ];

        // NIB tidak disentuh -> boleh simpan, status tidak berubah
        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), array_merge($data, ['username' => 'ganti_user']))
            ->assertSessionHasNoErrors();
        $this->assertSame(Umkm::STATUS_TERVERIFIKASI, $umkm->fresh()->status_verifikasi);

        // NIB diubah ke format salah -> ditolak; ke 13 digit -> diterima & verifikasi ulang
        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), array_merge($data, ['username' => 'ganti_user', 'NIB' => '12345']))
            ->assertSessionHasErrors('NIB');
        $this->sebagaiUmkm($umkm)->put(route('umkm.profil.update'), array_merge($data, ['username' => 'ganti_user', 'NIB' => '1234567890123']))
            ->assertSessionHasNoErrors();
        $this->assertSame(Umkm::STATUS_MENUNGGU, $umkm->fresh()->status_verifikasi);
    }

    public function test_nib_harus_13_digit_dan_unik(): void
    {
        $ada = $this->buatUmkm(['NIB' => '1111111111111']);

        $base = [
            'username' => 'baru', 'password' => 'password123', 'password_confirmation' => 'password123',
            'nama_usaha' => 'Baru', 'bidang_usaha' => 'Jasa', 'alamat' => 'Jl. A',
        ];

        $this->post(route('umkm.register.process'), $base + ['NIB' => '123'])->assertSessionHasErrors('NIB');
        $this->post(route('umkm.register.process'), $base + ['NIB' => 'abcdefghijklm'])->assertSessionHasErrors('NIB');
        $this->post(route('umkm.register.process'), $base + ['NIB' => '1111111111111'])->assertSessionHasErrors('NIB');

        $this->post(route('umkm.register.process'), $base + ['NIB' => '2222222222222'])
            ->assertSessionHasNoErrors()->assertRedirect(route('umkm.login'));
        $this->assertDatabaseHas('umkms', ['username' => 'baru', 'status_verifikasi' => 'Menunggu Verifikasi']);
    }

    // ------------------------------------------------------------------ Investor

    public function test_investor_hanya_melihat_proposal_umkm_terverifikasi(): void
    {
        $sah = $this->buatUmkm(['status_verifikasi' => Umkm::STATUS_TERVERIFIKASI]);
        $menunggu = $this->buatUmkm();
        $ditolak = $this->buatUmkm(['status_verifikasi' => Umkm::STATUS_DITOLAK]);

        $pSah = $this->buatProposal($sah, 'Proposal Sah');
        $pMenunggu = $this->buatProposal($menunggu, 'Proposal Menunggu');
        $this->buatProposal($ditolak, 'Proposal Ditolak');

        $inv = $this->sebagaiInvestor();

        $inv->get(route('investor.proposal'))
            ->assertOk()->assertSee('Proposal Sah')
            ->assertDontSee('Proposal Menunggu')->assertDontSee('Proposal Ditolak');

        $inv->get(route('investor.proposal.show', $pSah->id_proposal))->assertOk();
        $inv->get(route('investor.proposal.show', $pMenunggu->id_proposal))->assertNotFound();
        $inv->get(route('investor.penawaran.create', $pMenunggu->id_proposal))->assertNotFound();
        $inv->post(route('investor.penawaran.store', $pMenunggu->id_proposal), [
            'jumlah_dana' => 5000000, 'persyaratan' => 'x',
        ])->assertNotFound();
    }
}
