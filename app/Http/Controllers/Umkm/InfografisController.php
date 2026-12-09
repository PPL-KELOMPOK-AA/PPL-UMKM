<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Proposal;

class InfografisController extends Controller
{
    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = session('auth_id');

        $proposals = Proposal::with([
            'umkm',
            'penawaran.investor',
            'detailPekerjaan',
        ])
            ->where('id_UMKM', $idUmkm)
            ->whereHas('penawaran', function ($query) {
                $query->where(
                    'status',
                    'disetujui_pemerintah'
                );
            })
            ->orderByDesc('created_at')
            ->get();

        return view('umkm.infografis.index', compact('proposals'));
    }
}