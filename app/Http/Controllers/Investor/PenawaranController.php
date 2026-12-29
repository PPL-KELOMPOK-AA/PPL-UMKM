<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;
use App\Models\RiwayatKolaborasi;
use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenawaranController extends Controller
{
    public function create($id)
    {
        if ($tolak = $this->tolakJikaBelumTerverifikasi()) {
            return $tolak;
        }

        $proposal = DB::table('proposals')
            ->join('umkms', 'umkms.id_UMKM', '=', 'proposals.id_UMKM')
            ->select('proposals.*', 'umkms.nama_usaha', 'umkms.bidang_usaha')
            ->where('proposals.id_proposal', $id)
            ->where('umkms.status_verifikasi', Umkm::STATUS_TERVERIFIKASI)
            ->first();

        abort_if(! $proposal, 404);

        $danaInvestor = $this->danaTersedia();

        if ($danaInvestor < $proposal->dana_dibutuhkan) {
            return redirect()->route('investor.proposal')
                ->with('error', 'Dana tersedia kamu belum cukup untuk proposal ini.');
        }

        if ($this->sudahMengajukan($id)) {
            return $this->redirectSudahMengajukan();
        }

        if (Proposal::findOrFail($id)->sudahMemilihInvestor()) {
            return $this->redirectSudahMemilihInvestor();
        }

        return view('investor.penawaran.create', compact('proposal', 'danaInvestor'));
    }

    public function store(Request $request, $id)
    {
        if ($tolak = $this->tolakJikaBelumTerverifikasi()) {
            return $tolak;
        }

        $proposal = Proposal::whereHas('umkm', fn ($q) => $q->terverifikasi())
            ->findOrFail($id);

        $danaInvestor = $this->danaTersedia();

        $request->validate([
            'jumlah_dana' => 'required|numeric|min:1|max:' . $danaInvestor,
            'persyaratan' => 'required|string|max:255',
        ], [
            'jumlah_dana.max' => 'Jumlah dana melebihi dana tersedia kamu.',
        ]);

        if ($this->sudahMengajukan($proposal->id_proposal)) {
            return $this->redirectSudahMengajukan();
        }

        if ($proposal->sudahMemilihInvestor()) {
            return $this->redirectSudahMemilihInvestor();
        }

        $penawaran = PenawaranPendanaan::create([
            'jumlah_dana'       => $request->jumlah_dana,
            'persyaratan'       => $request->persyaratan,
            'tanggal_penawaran' => now()->toDateString(),
            'id_proposal'       => $proposal->id_proposal,
            'id_investor'       => session('auth_id'),
            'status'            => 'menunggu',
        ]);

        $this->catatRiwayatPengajuan($penawaran, $proposal, $request->jumlah_dana);

        return redirect()->route('investor.penawaran.index')
            ->with('success', 'Penawaran berhasil diajukan.');
    }

    // Penawaran Saya
    public function index()
    {
        if ($tolak = $this->tolakJikaBukanInvestor()) {
            return $tolak;
        }

        $penawarans = PenawaranPendanaan::with([
            'proposal.umkm',
            'proposal.detailPekerjaan.subPekerjaan',
            'proposal.ratingUmkm',
        ])
            ->where('id_investor', session('auth_id'))
            ->orderByDesc('tanggal_penawaran')
            ->orderByDesc('id_penawaran')
            ->get();

        return view('investor.penawaran.index', compact('penawarans'));
    }

    // ------------------------------------------------------------------
    // Helper privat
    // ------------------------------------------------------------------

    private function tolakJikaBukanInvestor(): ?RedirectResponse
    {
        if (session('auth_role') === 'investor') {
            return null;
        }

        return redirect()->route('login.pilih');
    }

    private function tolakJikaBelumTerverifikasi(): ?RedirectResponse
    {
        if ($tolak = $this->tolakJikaBukanInvestor()) {
            return $tolak;
        }

        $status = DB::table('investors')
            ->where('id_investor', session('auth_id'))
            ->value('status_verifikasi');

        if ($status === 'Terverifikasi') {
            return null;
        }

        return redirect()->route('investor.proposal')
            ->with('error', 'Kamu baru bisa menawar setelah akunmu terverifikasi. Cek statusnya di Profil Investor.');
    }

    private function danaTersedia()
    {
        return DB::table('investors')
            ->where('id_investor', session('auth_id'))
            ->value('dana_tersedia');
    }

    private function sudahMengajukan($idProposal): bool
    {
        return PenawaranPendanaan::where('id_proposal', $idProposal)
            ->where('id_investor', session('auth_id'))
            ->exists();
    }

    private function redirectSudahMengajukan(): RedirectResponse
    {
        return redirect()->route('investor.penawaran.index')
            ->with('error', 'Kamu sudah mengajukan penawaran untuk proposal ini.');
    }

    private function redirectSudahMemilihInvestor(): RedirectResponse
    {
        return redirect()->route('investor.proposal')
            ->with('error', 'UMKM sudah memilih investor untuk proposal ini, jadi tidak bisa ditawar lagi.');
    }

    // SCRUM-19: catat ke riwayat aktivitas kolaborasi
    private function catatRiwayatPengajuan(PenawaranPendanaan $penawaran, Proposal $proposal, $jumlahDana): void
    {
        $namaInvestor = DB::table('investors')
            ->where('id_investor', session('auth_id'))
            ->value('nama_investor');

        RiwayatKolaborasi::catat(
            $penawaran,
            RiwayatKolaborasi::JENIS_DIAJUKAN,
            [
                'aktor_peran'    => 'investor',
                'aktor_nama'     => $namaInvestor,
                'keterangan'     => 'Mengajukan penawaran Rp ' . number_format((float) $jumlahDana, 0, ',', '.')
                    . ' untuk proposal "' . $proposal->judul . '".',
                'status_sesudah' => PenawaranPendanaan::STATUS_MENUNGGU,
            ]
        );
    }
}