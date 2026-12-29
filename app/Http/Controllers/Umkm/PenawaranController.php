<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\PenawaranPendanaan;
use App\Models\RiwayatKolaborasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenawaranController extends Controller
{
    public function pilih($id)
    {
        $idUmkm = (int) session('auth_id');
        $proposal = $this->ambilProposalMilikUmkm($id, $idUmkm);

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
            ->join(
                'investors',
                'penawaran_pendanaans.id_investor',
                '=',
                'investors.id_investor'
            )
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
        $request->validate([
            'id_penawaran' => 'required|integer',
        ]);

        $idUmkm = (int) session('auth_id');
        $proposal = $this->ambilProposalMilikUmkm($id, $idUmkm);

        if (!$proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', 'Proposal tidak ditemukan.');
        }

        try {
            DB::transaction(function () use ($id, $request, $idUmkm) {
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

                // Dana investor langsung berkurang begitu penawarannya dipilih
                $investor = Investor::lockForUpdate()->findOrFail($penawaranTerpilih->id_investor);

                if ($investor->dana_tersedia < $penawaranTerpilih->jumlah_dana) {
                    throw new \Exception(
                        'Dana investor ini sudah tidak cukup. Pilih penawaran lain.'
                    );
                }

                $investor->decrement('dana_tersedia', $penawaranTerpilih->jumlah_dana);

                PenawaranPendanaan::where(
                    'id_penawaran',
                    $request->id_penawaran
                )->update([
                    'status' => 'menunggu_pemerintah',
                ]);

                PenawaranPendanaan::where('id_proposal', $id)
                    ->where('status', 'menunggu')
                    ->update([
                        'status' => 'tidak_dipilih',
                    ]);

                // SCRUM-19: catat ke riwayat aktivitas kolaborasi
                $namaUmkm = DB::table('umkms')
                    ->where('id_UMKM', $idUmkm)
                    ->value('nama_usaha');

                RiwayatKolaborasi::catat(
                    $penawaranTerpilih,
                    RiwayatKolaborasi::JENIS_DIPILIH,
                    [
                        'aktor_peran'    => 'umkm',
                        'aktor_nama'     => $namaUmkm,
                        'keterangan'     => 'Memilih penawaran ini dan menunggu tinjauan pemerintah.',
                        'status_sebelum' => PenawaranPendanaan::STATUS_MENUNGGU,
                        'status_sesudah' => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH,
                    ]
                );

                foreach (
                    $penawarans->where(
                        'id_penawaran',
                        '!=',
                        $penawaranTerpilih->id_penawaran
                    ) as $lain
                ) {
                    RiwayatKolaborasi::catat(
                        $lain,
                        RiwayatKolaborasi::JENIS_TIDAK_DIPILIH,
                        [
                            'aktor_peran'    => 'sistem',
                            'keterangan'     => 'UMKM memilih penawaran investor lain untuk proposal yang sama.',
                            'status_sebelum' => PenawaranPendanaan::STATUS_MENUNGGU,
                            'status_sesudah' => PenawaranPendanaan::STATUS_TIDAK_DIPILIH,
                        ]
                    );
                }
            });
        } catch (\Exception $e) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('umkm.inovasi.index')
            ->with('success', 'Penawaran berhasil dipilih dan menunggu tinjauan Pemerintah.');
    }

    private function ambilProposalMilikUmkm($id, $idUmkm)
    {
        return DB::table('proposals')
            ->where('id_proposal', $id)
            ->where('id_UMKM', $idUmkm)
            ->first();
    }
}
