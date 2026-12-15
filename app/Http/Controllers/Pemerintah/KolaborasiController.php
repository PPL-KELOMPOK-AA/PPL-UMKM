<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use App\Models\KerjaSamaPendanaan;
use App\Models\PenawaranPendanaan;
use App\Models\Regulasi;
use App\Models\RiwayatKolaborasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * SCRUM-18 & SCRUM-22: memantau daftar kolaborasi serta meninjau kesesuaian/kepatuhan kolaborasi UMKM - investor.
 */
class KolaborasiController extends Controller
{
    public function index(Request $request)
    {
        $ringkasan = PenawaranPendanaan::ringkasanPerStatus();
        $statusValid = array_keys(PenawaranPendanaan::statusMeta());

        // Filter status: nilai tak dikenal diabaikan (tampilkan semua)
        $filter = in_array($request->query('status'), $statusValid, true) ? $request->query('status') : null;
        $cari = trim((string) $request->query('q'));

        $query = PenawaranPendanaan::with(['proposal.umkm', 'investor'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id_penawaran');

        if ($filter) {
            $query->where('status', $filter);
        }

        if ($cari !== '') {
            $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $cari) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereHas('proposal', fn ($p) => $p->where('judul', 'like', $like))
                  ->orWhereHas('proposal.umkm', fn ($u) => $u->where('nama_usaha', 'like', $like))
                  ->orWhereHas('investor', fn ($i) => $i->where('nama_investor', 'like', $like));
            });
        }

        $penawarans = $query->paginate(10)->withQueryString();

        return view('pemerintah.kolaborasi.index', [
            'penawarans' => $penawarans,
            'ringkasan'  => $ringkasan,
            'totalSemua' => array_sum(array_column($ringkasan, 'jumlah')),
            'statusMeta' => PenawaranPendanaan::statusMeta(),
            'filter'     => $filter,
            'cari'       => $cari,
        ]);
    }

    /**
     * Menampilkan halaman detail penawaran kolaborasi dan checklist regulasi (SCRUM-22 / FR-16).
     */
    public function show($id)
    {
        $penawaran = PenawaranPendanaan::with(['proposal.umkm', 'investor'])->findOrFail($id);
        $regulasis = Regulasi::orderBy('tanggal_berlaku', 'desc')->get();

        // SCRUM-19: linimasa aktivitas untuk kolaborasi ini (terlama -> terbaru)
        $riwayat = RiwayatKolaborasi::where('id_penawaran', $penawaran->id_penawaran)
            ->orderBy('created_at')
            ->orderBy('id_riwayat')
            ->get();

        return view('pemerintah.kolaborasi.show', compact('penawaran', 'regulasis', 'riwayat'));
    }

    /**
     * Memproses keputusan tinjauan kesesuaian & kepatuhan kolaborasi oleh pemerintah.
     */
    public function tinjau(Request $request, $id)
    {
        $penawaran = PenawaranPendanaan::with('proposal')->findOrFail($id);

        $request->validate([
            'status' => [
                'required',
                Rule::in([
                    PenawaranPendanaan::STATUS_DISETUJUI,
                    PenawaranPendanaan::STATUS_REVISI,
                    PenawaranPendanaan::STATUS_DITOLAK,
                ]),
            ],
            'catatan_pemerintah' => [
                Rule::requiredIf(in_array($request->status, [
                    PenawaranPendanaan::STATUS_REVISI,
                    PenawaranPendanaan::STATUS_DITOLAK,
                ], true)),
                'nullable',
                'string',
                'max:1000',
            ],
            'regulasi_terpenuhi'   => ['nullable', 'array'],
            'regulasi_terpenuhi.*' => ['integer', 'exists:regulasis,id_regulasi'],
        ], [
            'catatan_pemerintah.required' => 'Catatan atau alasan wajib diisi apabila status Revisi atau Ditolak.',
        ]);

        $statusSebelum = $penawaran->status;

        $penawaran->status = $request->status;
        $penawaran->catatan_pemerintah = $request->catatan_pemerintah;
        $penawaran->regulasi_terpenuhi = array_values(
            array_map('intval', $request->input('regulasi_terpenuhi', []))
        );
        $penawaran->ditinjau_pada = now();
        $penawaran->ditinjau_oleh = session('auth_username');
        $penawaran->save();

        // SCRUM-19: catat keputusan tinjauan ke riwayat aktivitas kolaborasi
        RiwayatKolaborasi::catat(
            $penawaran,
            match ($request->status) {
                PenawaranPendanaan::STATUS_DISETUJUI => RiwayatKolaborasi::JENIS_DISETUJUI,
                PenawaranPendanaan::STATUS_REVISI    => RiwayatKolaborasi::JENIS_REVISI,
                default                              => RiwayatKolaborasi::JENIS_DITOLAK,
            },
            'pemerintah',
            session('auth_username'),
            $request->catatan_pemerintah ?: 'Kolaborasi dinyatakan patuh terhadap regulasi dan disetujui.',
            $statusSebelum,
            $request->status
        );

        // Jika disetujui (Patuh), catat ke kerja_sama_pendanaans dan masukkan identitas proyek ke Inovasi Saya milik UMKM
        if ($request->status === PenawaranPendanaan::STATUS_DISETUJUI && $penawaran->proposal) {
            KerjaSamaPendanaan::firstOrCreate(
                [
                    'id_investor' => $penawaran->id_investor,
                    'id_UMKM'     => $penawaran->proposal->id_UMKM,
                ],
                [
                    'dana_disepakati' => $penawaran->jumlah_dana,
                    'tanggal_mulai'   => now()->toDateString(),
                    'tanggal_selesai' => now()->addMonths(6)->toDateString(),
                ]
            );

            Inovasi::buatDariProposalDisetujui($penawaran->proposal);
        }

        $pesan = match ($request->status) {
            PenawaranPendanaan::STATUS_DISETUJUI => 'Kolaborasi dinyatakan Patuh dan Disetujui untuk berjalan.',
            PenawaranPendanaan::STATUS_REVISI    => 'Kolaborasi dikembalikan dengan status Perlu Revisi.',
            default                              => 'Kolaborasi ditolak karena belum memenuhi ketentuan.',
        };

        return redirect()->route('pemerintah.kolaborasi.index')
            ->with('success', $pesan);
    }
}