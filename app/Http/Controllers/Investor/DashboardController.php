<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $idInvestor = (int) session('auth_id');

        $investor = DB::table('investors')
            ->where('id_investor', $idInvestor)
            ->first();

        if (! $investor) {
            return redirect()->route('login.pilih');
        }

        // Total inovasi/proposal dari UMKM terverifikasi yang masih bisa ditawar
        $totalInovasi = Proposal::whereHas('umkm', fn ($q) => $q->terverifikasi())->belumMemilihInvestor()->count();

        // Kerja sama pendanaan milik investor ini yang telah disetujui pemerintah (sedang berjalan)
        $investasiBerjalan = PenawaranPendanaan::with([
            'proposal.umkm',
            'proposal.detailPekerjaan.subPekerjaan',
        ])
            ->where('id_investor', $idInvestor)
            ->where('status', PenawaranPendanaan::STATUS_DISETUJUI)
            ->orderByDesc('updated_at')
            ->orderByDesc('id_penawaran')
            ->get();

        $investasiBerjalanCount = $investasiBerjalan->count();

        // Proposal/inovasi yang masih bisa ditawar dengan jumlah penawaran terbanyak
        $penawaranTerbanyak = Proposal::select('proposals.id_proposal', 'proposals.judul')
            ->whereHas('umkm', fn ($q) => $q->terverifikasi())
            ->belumMemilihInvestor()
            ->join('penawaran_pendanaans', 'proposals.id_proposal', '=', 'penawaran_pendanaans.id_proposal')
            ->groupBy('proposals.id_proposal', 'proposals.judul')
            ->orderByRaw('COUNT(penawaran_pendanaans.id_penawaran) DESC')
            ->selectRaw('COUNT(penawaran_pendanaans.id_penawaran) as jumlah_penawaran')
            ->first();

        return view('investor.dashboard', compact(
            'investor',
            'totalInovasi',
            'investasiBerjalan',
            'investasiBerjalanCount',
            'penawaranTerbanyak'
        ));
    }
}
