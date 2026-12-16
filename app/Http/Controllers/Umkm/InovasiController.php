<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InovasiController extends Controller
{
    private const PESAN_INOVASI_TIDAK_DITEMUKAN = 'Inovasi tidak ditemukan.';

    public function create()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = DB::table('umkms')
            ->where('id_UMKM', session('auth_id'))
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        return view('umkm.inovasi.create', compact('umkm'));
    }

    public function store(Request $request)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = DB::table('umkms')
            ->where('id_UMKM', session('auth_id'))
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:Selesai,Berjalan,Rencana',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.image' => 'File gambar harus berupa gambar yang valid.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP. GIF tidak diperbolehkan.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('inovasi', 'public');
        }

        DB::table('inovasis')->insert([
            'id_UMKM' => session('auth_id'),
            'nama_inovasi' => $request->nama_inovasi,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'gambar' => $gambar,
        ]);

        return redirect()->route('umkm.inovasi.index')
            ->with('success', 'Inovasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = session('auth_id');

        $umkm = DB::table('umkms')
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        $inovasi = DB::table('inovasis')
            ->where('id_inovasi', $id)
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (!$inovasi) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_INOVASI_TIDAK_DITEMUKAN);
        }

        return view('umkm.inovasi.edit', compact('umkm', 'inovasi'));
    }

    public function update(Request $request, $id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = session('auth_id');

        $inovasi = DB::table('inovasis')
            ->where('id_inovasi', $id)
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (!$inovasi) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_INOVASI_TIDAK_DITEMUKAN);
        }

        $request->validate([
            'nama_inovasi' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:Selesai,Berjalan,Rencana',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.image' => 'File gambar harus berupa gambar yang valid.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP. GIF tidak diperbolehkan.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        // Pertahankan gambar lama jika tidak ada gambar baru
        $gambar = $inovasi->gambar;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('inovasi', 'public');
        }

        DB::table('inovasis')
            ->where('id_inovasi', $id)
            ->where('id_UMKM', $idUmkm)
            ->update([
                'nama_inovasi' => $request->nama_inovasi,
                'kategori' => $request->kategori,
                'deskripsi' => $request->deskripsi,
                'status' => $request->status,
                'gambar' => $gambar,
            ]);

        return redirect()->route('umkm.inovasi.index')
            ->with('success', 'Inovasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = session('auth_id');

        $inovasi = DB::table('inovasis')
            ->where('id_inovasi', $id)
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (!$inovasi) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_INOVASI_TIDAK_DITEMUKAN);
        }

        DB::table('inovasis')
            ->where('id_inovasi', $id)
            ->where('id_UMKM', $idUmkm)
            ->delete();

        return redirect()->route('umkm.inovasi.index')
            ->with('success', 'Inovasi berhasil dihapus.');
    }

    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $idUmkm = (int) session('auth_id');

        $umkm = DB::table('umkms')
            ->where('id_UMKM', $idUmkm)
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        // Sinkronkan proposal yang telah disetujui pemerintah
        Inovasi::sinkronkanProposalDisetujuiUntukUmkm($idUmkm);

        $inovasis = Inovasi::with([
            'proposal.penawaranDisetujui.investor',
            'proposal.detailPekerjaan.subPekerjaan',
        ])
            ->where('id_UMKM', $idUmkm)
            ->orderByDesc('id_inovasi')
            ->get();

        $proposals = DB::table('proposals')
            ->where('proposals.id_UMKM', $idUmkm)
            ->select('proposals.*')
            ->selectSub(function ($query) {
                $query->from('penawaran_pendanaans')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'penawaran_pendanaans.id_proposal',
                        'proposals.id_proposal'
                    );
            }, 'jumlah_penawaran')
            ->get();

        $penawarans = DB::table('penawaran_pendanaans')
            ->join(
                'investors',
                'penawaran_pendanaans.id_investor',
                '=',
                'investors.id_investor'
            )
            ->join(
                'proposals',
                'penawaran_pendanaans.id_proposal',
                '=',
                'proposals.id_proposal'
            )
            ->where('proposals.id_UMKM', $idUmkm)
            ->select(
                'penawaran_pendanaans.*',
                'investors.nama_investor'
            )
            ->orderBy('penawaran_pendanaans.tanggal_penawaran', 'desc')
            ->get()
            ->groupBy('id_proposal');

        return view('umkm.inovasi.index', compact(
            'umkm',
            'inovasis',
            'proposals',
            'penawarans'
        ));
    }
}
