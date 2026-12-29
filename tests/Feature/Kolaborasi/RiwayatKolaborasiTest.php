<?php

namespace Tests\Feature\Kolaborasi;

use App\Models\Investor;
use App\Models\PenawaranPendanaan as P;
use App\Models\Proposal;
use App\Models\RiwayatKolaborasi as R;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * SCRUM-19 — Melihat riwayat aktivitas kolaborasi (Pemerintah).
 */
class RiwayatKolaborasiTest extends TestCase
{
    use RefreshDatabase;

    private int $n = 0;

    private function umkm(string $nama = null): Umkm
    {
        $this->n++;

        return Umkm::create([
            'username' => 'u' . $this->n, 'password' => 'password123', 'nama_usaha' => $nama ?? 'Usaha ' . $this->n,
            'NIB' => str_pad((string) (3000000000000 + $this->n), 13, '0', STR_PAD_LEFT), 'bidang_usaha' => 'Kuliner',
            'alamat' => 'Jl. A', 'status_verifikasi' => Umkm::STATUS_TERVERIFIKASI,
        ]);
    }

    private function investor(string $nama = null, int $dana = 500000000): Investor
    {
        $this->n++;

        return Investor::create([
            'username' => 'i' . $this->n, 'password' => 'password123', 'nama_investor' => $nama ?? 'Investor ' . $this->n,
            'dana_tersedia' => $dana, 'jenis_investor' => 'Perusahaan', 'status_verifikasi' => 'Terverifikasi',
        ]);
    }

    private function proposal(Umkm $u, string $judul = 'Proposal'): Proposal
    {
        return Proposal::create([
            'id_UMKM' => $u->id_UMKM, 'judul' => $judul, 'deskripsi_inovasi' => 'x', 'dana_dibutuhkan' => 1000000,
            'tanggal_pengajuan' => now()->toDateString(), 'file_proposal' => 'a.pdf',
        ]);
    }

    private function penawaran(Proposal $p, Investor $i, string $status = P::STATUS_MENUNGGU): P
    {
        return P::create([
            'id_proposal' => $p->id_proposal, 'id_investor' => $i->id_investor, 'jumlah_dana' => 5000000,
            'persyaratan' => 'x', 'tanggal_penawaran' => now()->toDateString(), 'status' => $status,
        ]);
    }

    private function gov() { return $this->withSession(['auth_role' => 'pemerintah', 'auth_username' => 'admin']); }
    private function sbgUmkm(Umkm $u) { return $this->withSession(['auth_role' => 'umkm', 'auth_id' => $u->id_UMKM, 'auth_username' => $u->username]); }
    private function sbgInvestor(Investor $i) { return $this->withSession(['auth_role' => 'investor', 'auth_id' => $i->id_investor, 'auth_username' => $i->username]); }

    // ------------------------------------------------------------- akses

    public function test_halaman_riwayat_hanya_untuk_pemerintah(): void
    {
        $this->get(route('pemerintah.riwayat.index'))->assertRedirect(route('pemerintah.login'));
        $this->withSession(['auth_role' => 'umkm', 'auth_id' => 1])->get(route('pemerintah.riwayat.index'))
            ->assertRedirect(route('pemerintah.login'));
        $this->withSession(['auth_role' => 'investor', 'auth_id' => 1])->get(route('pemerintah.riwayat.index'))
            ->assertRedirect(route('pemerintah.login'));
    }

    public function test_halaman_kosong_tampil_tanpa_error_dan_sidebar_punya_link(): void
    {
        $this->gov()->get(route('pemerintah.riwayat.index'))
            ->assertOk()
            ->assertViewHas('totalSemua', 0)
            ->assertSee('Belum ada riwayat aktivitas yang sesuai.')
            ->assertSee(route('pemerintah.riwayat.index'), false);
    }

    // ------------------------------------------------------------- pencatatan otomatis

