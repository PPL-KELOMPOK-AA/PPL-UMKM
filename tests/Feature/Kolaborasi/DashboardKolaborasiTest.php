<?php

namespace Tests\Feature\Kolaborasi;

use App\Http\Controllers\Pemerintah\DashboardController;
use App\Models\Inovasi;
use App\Models\Investor;
use App\Models\PenawaranPendanaan as P;
use App\Models\Proposal;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SCRUM-18 — Memantau aktivitas kolaborasi melalui dashboard (Pemerintah).
 */
class DashboardKolaborasiTest extends TestCase
{
    use RefreshDatabase;

    private int $n = 0;

    private function umkm(string $nama = null, string $status = Umkm::STATUS_TERVERIFIKASI): Umkm
    {
        $this->n++;

        return Umkm::create([
            'username' => 'u' . $this->n, 'password' => 'password123',
            'nama_usaha' => $nama ?? 'Usaha ' . $this->n,
            'NIB' => str_pad((string) $this->n, 13, '0', STR_PAD_LEFT),
            'bidang_usaha' => 'Kuliner', 'alamat' => 'Jl. A', 'status_verifikasi' => $status,
        ]);
    }

    private function investor(string $nama = null): Investor
    {
        $this->n++;

        return Investor::create([
            'username' => 'i' . $this->n, 'password' => 'password123',
            'nama_investor' => $nama ?? 'Investor ' . $this->n,
            'dana_tersedia' => 100000000, 'jenis_investor' => 'Individu', 'status_verifikasi' => 'Terverifikasi',
        ]);
    }

    private function proposal(Umkm $u, string $judul = 'Proposal'): Proposal
    {
        return Proposal::create([
            'id_UMKM' => $u->id_UMKM, 'judul' => $judul, 'deskripsi_inovasi' => 'x',
            'dana_dibutuhkan' => 1000000, 'tanggal_pengajuan' => now()->toDateString(), 'file_proposal' => 'a.pdf',
        ]);
    }

    private function penawaran(Proposal $p, Investor $i, string $status, int $dana = 1000000): P
    {
        return P::create([
            'id_proposal' => $p->id_proposal, 'id_investor' => $i->id_investor,
            'jumlah_dana' => $dana, 'persyaratan' => 'x',
            'tanggal_penawaran' => now()->toDateString(), 'status' => $status,
        ]);
    }

    private function pemerintah(): self
    {
        return $this->withSession(['auth_role' => 'pemerintah', 'auth_username' => 'admin']);
    }

    // ------------------------------------------------------------------ akses

    public function test_dashboard_dan_halaman_kolaborasi_hanya_untuk_pemerintah(): void
    {
        $this->get(route('pemerintah.dashboard'))->assertRedirect(route('pemerintah.login'));
        $this->get(route('pemerintah.kolaborasi.index'))->assertRedirect(route('pemerintah.login'));

        // peran lain tidak boleh masuk
        $this->withSession(['auth_role' => 'umkm', 'auth_id' => 1])
            ->get(route('pemerintah.kolaborasi.index'))->assertRedirect(route('pemerintah.login'));
        $this->withSession(['auth_role' => 'investor', 'auth_id' => 1])
            ->get(route('pemerintah.dashboard'))->assertRedirect(route('pemerintah.login'));
    }

    // ------------------------------------------------------------------ dashboard

    public function test_dashboard_kosong_tetap_tampil_tanpa_error(): void
    {
        $this->pemerintah()->get(route('pemerintah.dashboard'))
            ->assertOk()
            ->assertViewHas('totalUmkm', 0)
            ->assertViewHas('kolaborasiBerjalan', 0)
            ->assertViewHas('danaRingkas', 'Rp0')
            ->assertSee('Belum ada data kolaborasi untuk ditampilkan.')
            ->assertSee('Belum ada data inovasi untuk ditampilkan.');
    }

