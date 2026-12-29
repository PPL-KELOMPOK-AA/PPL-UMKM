<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pemerintah\TinjauanKolaborasiRequest;
use App\Models\PenawaranPendanaan;
use App\Models\Regulasi;
use App\Models\RiwayatKolaborasi;
use App\Services\Pemerintah\TinjauanKolaborasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * SCRUM-18 & SCRUM-22: memantau daftar kolaborasi serta meninjau kesesuaian/kepatuhan kolaborasi UMKM - investor.
 */
class KolaborasiController extends Controller
{
    public function index(Request $request)
    {
        $statusMeta = Arr::except(PenawaranPendanaan::statusMeta(), PenawaranPendanaan::STATUS_TIDAK_DIPILIH);
        $statusValid = array_keys($statusMeta);
        $ringkasan = Arr::only(PenawaranPendanaan::ringkasanPerStatus(), $statusValid);

        // Filter status: nilai tak dikenal diabaikan (tampilkan semua)
        $filter = in_array($request->query('status'), $statusValid, true) ? $request->query('status') : null;
        $cari = trim((string) $request->query('q'));

        $query = PenawaranPendanaan::with(['proposal.umkm', 'investor'])
            ->where('status', '!=', PenawaranPendanaan::STATUS_TIDAK_DIPILIH)
            ->when($filter, fn ($q) => $q->where('status', $filter))
            ->orderByDesc('updated_at')
            ->orderByDesc('id_penawaran');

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
            'statusMeta' => $statusMeta,
            'filter'     => $filter,
            'cari'       => $cari,
        ]);
    }

    /**
     * Menampilkan halaman detail penawaran kolaborasi dan checklist regulasi (SCRUM-22 / FR-16).
     */
    public function show($id)
    {
        $penawaran = PenawaranPendanaan::with(['proposal.umkm', 'proposal.penawaran.investor', 'investor'])->findOrFail($id);
        $regulasis = Regulasi::orderBy('tanggal_berlaku', 'desc')->get();

        // SCRUM-19: linimasa aktivitas untuk kolaborasi ini (terlama -> terbaru)
        $riwayat = RiwayatKolaborasi::where('id_penawaran', $penawaran->id_penawaran)
            ->orderBy('created_at')
            ->orderBy('id_riwayat')
            ->get();

        return view('pemerintah.kolaborasi.show', compact('penawaran', 'regulasis', 'riwayat'));
    }

    /**
     * Memproses keputusan tinjauan kesesuaian & kepatuhan kolaborasi oleh pemerintah.
     */
    public function tinjau(
        TinjauanKolaborasiRequest $request,
        $id,
        TinjauanKolaborasiService $tinjauanService
    ) {
        $penawaran = PenawaranPendanaan::with(['proposal', 'investor'])->findOrFail($id);

        // Hanya penawaran yang sudah dipilih UMKM yang bisa ditinjau
        if (in_array($penawaran->status, [PenawaranPendanaan::STATUS_MENUNGGU, PenawaranPendanaan::STATUS_TIDAK_DIPILIH])) {
            return back()->withErrors(['status' => 'Penawaran ini belum dipilih UMKM.']);
        }

        // Penolakan yang dibatalkan memotong dana investor lagi, jadi dananya harus masih cukup
        if ($penawaran->status === PenawaranPendanaan::STATUS_DITOLAK
            && $request->status !== PenawaranPendanaan::STATUS_DITOLAK
            && $penawaran->investor->dana_tersedia < $penawaran->jumlah_dana) {
            return back()->withInput()->withErrors(['status' => 'Dana investor sudah tidak cukup untuk kolaborasi ini.']);
        }

        $pesan = $tinjauanService->prosesTinjauan(
            $penawaran,
            $request->validated(),
            session('auth_username')
        );

        return redirect()->route('pemerintah.kolaborasi.index')
            ->with('success', $pesan);
    }
}