    public function test_investor_mengajukan_penawaran_tercatat(): void
    {
        $umkm = $this->umkm();
        $inv = $this->investor('PT Modal Bangsa');
        $prop = $this->proposal($umkm, 'Mesin Sangrai');

        $this->sbgInvestor($inv)->post(route('investor.penawaran.store', $prop->id_proposal), [
            'jumlah_dana' => 5000000, 'persyaratan' => 'Laporan bulanan',
        ])->assertSessionHasNoErrors();

        $r = R::firstOrFail();
        $this->assertSame(R::JENIS_DIAJUKAN, $r->jenis);
        $this->assertSame('investor', $r->aktor_peran);
        $this->assertSame('PT Modal Bangsa', $r->aktor_nama);
        $this->assertStringContainsString('Rp 5.000.000', $r->keterangan);
        $this->assertStringContainsString('Mesin Sangrai', $r->keterangan);
        $this->assertSame(P::first()->id_penawaran, $r->id_penawaran);
    }

    public function test_umkm_memilih_penawaran_mencatat_dipilih_dan_tidak_dipilih(): void
    {
        $umkm = $this->umkm('Warung Maju');
        $prop = $this->proposal($umkm);
        $a = $this->penawaran($prop, $this->investor());
        $b = $this->penawaran($prop, $this->investor());
        $c = $this->penawaran($prop, $this->investor());

        $this->sbgUmkm($umkm)->post(route('umkm.penawaran.store', $prop->id_proposal), ['id_penawaran' => $b->id_penawaran])
            ->assertSessionHas('success');

        $dipilih = R::where('jenis', R::JENIS_DIPILIH)->get();
        $this->assertCount(1, $dipilih);
        $this->assertSame($b->id_penawaran, $dipilih[0]->id_penawaran);
        $this->assertSame('Warung Maju', $dipilih[0]->aktor_nama);
        $this->assertSame(P::STATUS_MENUNGGU_PEMERINTAH, $dipilih[0]->status_sesudah);

        $tidak = R::where('jenis', R::JENIS_TIDAK_DIPILIH)->pluck('id_penawaran')->sort()->values()->all();
        $this->assertSame([$a->id_penawaran, $c->id_penawaran], $tidak);
        $this->assertSame('sistem', R::where('jenis', R::JENIS_TIDAK_DIPILIH)->first()->aktor_peran);
    }

    public function test_pemerintah_meninjau_mencatat_keputusan_dan_status_sebelum_sesudah(): void
    {
        $prop = $this->proposal($this->umkm());
        $setuju = $this->penawaran($prop, $this->investor(), P::STATUS_MENUNGGU_PEMERINTAH);
        $revisi = $this->penawaran($this->proposal($this->umkm()), $this->investor(), P::STATUS_MENUNGGU_PEMERINTAH);
        $tolak = $this->penawaran($this->proposal($this->umkm()), $this->investor(), P::STATUS_MENUNGGU_PEMERINTAH);

        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', $setuju->id_penawaran), ['status' => P::STATUS_DISETUJUI]);
        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', $revisi->id_penawaran), ['status' => P::STATUS_REVISI, 'catatan_pemerintah' => 'Lengkapi izin usaha']);
        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', $tolak->id_penawaran), ['status' => P::STATUS_DITOLAK, 'catatan_pemerintah' => 'Tidak sesuai regulasi']);

        $rs = R::where('jenis', R::JENIS_DISETUJUI)->firstOrFail();
        $this->assertSame('pemerintah', $rs->aktor_peran);
        $this->assertSame('admin', $rs->aktor_nama);
        $this->assertSame(P::STATUS_MENUNGGU_PEMERINTAH, $rs->status_sebelum);
        $this->assertSame(P::STATUS_DISETUJUI, $rs->status_sesudah);

        $this->assertSame('Lengkapi izin usaha', R::where('jenis', R::JENIS_REVISI)->firstOrFail()->keterangan);
        $this->assertSame('Tidak sesuai regulasi', R::where('jenis', R::JENIS_DITOLAK)->firstOrFail()->keterangan);
    }