    public function test_statistik_kolaborasi_dihitung_dari_status_penawaran(): void
    {
        $umkm = $this->umkm('Warung Maju');
        $inv = $this->investor('PT Investa');

        // 2 disetujui (3jt + 2jt), 1 menunggu tinjauan, 2 penawaran masuk, 1 tidak dipilih
        $this->penawaran($this->proposal($umkm, 'A'), $inv, P::STATUS_DISETUJUI, 3000000);
        $this->penawaran($this->proposal($umkm, 'B'), $inv, P::STATUS_DISETUJUI, 2000000);
        $this->penawaran($this->proposal($umkm, 'C'), $inv, P::STATUS_MENUNGGU_PEMERINTAH, 9000000);
        $this->penawaran($this->proposal($umkm, 'D'), $inv, P::STATUS_MENUNGGU, 7000000);
        $this->penawaran($this->proposal($umkm, 'E'), $inv, P::STATUS_MENUNGGU, 7000000);
        $this->penawaran($this->proposal($umkm, 'F'), $inv, P::STATUS_TIDAK_DIPILIH, 7000000);

        $this->pemerintah()->get(route('pemerintah.dashboard'))
            ->assertOk()
            ->assertViewHas('kolaborasiBerjalan', 2)
            ->assertViewHas('menungguTinjauan', 1)
            ->assertViewHas('penawaranMasuk', 2)
            ->assertViewHas('totalPenawaran', 6)
            // dana hanya dari kolaborasi yang DISETUJUI (bukan semua penawaran)
            ->assertViewHas('danaDisepakati', 5000000.0)
            ->assertViewHas('danaRingkas', 'Rp5 Jt');
    }

    public function test_kolaborasi_terbaru_hanya_yang_sudah_dipilih_umkm_maks_5(): void
    {
        $umkm = $this->umkm('Toko Sukses');
        $inv = $this->investor('Investor Hebat');

        foreach (range(1, 6) as $i) {
            $this->penawaran($this->proposal($umkm, "Kolab $i"), $inv, P::STATUS_MENUNGGU_PEMERINTAH);
        }

        // Dibuat PALING AKHIR (paling baru): penawaran yang belum dipilih / tidak dipilih
        // tidak boleh tampil sebagai "kolaborasi" walau paling baru.
        $this->penawaran($this->proposal($umkm, 'Belum Dipilih'), $inv, P::STATUS_MENUNGGU);
        $this->penawaran($this->proposal($umkm, 'Tidak Dipilih X'), $inv, P::STATUS_TIDAK_DIPILIH);

        $res = $this->pemerintah()->get(route('pemerintah.dashboard'));
        $res->assertOk()
            ->assertSee('Toko Sukses')->assertSee('Investor Hebat')
            ->assertSee('Menunggu Tinjauan Pemerintah')
            ->assertDontSee('Belum Dipilih')->assertDontSee('Tidak Dipilih X')
            ->assertDontSee('Kolab 1<');   // yang paling lama terpotong (maks 5)

        $this->assertCount(5, $res->viewData('kolaborasiTerbaru'));
    }

    public function test_statistik_umkm_dan_inovasi(): void
    {
        $a = $this->umkm('Toko A', Umkm::STATUS_TERVERIFIKASI);
        $this->umkm('Toko B', Umkm::STATUS_MENUNGGU);
        $this->umkm('Toko C', Umkm::STATUS_DITOLAK);

        foreach (['Berjalan', 'Berjalan', 'Selesai', 'Rencana'] as $i => $st) {
            Inovasi::create([
                'id_UMKM' => $a->id_UMKM, 'nama_inovasi' => "Inovasi $i", 'kategori' => 'Teknologi',
                'deskripsi' => 'x', 'status' => $st,
            ]);
        }

        $this->pemerintah()->get(route('pemerintah.dashboard'))
            ->assertOk()
            ->assertViewHas('totalUmkm', 3)
            ->assertViewHas('umkmTerverifikasi', 1)
            ->assertViewHas('umkmMenunggu', 1)
            ->assertViewHas('totalInovasi', 4)
            ->assertSee('Inovasi 3')->assertSee('Toko A');
    }

