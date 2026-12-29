<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\DetailPekerjaanProyek;
use App\Models\Inovasi;
use App\Models\SubPekerjaanProyek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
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

    /** Ambil sub-pekerjaan, dan tolak kalau bukan bagian dari proyek inovasi ini. */
    private function ambilSubPekerjaan(Inovasi $inovasi, $idSubPekerjaan): SubPekerjaanProyek
    {
        $sub = SubPekerjaanProyek::with('pekerjaan')->findOrFail($idSubPekerjaan);
        abort_unless((int) $sub->pekerjaan->id_proposal === (int) $inovasi->id_proposal, 403);

        return $sub;
    }

    /** Jawaban tombol centang kalau pengguna belum login: JSON untuk AJAX, selain itu ke halaman login. */
    private function tolakBelumLogin(Request $request): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['message' => 'Unauthorized'], 401)
            : redirect()->route('login.pilih');
    }

    /** Jawaban tombol centang kalau proyeknya tidak ada atau milik UMKM lain. */
    private function tolakProyekTidakAda(Request $request): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['message' => 'Not found'], 404)
            : redirect()->route('umkm.inovasi.index')->with('error', 'Proyek tidak ditemukan.');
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
            $pekerjaan = $inovasi->detailPekerjaan()->create([
                'nama_pekerjaan'   => trim($validated['nama_pekerjaan']),
                'jumlah_pekerjaan' => $jumlahPekerjaan,
                'status'           => 'belum_dikerjakan',
            ]);

            foreach ($subItems as $namaSub) {
                $pekerjaan->subPekerjaan()->create([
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
            $pekerjaan->tambahSubPekerjaan(trim($validated['nama_sub_pekerjaan']));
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
            return $this->tolakBelumLogin($request);
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return $this->tolakProyekTidakAda($request);
        }

        $sub = $this->ambilSubPekerjaan($inovasi, $idSubPekerjaan);

        DB::transaction(function () use ($request, $sub, $inovasi) {
            $sub->tandaiSelesai($request->has('is_selesai') ? $request->boolean('is_selesai') : null);
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        // SCRUM-19: catat progres ke riwayat aktivitas kolaborasi
        $inovasi->catatProgres($sub->keteranganProgres());

        if ($request->expectsJson()) {
            return response()->json(
                ['ok' => true, 'is_selesai' => $sub->is_selesai] + $inovasi->progresTerbaru($sub->pekerjaan)
            );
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
            return $this->tolakBelumLogin($request);
        }

        $inovasi = $this->ambilInovasiMilikUmkm((int) $id);
        if (! $inovasi || ! $inovasi->id_proposal) {
            return $this->tolakProyekTidakAda($request);
        }

        $pekerjaan = DetailPekerjaanProyek::with('subPekerjaan')
            ->where('id_pekerjaan', $idPekerjaan)
            ->where('id_proposal', $inovasi->id_proposal)
            ->firstOrFail();

        $targetSelesai = $request->has('selesai')
            ? $request->boolean('selesai')
            : ! $pekerjaan->sudahSelesai();

        DB::transaction(function () use ($pekerjaan, $targetSelesai, $inovasi) {
            $pekerjaan->tandaiSelesai($targetSelesai);
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        // SCRUM-19: catat progres ke riwayat aktivitas kolaborasi
        $inovasi->catatProgres(
            ($targetSelesai ? 'Menyelesaikan' : 'Membuka kembali') . ' pekerjaan "' . $pekerjaan->nama_pekerjaan . '".'
        );

        if ($request->expectsJson()) {
            return response()->json(['ok' => true] + $inovasi->progresTerbaru($pekerjaan));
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

        $sub = $this->ambilSubPekerjaan($inovasi, $idSubPekerjaan);

        DB::transaction(function () use ($sub, $inovasi) {
            $sub->pekerjaan->hapusSubPekerjaan($sub);
            $inovasi->sinkronkanStatusDariPekerjaan();
        });

        return redirect()->route('umkm.inovasi.checklist', $inovasi->id_inovasi)
            ->with('success', 'Sub pekerjaan berhasil dihapus.');
    }
}