    public function test_tinjauan_yang_gagal_validasi_tidak_dicatat(): void
    {
        $p = $this->penawaran($this->proposal($this->umkm()), $this->investor(), P::STATUS_MENUNGGU_PEMERINTAH);

        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', $p->id_penawaran), ['status' => P::STATUS_DITOLAK])
            ->assertSessionHasErrors('catatan_pemerintah');

        $this->assertSame(0, R::count());
    }

    public function test_progres_checklist_tercatat_setelah_kolaborasi_disetujui(): void
    {
        $umkm = $this->umkm('Kopi Nusantara');
        $prop = $this->proposal($umkm, 'Mesin Sangrai IoT');
        $p = $this->penawaran($prop, $this->investor(), P::STATUS_MENUNGGU_PEMERINTAH);

        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', $p->id_penawaran), ['status' => P::STATUS_DISETUJUI]);
        $inovasi = \App\Models\Inovasi::where('id_proposal', $prop->id_proposal)->firstOrFail();

        $this->sbgUmkm($umkm)->post(route('umkm.inovasi.checklist.pekerjaan.store', $inovasi->id_inovasi), [
            'nama_pekerjaan' => 'Pengadaan Mesin', 'jumlah_pekerjaan' => 1, 'sub_pekerjaan' => ['Survei vendor'],
        ]);
        $sub = \App\Models\SubPekerjaanProyek::firstOrFail();

        $this->sbgUmkm($umkm)->patch(route('umkm.inovasi.checklist.sub.toggle', [$inovasi->id_inovasi, $sub->id_sub_pekerjaan]));

        $r = R::where('jenis', R::JENIS_PROGRES)->firstOrFail();
        $this->assertSame($p->id_penawaran, $r->id_penawaran);
        $this->assertSame('Kopi Nusantara', $r->aktor_nama);
        $this->assertStringContainsString('Menyelesaikan sub pekerjaan "Survei vendor"', $r->keterangan);

        // toggle kembali -> "Membuka kembali"
        $this->sbgUmkm($umkm)->patch(route('umkm.inovasi.checklist.sub.toggle', [$inovasi->id_inovasi, $sub->id_sub_pekerjaan]));
        $this->assertSame(2, R::where('jenis', R::JENIS_PROGRES)->count());
        $this->assertStringContainsString('Membuka kembali', R::where('jenis', R::JENIS_PROGRES)->latest('id_riwayat')->first()->keterangan);
    }

    public function test_gagal_mencatat_riwayat_tidak_merusak_proses_utama(): void
    {
        // Simulasi: tabel riwayat belum dimigrasi di komputer teman
        Schema::drop('riwayat_kolaborasi');

        $umkm = $this->umkm();
        $inv = $this->investor();
        $prop = $this->proposal($umkm);

        $this->sbgInvestor($inv)->post(route('investor.penawaran.store', $prop->id_proposal), [
            'jumlah_dana' => 5000000, 'persyaratan' => 'x',
        ])->assertSessionHas('success');
        $this->assertSame(1, P::count());

        $this->sbgUmkm($umkm)->post(route('umkm.penawaran.store', $prop->id_proposal), ['id_penawaran' => P::first()->id_penawaran])
            ->assertSessionHas('success');
        $this->assertSame(P::STATUS_MENUNGGU_PEMERINTAH, P::first()->status);

        $this->gov()->put(route('pemerintah.kolaborasi.tinjau', P::first()->id_penawaran), ['status' => P::STATUS_DISETUJUI])
            ->assertSessionHas('success');
        $this->assertSame(P::STATUS_DISETUJUI, P::first()->status);
    }

    // ------------------------------------------------------------- tampilan

