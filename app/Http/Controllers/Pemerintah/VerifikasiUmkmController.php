<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VerifikasiUmkmController extends Controller
{
    /**
     * Daftar UMKM beserta ringkasan status verifikasi (FR-13).
     */
    public function index()
    {
        $umkms = Umkm::withCount('proposals')
            ->orderBy('id_UMKM', 'desc')
            ->get();

        $totalUmkm = $umkms->count();
        $terverifikasiCount = $umkms->where('status_verifikasi', Umkm::STATUS_TERVERIFIKASI)->count();
        $ditolakCount = $umkms->where('status_verifikasi', Umkm::STATUS_DITOLAK)->count();
        $menungguCount = $totalUmkm - $terverifikasiCount - $ditolakCount;

        return view('pemerintah.verifikasi.umkm_index', compact(
            'umkms',
            'totalUmkm',
            'menungguCount',
            'terverifikasiCount',
            'ditolakCount'
        ));
    }

    /**
     * Detail profil & legalitas (NIB) UMKM untuk ditinjau.
     */
    public function show($id)
    {
        $umkm = Umkm::withCount('proposals')->findOrFail($id);

        return view('pemerintah.verifikasi.umkm_show', compact('umkm'));
    }

    /**
     * Setujui / tolak / kembalikan status verifikasi UMKM.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => [
                'required',
                Rule::in([
                    Umkm::STATUS_TERVERIFIKASI,
                    Umkm::STATUS_DITOLAK,
                    Umkm::STATUS_MENUNGGU,
                ]),
            ],
        ]);

        $umkm = Umkm::findOrFail($id);
        $umkm->status_verifikasi = $request->status_verifikasi;
        $umkm->save();

        $pesan = match ($request->status_verifikasi) {
            Umkm::STATUS_TERVERIFIKASI => 'Profil UMKM "' . $umkm->nama_usaha . '" berhasil disetujui (Terverifikasi).',
            Umkm::STATUS_DITOLAK => 'Profil UMKM "' . $umkm->nama_usaha . '" telah ditolak.',
            default => 'Status verifikasi UMKM "' . $umkm->nama_usaha . '" dikembalikan ke Menunggu Verifikasi.',
        };

        return redirect()->route('pemerintah.umkm.index')
            ->with('success', $pesan);
    }
}
