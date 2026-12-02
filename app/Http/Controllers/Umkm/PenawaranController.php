<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenawaranController extends Controller
{
    public function pilih($id)
{
    if (session('auth_role') !== 'umkm') {
        return redirect()->route('login.pilih');
    }

    $idUmkm = session('auth_id');

    $proposal = DB::table('proposals')
        ->where('id_proposal', $id)
        ->where('id_UMKM', $idUmkm)
        ->first();

    if (!$proposal) {
        return redirect()->route('umkm.inovasi.index')
            ->with('error', 'Proposal tidak ditemukan.');
    }

    $sudahDipilih = PenawaranPendanaan::where('id_proposal', $id)
        ->where('status', 'dipilih_umkm')
        ->exists();

    if ($sudahDipilih) {
        return redirect()->route('umkm.inovasi.index')
            ->with('error', 'Kamu sudah memilih penawaran untuk proposal ini.');
    }

    $penawarans = DB::table('penawaran_pendanaans')
        ->join('investors', 'penawaran_pendanaans.id_investor', '=', 'investors.id_investor')
        ->where('penawaran_pendanaans.id_proposal', $id)
        ->where('penawaran_pendanaans.status', 'menunggu')
        ->select(
            'penawaran_pendanaans.*',
            'investors.nama_investor'
        )
        ->get();

    return view('umkm.penawaran.pilih', compact('proposal', 'penawarans'));
}

public function store(Request $request, $id)
{
    if (session('auth_role') !== 'umkm') {
        return redirect()->route('login.pilih');
    }

    $request->validate([
        'id_penawaran' => 'required|integer',
    ]);

    $idUmkm = session('auth_id');

    $proposal = DB::table('proposals')
        ->where('id_proposal', $id)
        ->where('id_UMKM', $idUmkm)
        ->first();

    if (!$proposal) {
        return redirect()->route('umkm.inovasi.index')
            ->with('error', 'Proposal tidak ditemukan.');
    }

    try {
        DB::transaction(function () use ($id, $request) {

            $penawarans = PenawaranPendanaan::where('id_proposal', $id)
                ->where('status', 'menunggu')
                ->lockForUpdate()
                ->get();

            $sudahDipilih = PenawaranPendanaan::where('id_proposal', $id)
                ->whereIn('status', [
                    'dipilih_umkm',
                    'menunggu_pemerintah',
                    'disetujui_pemerintah',
                ])
                ->exists();

            if ($sudahDipilih) {
                throw new \Exception(
                    'Penawaran untuk proposal ini sudah dipilih.'
                );
            }

            $penawaranTerpilih = $penawarans->firstWhere(
                'id_penawaran',
                $request->id_penawaran
            );

            if (!$penawaranTerpilih) {
                throw new \Exception(
                    'Penawaran tidak ditemukan atau sudah tidak tersedia.'
                );
            }

            PenawaranPendanaan::where('id_penawaran', $request->id_penawaran)
                ->update([
                    'status' => 'menunggu_pemerintah',
                ]);

            PenawaranPendanaan::where('id_proposal', $id)
                ->where('status', 'menunggu')
                ->update([
                    'status' => 'tidak_dipilih',
                ]);
        });

    } catch (\Exception $e) {
        return redirect()->route('umkm.inovasi.index')
            ->with('error', $e->getMessage());
    }

    return redirect()->route('umkm.inovasi.index')
        ->with('success', 'Penawaran berhasil dipilih dan menunggu tinjauan Pemerintah.');
}
}