    private function isiRiwayat(): array
    {
        $u1 = $this->umkm('Bakso Pak Ali'); $i1 = $this->investor('PT Alfa');
        $u2 = $this->umkm('Laundry Bersih'); $i2 = $this->investor('PT Beta');
        $p1 = $this->penawaran($this->proposal($u1, 'Gerobak Baru'), $i1);
        $p2 = $this->penawaran($this->proposal($u2, 'Mesin Cuci'), $i2);

        R::create(['id_penawaran' => $p1->id_penawaran, 'jenis' => R::JENIS_DIAJUKAN, 'aktor_peran' => 'investor', 'aktor_nama' => 'PT Alfa',
            'keterangan' => 'Mengajukan penawaran A', 'created_at' => '2026-12-01 10:00:00']);
        R::create(['id_penawaran' => $p1->id_penawaran, 'jenis' => R::JENIS_DISETUJUI, 'aktor_peran' => 'pemerintah', 'aktor_nama' => 'admin',
            'keterangan' => 'Disetujui lengkap', 'created_at' => '2026-12-05 10:00:00']);
        R::create(['id_penawaran' => $p2->id_penawaran, 'jenis' => R::JENIS_DIAJUKAN, 'aktor_peran' => 'investor', 'aktor_nama' => 'PT Beta',
            'keterangan' => 'Mengajukan penawaran B', 'created_at' => '2026-12-03 10:00:00']);

        return [$p1, $p2];
    }

    public function test_daftar_riwayat_terbaru_di_atas_dan_menampilkan_pihak_terkait(): void
    {
        $this->isiRiwayat();

        $r = $this->gov()->get(route('pemerintah.riwayat.index'));
        $r->assertOk()->assertSee('Bakso Pak Ali')->assertSee('PT Alfa')->assertSee('Gerobak Baru')->assertSee('Laundry Bersih');
        $this->assertSame(
            ['2026-12-05', '2026-12-03', '2026-12-01'],
            $r->viewData('riwayat')->map(fn ($x) => $x->created_at->format('Y-m-d'))->all()
        );
        $r->assertViewHas('totalSemua', 3)->assertViewHas('disetujui', 1);
    }

    public function test_filter_jenis_pencarian_dan_tanggal(): void
    {
        $this->isiRiwayat();

        $this->gov()->get(route('pemerintah.riwayat.index', ['jenis' => R::JENIS_DISETUJUI]))
            ->assertSee('Disetujui lengkap')->assertDontSee('Mengajukan penawaran B');

        $this->gov()->get(route('pemerintah.riwayat.index', ['q' => 'Laundry']))
            ->assertSee('Mengajukan penawaran B')->assertDontSee('Disetujui lengkap');
        $this->gov()->get(route('pemerintah.riwayat.index', ['q' => 'PT Alfa']))
            ->assertSee('Disetujui lengkap')->assertDontSee('Mengajukan penawaran B');

        $this->gov()->get(route('pemerintah.riwayat.index', ['dari' => '2026-12-02', 'sampai' => '2026-12-04']))
            ->assertSee('Mengajukan penawaran B')->assertDontSee('Disetujui lengkap')->assertDontSee('Mengajukan penawaran A');
    }

    public function test_filter_tidak_valid_diabaikan_tanpa_error(): void
    {
        $this->isiRiwayat();

        $r = $this->gov()->get(route('pemerintah.riwayat.index', ['jenis' => "x'--", 'dari' => 'bukan-tanggal', 'sampai' => '2026-13-45', 'q' => '%_']));
        $r->assertOk();
        $this->assertCount(0, $r->viewData('riwayat')); // q '%_' dicari literal, tidak cocok apa pun
        $this->assertNull($r->viewData('jenis'));
        $this->assertNull($r->viewData('dari'));
        $this->assertNull($r->viewData('sampai'));

        $this->gov()->get(route('pemerintah.riwayat.index', ['jenis' => 'abc', 'dari' => 'x']))->assertOk()->assertViewHas('totalSemua', 3);
    }

