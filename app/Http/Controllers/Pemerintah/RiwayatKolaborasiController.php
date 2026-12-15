<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\RiwayatKolaborasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * SCRUM-19: Pemerintah melihat riwayat aktivitas kolaborasi UMKM - investor.
 */
class RiwayatKolaborasiController extends Controller
{
    public function index(Request $request)
    {
        $jenisMeta = RiwayatKolaborasi::jenisMeta();

        // Nilai filter yang tidak valid diabaikan (bukan error)
        $jenis = in_array($request->query('jenis'), array_keys($jenisMeta), true) ? $request->query('jenis') : null;
        $cari = trim((string) $request->query('q'));
        $dari = $this->tanggalValid($request->query('dari'));
        $sampai = $this->tanggalValid($request->query('sampai'));

        $query = RiwayatKolaborasi::with(['penawaran.proposal.umkm', 'penawaran.investor'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_riwayat');

        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        if ($dari) {
            $query->whereDate('created_at', '>=', $dari);
        }

        if ($sampai) {
            $query->whereDate('created_at', '<=', $sampai);
        }

        if ($cari !== '') {
            $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $cari) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('aktor_nama', 'like', $like)
                  ->orWhere('keterangan', 'like', $like)
                  ->orWhereHas('penawaran.proposal', fn ($p) => $p->where('judul', 'like', $like))
                  ->orWhereHas('penawaran.proposal.umkm', fn ($u) => $u->where('nama_usaha', 'like', $like))
                  ->orWhereHas('penawaran.investor', fn ($i) => $i->where('nama_investor', 'like', $like));
            });
        }

        $riwayat = $query->paginate(15)->withQueryString();

        // Jumlah per jenis (untuk tombol filter) dan ringkasan
        $perJenis = RiwayatKolaborasi::selectRaw('jenis, COUNT(*) as jumlah')->groupBy('jenis')->pluck('jumlah', 'jenis');
        $totalSemua = (int) $perJenis->sum();
        $tujuhHari = RiwayatKolaborasi::where('created_at', '>=', now()->subDays(7))->count();

        return view('pemerintah.riwayat.index', [
            'riwayat'    => $riwayat,
            'jenisMeta'  => $jenisMeta,
            'perJenis'   => $perJenis,
            'totalSemua' => $totalSemua,
            'tujuhHari'  => $tujuhHari,
            'disetujui'  => (int) ($perJenis[RiwayatKolaborasi::JENIS_DISETUJUI] ?? 0),
            'jenis'      => $jenis,
            'cari'       => $cari,
            'dari'       => $dari,
            'sampai'     => $sampai,
        ]);
    }

    /** Mengembalikan 'Y-m-d' bila tanggal valid, selain itu null. */
    private function tanggalValid($nilai): ?string
    {
        if (! is_string($nilai) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            return null;
        }

        try {
            $tanggal = Carbon::createFromFormat('Y-m-d', $nilai);
        } catch (\Throwable $e) {
            return null;
        }

        return $tanggal && $tanggal->format('Y-m-d') === $nilai ? $nilai : null;
    }
}
