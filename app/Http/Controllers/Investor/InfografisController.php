<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;

class InfografisController extends Controller
{
    /**
     * Menampilkan daftar infografis seluruh proyek yang sedang berjalan milik investor (view-only).
     */
    public function index()
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $idInvestor = (int) session('auth_id');

        $proposals = Proposal::with([
            'umkm',
            'penawaranDisetujui.investor',
            'detailPekerjaan.subPekerjaan',
        ])
            ->whereHas('penawaran', function ($query) use ($idInvestor) {
                $query->where('id_investor', $idInvestor)
                    ->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('investor.infografis.index', compact('proposals'));
    }

    /**
     * Menampilkan infografis progres untuk satu proyek tertentu milik investor (view-only).
     */
    public function show($id)
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $idInvestor = (int) session('auth_id');

        $proposal = Proposal::with([
            'umkm',
            'penawaranDisetujui.investor',
            'detailPekerjaan.subPekerjaan',
        ])
            ->where('id_proposal', $id)
            ->whereHas('penawaran', function ($query) use ($idInvestor) {
                $query->where('id_investor', $idInvestor)
                    ->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
            })
            ->firstOrFail();

        return view('investor.infografis.show', compact('proposal'));
    }
}
