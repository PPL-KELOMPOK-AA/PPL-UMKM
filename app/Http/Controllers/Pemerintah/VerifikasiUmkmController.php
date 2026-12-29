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
     * Bisa difilter lewat ?status=menunggu|terverifikasi|ditolak
     */
    public function index(Request $request)
    {
        $semua = Umkm::withCount('proposals')
            ->orderBy('id_UMKM', 'desc')
            ->get();

        $totalUmkm = $semua->count();
        $terverifikasiCount = $semua->where('status_verifikasi', Umkm::STATUS_TERVERIFIKASI)->count();
        $ditolakCount = $semua->where('status_verifikasi', Umkm::STATUS_DITOLAK)->count();
        $menungguCount = $totalUmkm - $terverifikasiCount - $ditolakCount;

        $filter = $request->query('status');
        $umkms = (match ($filter) {
            'terverifikasi' => $semua->where('status_verifikasi', Umkm::STATUS_TERVERIFIKASI),
            'ditolak'       => $semua->where('status_verifikasi', Umkm::STATUS_DITOLAK),
            'menunggu'      => $semua->reject(fn ($u) => in_array($u->status_verifikasi, [
                Umkm::STATUS_TERVERIFIKASI,
                Umkm::STATUS_DITOLAK,
            ])),
            default         => $semua,
        })->values();

        return view('pemerintah.verifikasi.umkm_index', compact(
            'umkms',
            'filter',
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

        // Bantuan pemeriksaan legalitas bagi petugas pemerintah
        $nibFormatValid = $umkm->nibFormatValid();
        $nibKembar = $umkm->jumlahNibKembar();

        return view('pemerintah.verifikasi.umkm_show', compact('umkm', 'nibFormatValid', 'nibKembar'));
    }

    /**
     * Setujui / tolak / kembalikan status verifikasi UMKM.
     * Penolakan wajib disertai alasan agar UMKM tahu apa yang harus diperbaiki.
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
            'catatan_verifikasi' => [
                Rule::requiredIf($request->status_verifikasi === Umkm::STATUS_DITOLAK),
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'catatan_verifikasi.required' => 'Alasan penolakan wajib diisi agar UMKM dapat memperbaiki datanya.',
        ]);

        $umkm = Umkm::findOrFail($id);
        $status = $request->status_verifikasi;

        if ($status === Umkm::STATUS_TERVERIFIKASI && $this->nibBermasalah($umkm)) {
            return back()
                ->withInput()
                ->withErrors(['status_verifikasi' => 'Belum bisa disetujui. NIB harus 13 digit angka dan tidak dipakai UMKM lain.']);
        }

        $umkm->status_verifikasi = $status;
        $umkm->catatan_verifikasi = $status === Umkm::STATUS_DITOLAK ? $request->catatan_verifikasi : null;
        // Jejak audit hanya relevan bila ada keputusan final
        $umkm->tanggal_verifikasi = $status === Umkm::STATUS_MENUNGGU ? null : now();
        $umkm->diverifikasi_oleh = $status === Umkm::STATUS_MENUNGGU ? null : session('auth_username');
        $umkm->save();

        $pesan = match ($status) {
            Umkm::STATUS_TERVERIFIKASI => 'Profil UMKM "' . $umkm->nama_usaha . '" berhasil disetujui (Terverifikasi).',
            Umkm::STATUS_DITOLAK => 'Profil UMKM "' . $umkm->nama_usaha . '" telah ditolak.',
            default => 'Status verifikasi UMKM "' . $umkm->nama_usaha . '" dikembalikan ke Menunggu Verifikasi.',
        };

        return redirect()->route('pemerintah.umkm.index')
            ->with('success', $pesan);
    }

    private function nibBermasalah(Umkm $umkm): bool
    {
        return ! $umkm->nibFormatValid() || $umkm->jumlahNibKembar() > 0;
    }
}
