<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = (int) session('auth_id');

        $umkm = DB::table('umkms')
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (! $umkm) {
            return redirect()->route('login.pilih');
        }

        Inovasi::sinkronkanProposalDisetujuiUntukUmkm($idUmkm);

        $inovasis = Inovasi::with('proposal.detailPekerjaan.subPekerjaan')
            ->where('id_UMKM', $idUmkm)
            ->orderByDesc('id_inovasi')
            ->get();

        $totalInovasi = $inovasis->count();
        $inovasiBerjalan = $inovasis->where('status', 'Berjalan')->count();

        $penawaranPerProposal = DB::table('penawaran_pendanaans')
            ->join('proposals', 'penawaran_pendanaans.id_proposal', '=', 'proposals.id_proposal')
            ->where('proposals.id_UMKM', $idUmkm)
            ->select('penawaran_pendanaans.id_proposal', DB::raw('COUNT(*) as total'))
            ->groupBy('penawaran_pendanaans.id_proposal')
            ->pluck('total', 'id_proposal');

        $totalPenawaran = (int) $penawaranPerProposal->sum();

        return view('umkm.dashboard', compact(
            'umkm',
            'inovasis',
            'totalInovasi',
            'inovasiBerjalan',
            'totalPenawaran',
            'penawaranPerProposal'
        ));
    }
}
