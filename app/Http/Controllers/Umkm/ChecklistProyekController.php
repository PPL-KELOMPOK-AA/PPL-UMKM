<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\DetailPekerjaanProyek;
use App\Models\Inovasi;
use App\Models\RiwayatKolaborasi;
use App\Models\SubPekerjaanProyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChecklistProyekController extends Controller
{
    private const PESAN_PROYEK_TIDAK_DITEMUKAN = 'Proyek inovasi tidak ditemukan.';

    /**
     * Ambil inovasi milik UMKM yang terhubung ke proposal proyek.
     */
    private function ambilInovasiMilikUmkm(int $idInovasi): ?Inovasi
    {
        if (session('auth_role') !== 'umkm') {
            return null;
        }

        $idUmkm = (int) session('auth_id');
        Inovasi::sinkronkanProposalDisetujuiUntukUmkm($idUmkm);

        return Inovasi::with([
            'umkm',
            'proposal.umkm',
            'proposal.penawaranDisetujui.investor',
            'proposal.detailPekerjaan.subPekerjaan',
        ])
            ->where('id_inovasi', $idInovasi)
            ->where('id_UMKM', $idUmkm)
            ->first();
    }

    /**
     * Menampilkan halaman checklist program kerja untuk suatu inovasi proyek.
     */
    public function show($id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);

        if (! $inovasi) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', 'Inovasi tidak ditemukan.');
        }

        if (! $inovasi->id_proposal || ! $inovasi->proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', 'Checklist program hanya tersedia untuk proyek dari proposal yang telah disetujui pemerintah.');
        }

        $proposal = $inovasi->proposal;
        $pekerjaans = $proposal->detailPekerjaan;
        $ringkasan = $proposal->ringkasanProgresChecklist();

        return view('umkm.inovasi.checklist', compact(
            'inovasi',
            'proposal',
            'pekerjaans',
            'ringkasan'
        ));
    }

    /**
     * Menambahkan pekerjaan beserta sub-pekerjaannya pada checklist program.
     */
    public function storePekerjaan(Request $request, $id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);

        if (! $inovasi || ! $inovasi->id_proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_PROYEK_TIDAK_DITEMUKAN);
        }

        $validated = $request->validate([
            'nama_pekerjaan'   => ['required', 'string', 'max:255'],
            'jumlah_pekerjaan' => ['required', 'integer', 'min:1', 'max:50'],
            'sub_pekerjaan'    => ['nullable', 'array'],
            'sub_pekerjaan.*'  => ['nullable', 'string', 'max:255'],
        ], [
            'nama_pekerjaan.required'   => 'Nama pekerjaan wajib diisi.',
            'jumlah_pekerjaan.required' => 'Jumlah pekerjaan wajib diisi.',
            'jumlah_pekerjaan.min'      => 'Jumlah pekerjaan minimal 1.',
            'jumlah_pekerjaan.max'      => 'Jumlah pekerjaan maksimal 50 dalam sekali tambah.',
        ]);

        $subItems = collect($validated['sub_pekerjaan'] ?? [])
            ->map(fn ($item) => trim((string) $item))
            ->filter(fn ($item) => $item !== '')
            ->values();

        $jumlahPekerjaan = $subItems->isNotEmpty()
            ? max((int) $validated['jumlah_pekerjaan'], $subItems->count())
            : (int) $validated['jumlah_pekerjaan'];

        DB::transaction(function () use ($inovasi, $validated, $jumlahPekerjaan, $subItems) {
            $pekerjaan = DetailPekerjaanProyek::create([
                'id_proposal'      => $inovasi->id_proposal,
                'nama_pekerjaan'   => trim($validated['nama_pekerjaan']),
                'jumlah_pekerjaan' => $jumlahPekerjaan,
                'status'           => 'belum_dikerjakan',
            ]);

            foreach ($subItems as $namaSub) {
                SubPekerjaanProyek::create([
                    'id_pekerjaan'       => $pekerjaan->id_pekerjaan,
                    'nama_sub_pekerjaan' => $namaSub,
                    'is_selesai'         => false,
                ]);
            }

            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Pekerjaan dan checklist program berhasil ditambahkan. Infografis proyek telah diperbarui.');
    }

    /**
     * Menambahkan satu sub-pekerjaan baru ke pekerjaan yang sudah ada.
     */
    public function storeSubPekerjaan(Request $request, $id, $idPekerjaan)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_PROYEK_TIDAK_DITEMUKAN);
        }

        $pekerjaan = DetailPekerjaanProyek::where('id_pekerjaan', $idPekerjaan)
            ->where('id_proposal', $inovasi->id_proposal)
            ->firstOrFail();

        $validated = $request->validate([
            'nama_sub_pekerjaan' => ['required', 'string', 'max:255'],
        ], [
            'nama_sub_pekerjaan.required' => 'Nama sub pekerjaan wajib diisi.',
        ]);

        DB::transaction(function () use ($pekerjaan, $inovasi, $validated) {
            SubPekerjaanProyek::create([
                'id_pekerjaan'       => $pekerjaan->id_pekerjaan,
                'nama_sub_pekerjaan' => trim($validated['nama_sub_pekerjaan']),
                'is_selesai'         => false,
            ]);

            $pekerjaan->jumlah_pekerjaan = $pekerjaan->subPekerjaan()->count();
            $pekerjaan->save();
            $pekerjaan->sinkronkanStatusDariSubPekerjaan();
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Sub pekerjaan berhasil ditambahkan.');
    }

    /**
     * Centang / batal centang sub-pekerjaan dan langsung perbarui status & infografis.
     */
    public function toggleSubPekerjaan(Request $request, $id, $idSubPekerjaan)
    {
        if (session('auth_role') !== 'umkm') {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthorized'], 401)
                : redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Not found'], 404)
                : redirect()->route('umkm.inovasi.index')->with('error', 'Proyek tidak ditemukan.');
        }

        $sub = SubPekerjaanProyek::with('pekerjaan')->findOrFail($idSubPekerjaan);

        if ((int) $sub->pekerjaan->id_proposal !== (int) $inovasi->id_proposal) {
            abort(403);
        }

        DB::transaction(function () use ($request, $sub, $inovasi) {
            $sub->is_selesai = $request->has('is_selesai')
                ? $request->boolean('is_selesai')
                : ! $sub->is_selesai;
            $sub->save();

            $sub->pekerjaan->sinkronkanStatusDariSubPekerjaan();
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        // SCRUM-19: catat progres ke riwayat aktivitas kolaborasi
        RiwayatKolaborasi::catatProgres(
            (int) $inovasi->id_proposal,
            ($sub->is_selesai ? 'Menyelesaikan' : 'Membuka kembali') . ' sub pekerjaan "' . $sub->nama_sub_pekerjaan
                . '" pada pekerjaan "' . $sub->pekerjaan->nama_pekerjaan . '".',
            $inovasi->umkm->nama_usaha ?? null
        );

        if ($request->expectsJson()) {
            $proposal = $inovasi->proposal->fresh(['detailPekerjaan.subPekerjaan']);
            $pekerjaan = $sub->pekerjaan->fresh(['subPekerjaan']);

            return response()->json([
                'ok'               => true,
                'is_selesai'       => $sub->is_selesai,
                'pekerjaan_id'     => $pekerjaan->id_pekerjaan,
                'pekerjaan_status' => $pekerjaan->status,
                'pekerjaan_prog'   => $pekerjaan->ringkasanProgres(),
                'inovasi_status'   => $inovasi->fresh()->status,
                'ringkasan'        => $proposal->ringkasanProgresChecklist(),
            ]);
        }

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Checklist sub pekerjaan berhasil diperbarui.');
    }

    /**
     * Centang / batal centang seluruh pekerjaan utama beserta sub-pekerjaannya.
     */
    public function togglePekerjaan(Request $request, $id, $idPekerjaan)
    {
        if (session('auth_role') !== 'umkm') {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthorized'], 401)
                : redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Not found'], 404)
                : redirect()->route('umkm.inovasi.index')->with('error', 'Proyek tidak ditemukan.');
        }

        $pekerjaan = DetailPekerjaanProyek::with('subPekerjaan')
            ->where('id_pekerjaan', $idPekerjaan)
            ->where('id_proposal', $inovasi->id_proposal)
            ->firstOrFail();

        $targetSelesai = $request->has('selesai')
            ? $request->boolean('selesai')
            : ($pekerjaan->status !== 'selesai');

        DB::transaction(function () use ($pekerjaan, $targetSelesai, $inovasi) {
            if ($pekerjaan->subPekerjaan->isNotEmpty()) {
                SubPekerjaanProyek::where('id_pekerjaan', $pekerjaan->id_pekerjaan)
                    ->update(['is_selesai' => $targetSelesai]);
                $pekerjaan->sinkronkanStatusDariSubPekerjaan();
            } else {
                $pekerjaan->status = $targetSelesai ? 'selesai' : 'belum_dikerjakan';
                $pekerjaan->save();
            }

            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        // SCRUM-19: catat progres ke riwayat aktivitas kolaborasi
        RiwayatKolaborasi::catatProgres(
            (int) $inovasi->id_proposal,
            ($targetSelesai ? 'Menyelesaikan' : 'Membuka kembali') . ' pekerjaan "' . $pekerjaan->nama_pekerjaan . '".',
            $inovasi->umkm->nama_usaha ?? null
        );

        if ($request->expectsJson()) {
            $proposal = $inovasi->proposal->fresh(['detailPekerjaan.subPekerjaan']);
            $pekerjaanFresh = $pekerjaan->fresh(['subPekerjaan']);

            return response()->json([
                'ok'               => true,
                'pekerjaan_id'     => $pekerjaanFresh->id_pekerjaan,
                'pekerjaan_status' => $pekerjaanFresh->status,
                'pekerjaan_prog'   => $pekerjaanFresh->ringkasanProgres(),
                'inovasi_status'   => $inovasi->fresh()->status,
                'ringkasan'        => $proposal->ringkasanProgresChecklist(),
            ]);
        }

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Status pekerjaan berhasil diperbarui.');
    }

    /**
     * Menghapus pekerjaan beserta sub-pekerjaannya.
     */
    public function destroyPekerjaan($id, $idPekerjaan)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_PROYEK_TIDAK_DITEMUKAN);
        }

        $pekerjaan = DetailPekerjaanProyek::where('id_pekerjaan', $idPekerjaan)
            ->where('id_proposal', $inovasi->id_proposal)
            ->firstOrFail();

        DB::transaction(function () use ($pekerjaan, $inovasi) {
            $pekerjaan->delete();
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Pekerjaan berhasil dihapus dari checklist program.');
    }

    /**
     * Menghapus satu sub-pekerjaan.
     */
    public function destroySubPekerjaan($id, $idSubPekerjaan)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return redirect()->route('umkm.inovasi.index')
                ->with('error', self::PESAN_PROYEK_TIDAK_DITEMUKAN);
        }

        $sub = SubPekerjaanProyek::with('pekerjaan')->findOrFail($idSubPekerjaan);
        if ((int) $sub->pekerjaan->id_proposal !== (int) $inovasi->id_proposal) {
            abort(403);
        }

        DB::transaction(function () use ($sub, $inovasi) {
            $pekerjaan = $sub->pekerjaan;
            $sub->delete();

            $sisa = $pekerjaan->subPekerjaan()->count();
            if ($sisa > 0) {
                $pekerjaan->jumlah_pekerjaan = $sisa;
                $pekerjaan->save();
                $pekerjaan->sinkronkanStatusDariSubPekerjaan();
            } else {
                $pekerjaan->status = 'belum_dikerjakan';
                $pekerjaan->save();
            }

            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Sub pekerjaan berhasil dihapus.');
    }
}