    public function test_pagination_15_per_halaman(): void
    {
        $p = $this->penawaran($this->proposal($this->umkm()), $this->investor());
        foreach (range(1, 17) as $i) {
            R::create(['id_penawaran' => $p->id_penawaran, 'jenis' => R::JENIS_PROGRES, 'aktor_peran' => 'umkm', 'keterangan' => "Langkah $i", 'created_at' => now()->subMinutes(30 - $i)]);
        }

        $this->assertCount(15, $this->gov()->get(route('pemerintah.riwayat.index'))->viewData('riwayat'));
        $this->assertCount(2, $this->gov()->get(route('pemerintah.riwayat.index', ['page' => 2]))->viewData('riwayat'));
    }

    public function test_jenis_tak_dikenal_dan_penawaran_terhapus_tidak_merusak_tampilan(): void
    {
        R::create(['id_penawaran' => 9999, 'jenis' => 'jenis_baru_dari_tim', 'aktor_peran' => 'sistem', 'keterangan' => 'Yatim', 'created_at' => now()]);

        $this->gov()->get(route('pemerintah.riwayat.index'))->assertOk()->assertSee('Jenis baru dari tim')->assertSee('Yatim');
    }

    public function test_halaman_tinjau_menampilkan_linimasa_hanya_untuk_kolaborasi_itu(): void
    {
        [$p1] = $this->isiRiwayat();

        $this->gov()->get(route('pemerintah.kolaborasi.show', $p1->id_penawaran))
            ->assertOk()
            ->assertSee('Riwayat Aktivitas Kolaborasi')
            ->assertSee('Mengajukan penawaran A')->assertSee('Disetujui lengkap')
            ->assertDontSee('Mengajukan penawaran B');
    }

    // ------------------------------------------------------------- impor data lama

    public function test_impor_dari_data_lama_dan_idempoten(): void
    {
        $umkm = $this->umkm('Toko Lama');
        $inv = $this->investor('Investor Lama');

        $menunggu = $this->penawaran($this->proposal($umkm, 'A'), $inv, P::STATUS_MENUNGGU);
        $dipilih = $this->penawaran($this->proposal($umkm, 'B'), $inv, P::STATUS_MENUNGGU_PEMERINTAH);
        $tidak = $this->penawaran($this->proposal($umkm, 'C'), $inv, P::STATUS_TIDAK_DIPILIH);
        $setuju = $this->penawaran($this->proposal($umkm, 'D'), $inv, P::STATUS_DISETUJUI);
        $setuju->forceFill(['ditinjau_pada' => '2026-12-04 09:00:00', 'ditinjau_oleh' => 'pemerintah', 'catatan_pemerintah' => 'ok'])->save();

        $jumlah = R::imporDariData();

        // 4 "diajukan" + 1 dipilih + 1 tidak dipilih + 1 keputusan = 7
        $this->assertSame(7, $jumlah);
        $this->assertSame(4, R::where('jenis', R::JENIS_DIAJUKAN)->count());
        $this->assertTrue(R::where('jenis', R::JENIS_DIPILIH)->first()->perkiraan);
        $this->assertTrue(R::where('jenis', R::JENIS_TIDAK_DIPILIH)->first()->perkiraan);
        $keputusan = R::where('jenis', R::JENIS_DISETUJUI)->first();
        $this->assertFalse($keputusan->perkiraan);
        $this->assertSame('pemerintah', $keputusan->aktor_nama);
        $this->assertSame('2026-12-04', $keputusan->created_at->format('Y-m-d'));

        // dipanggil ulang tidak menggandakan
        $this->assertSame(0, R::imporDariData());
        $this->assertSame(7, R::count());
        $this->assertSame('Investor Lama', R::where('id_penawaran', $menunggu->id_penawaran)->first()->aktor_nama);
    }
}
