<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;

class InfografisController extends Controller
{
    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = (int) session('auth_id');

        Inovasi::sinkronkanProposalDisetujuiUntukUmkm($idUmkm);

        $proposals = Proposal::with([
            'umkm',
            'inovasi',
            'penawaranDisetujui.investor',
            'detailPekerjaan.subPekerjaan',
            'ratingUmkm',
        ])
            ->where('id_UMKM', $idUmkm)
            ->whereHas('penawaran', function ($query) {
                $query->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('umkm.infografis.index', compact('proposals'));
    }
}