    public function test_format_rupiah_ringkas(): void
    {
        $this->assertSame('Rp0', DashboardController::rupiahRingkas(0));
        $this->assertSame('Rp950.000', DashboardController::rupiahRingkas(950000));
        $this->assertSame('Rp1,5 Jt', DashboardController::rupiahRingkas(1500000));
        $this->assertSame('Rp25 Jt', DashboardController::rupiahRingkas(25000000));
        $this->assertSame('Rp2 M', DashboardController::rupiahRingkas(2000000000));
    }

    // ------------------------------------------------------------------ halaman kolaborasi

    public function test_halaman_kolaborasi_filter_status_dan_status_tak_dikenal(): void
    {
        $umkm = $this->umkm();
        $inv = $this->investor();
        $this->penawaran($this->proposal($umkm, 'Judul Setuju'), $inv, P::STATUS_DISETUJUI);
        $this->penawaran($this->proposal($umkm, 'Judul Tunggu'), $inv, P::STATUS_MENUNGGU_PEMERINTAH);

        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['status' => P::STATUS_DISETUJUI]))
            ->assertOk()->assertSee('Judul Setuju')->assertDontSee('Judul Tunggu');

        // status ngawur tidak error & jatuh ke "semua"
        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['status' => 'hack\'--']))
            ->assertOk()->assertSee('Judul Setuju')->assertSee('Judul Tunggu');
    }

    public function test_halaman_kolaborasi_pencarian(): void
    {
        $inv1 = $this->investor('Investor Alfa');
        $inv2 = $this->investor('Investor Beta');
        $u1 = $this->umkm('Bakso Pak Ali');
        $u2 = $this->umkm('Laundry Bersih');

        $this->penawaran($this->proposal($u1, 'Gerobak Baru'), $inv1, P::STATUS_DISETUJUI);
        $this->penawaran($this->proposal($u2, 'Mesin Cuci'), $inv2, P::STATUS_DISETUJUI);

        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['q' => 'Bakso']))
            ->assertSee('Bakso Pak Ali')->assertDontSee('Laundry Bersih');
        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['q' => 'Beta']))
            ->assertSee('Laundry Bersih')->assertDontSee('Bakso Pak Ali');
        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['q' => 'Mesin']))
            ->assertSee('Laundry Bersih')->assertDontSee('Bakso Pak Ali');
        $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['q' => 'tidak-ada']))
            ->assertSee('Tidak ada data kolaborasi yang sesuai.');
    }

    public function test_halaman_kolaborasi_pagination_10_per_halaman(): void
    {
        $umkm = $this->umkm();
        $inv = $this->investor();
        foreach (range(1, 12) as $i) {
            $this->penawaran($this->proposal($umkm, "Item $i"), $inv, P::STATUS_MENUNGGU);
        }

        $r1 = $this->pemerintah()->get(route('pemerintah.kolaborasi.index'));
        $r1->assertOk();
        $this->assertCount(10, $r1->viewData('penawarans'));

        $r2 = $this->pemerintah()->get(route('pemerintah.kolaborasi.index', ['page' => 2]));
        $this->assertCount(2, $r2->viewData('penawarans'));
    }

    public function test_status_tak_dikenal_di_database_tidak_merusak_tampilan(): void
    {
        $umkm = $this->umkm();
        $this->penawaran($this->proposal($umkm, 'Aneh'), $this->investor(), 'status_baru_dari_tim');

        $this->pemerintah()->get(route('pemerintah.kolaborasi.index'))
            ->assertOk()->assertSee('Status baru dari tim');
    }

    public function test_sidebar_memiliki_link_kolaborasi(): void
    {
        $this->pemerintah()->get(route('pemerintah.dashboard'))
            ->assertSee(route('pemerintah.kolaborasi.index'), false);
    }
}
