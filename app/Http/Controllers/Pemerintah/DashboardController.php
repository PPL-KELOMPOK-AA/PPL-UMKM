<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use App\Models\PenawaranPendanaan;
use App\Models\Umkm;

/**
 * SCRUM-18: Memantau aktivitas kolaborasi melalui dashboard (Pemerintah).
 */
class DashboardController extends Controller
{
    public function index()
    {
        // --- UMKM
        $totalUmkm = Umkm::count();
        $umkmTerverifikasi = Umkm::terverifikasi()->count();
        $umkmMenunggu = Umkm::whereNotIn('status_verifikasi', [
            Umkm::STATUS_TERVERIFIKASI,
            Umkm::STATUS_DITOLAK,
        ])->count();

        // --- Inovasi
        $totalInovasi = Inovasi::count();
        $inovasiPerStatus = Inovasi::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $inovasiTerbaru = Inovasi::with('umkm')
            ->orderByDesc('id_inovasi') // tabel inovasis tidak punya kolom tanggal
            ->limit(5)
            ->get();

        // --- Kolaborasi (diambil dari status penawaran pendanaan)
        $ringkasan = PenawaranPendanaan::ringkasanPerStatus();

        $kolaborasiBerjalan = $ringkasan[PenawaranPendanaan::STATUS_DISETUJUI]['jumlah'];
        $menungguTinjauan   = $ringkasan[PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH]['jumlah'];
        $penawaranMasuk     = $ringkasan[PenawaranPendanaan::STATUS_MENUNGGU]['jumlah'];
        $danaDisepakati     = $ringkasan[PenawaranPendanaan::STATUS_DISETUJUI]['dana'];
        $totalPenawaran     = array_sum(array_column($ringkasan, 'jumlah'));

        $kolaborasiTerbaru = PenawaranPendanaan::with(['proposal.umkm', 'investor'])
            ->whereIn('status', PenawaranPendanaan::STATUS_KOLABORASI)
            ->orderByDesc('updated_at')
            ->orderByDesc('id_penawaran')
            ->limit(5)
            ->get();

        return view('pemerintah.dashboard', [
            'totalUmkm'          => $totalUmkm,
            'umkmTerverifikasi'  => $umkmTerverifikasi,
            'umkmMenunggu'       => $umkmMenunggu,
            'totalInovasi'       => $totalInovasi,
            'inovasiPerStatus'   => $inovasiPerStatus,
            'inovasiTerbaru'     => $inovasiTerbaru,
            'ringkasan'          => $ringkasan,
            'totalPenawaran'     => $totalPenawaran,
            'kolaborasiBerjalan' => $kolaborasiBerjalan,
            'menungguTinjauan'   => $menungguTinjauan,
            'penawaranMasuk'     => $penawaranMasuk,
            'danaDisepakati'     => $danaDisepakati,
            'danaRingkas'        => self::rupiahRingkas($danaDisepakati),
            'kolaborasiTerbaru'  => $kolaborasiTerbaru,
        ]);
    }

    /** 1500000 => "Rp 1,5 Jt", 2000000000 => "Rp 2 M" (agar muat di kartu). */
    public static function rupiahRingkas(float $nilai): string
    {
        $format = fn (float $n, string $satuan) => 'Rp ' . rtrim(rtrim(number_format($n, 1, ',', '.'), '0'), ',') . ' ' . $satuan;

        return match (true) {
            $nilai >= 1_000_000_000_000 => $format($nilai / 1_000_000_000_000, 'T'),
            $nilai >= 1_000_000_000     => $format($nilai / 1_000_000_000, 'M'),
            $nilai >= 1_000_000         => $format($nilai / 1_000_000, 'Jt'),
            default                     => 'Rp ' . number_format($nilai, 0, ',', '.'),
        };
    }
}
