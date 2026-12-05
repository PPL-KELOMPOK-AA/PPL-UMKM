<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use Illuminate\Http\Request;

/**
 * SCRUM-18: daftar lengkap aktivitas kolaborasi UMKM - investor untuk dipantau Pemerintah.
 */
class KolaborasiController extends Controller
{
    public function index(Request $request)
    {
        $ringkasan = PenawaranPendanaan::ringkasanPerStatus();
        $statusValid = array_keys(PenawaranPendanaan::statusMeta());

        // Filter status: nilai tak dikenal diabaikan (tampilkan semua)
        $filter = in_array($request->query('status'), $statusValid, true) ? $request->query('status') : null;
        $cari = trim((string) $request->query('q'));

        $query = PenawaranPendanaan::with(['proposal.umkm', 'investor'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id_penawaran');

        if ($filter) {
            $query->where('status', $filter);
        }

        if ($cari !== '') {
            $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $cari) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereHas('proposal', fn ($p) => $p->where('judul', 'like', $like))
                  ->orWhereHas('proposal.umkm', fn ($u) => $u->where('nama_usaha', 'like', $like))
                  ->orWhereHas('investor', fn ($i) => $i->where('nama_investor', 'like', $like));
            });
        }

        $penawarans = $query->paginate(10)->withQueryString();

        return view('pemerintah.kolaborasi.index', [
            'penawarans' => $penawarans,
            'ringkasan'  => $ringkasan,
            'totalSemua' => array_sum(array_column($ringkasan, 'jumlah')),
            'statusMeta' => PenawaranPendanaan::statusMeta(),
            'filter'     => $filter,
            'cari'       => $cari,
        ]);
    }
}
