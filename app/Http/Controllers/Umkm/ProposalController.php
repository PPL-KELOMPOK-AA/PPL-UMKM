<?php

namespace App\Http\Controllers\Umkm;
use App\Models\PenawaranPendanaan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Proposal;
use App\Models\RiwayatKolaborasi;


class ProposalController extends Controller
{
    private const PESAN_VALIDASI = [
        'file_proposal.required' => 'Dokumen proposal wajib diunggah.',
        'file_proposal.file'     => 'Berkas yang diunggah tidak valid.',
        'file_proposal.mimes'    => 'Format dokumen harus berupa berkas PDF (.pdf) atau Word (.docx).',
        'file_proposal.max'      => 'Ukuran dokumen proposal melebihi batas maksimal 10 MB. Berkas ditolak.',
        'judul.required'         => 'Judul proyek inovasi wajib diisi.',
        'deskripsi_inovasi.required' => 'Deskripsi inovasi wajib diisi.',
        'dana_dibutuhkan.required'   => 'Target dana yang dibutuhkan wajib diisi.',
        'dana_dibutuhkan.min'        => 'Target dana minimal adalah Rp 1.000.',
    ];

    public function create()
    {
        return view('umkm.proposal.create');
    }

    public function ajukanProposal(Request $request)
    {
        $request->validate([
            'judul'             => 'required|string|max:255',
            'deskripsi_inovasi' => 'required|string',
            'dana_dibutuhkan'   => 'required|numeric|min:1000',
            'file_proposal'     => 'required|file|mimes:pdf,docx|max:10240', // Maksimal file 10MB
        ], self::PESAN_VALIDASI);

        $filePath = $this->simpanFile($request, 'file_proposal', 'proposals');

        Proposal::create([
            'id_UMKM'           => session('auth_id'),
            'judul'             => $request->judul,
            'deskripsi_inovasi' => $request->deskripsi_inovasi,
            'dana_dibutuhkan'   => $request->dana_dibutuhkan,
            'tanggal_pengajuan' => now()->toDateString(),
            'file_proposal'     => $filePath,
        ]);

        return redirect()->back()->with('success', 'Proposal proyek berhasil diajukan!');
    }

    public function revisi($id)
    {
        $penawaran = $this->penawaranPerluRevisi($id);

        if (! $penawaran) {
            return $this->revisiTidakTersedia();
        }

        return view('umkm.proposal.create', [
            'proposal' => $penawaran->proposal,
            'penawaran' => $penawaran,
        ]);
    }

    public function kirimRevisi(Request $request, $id)
    {
        $penawaran = $this->penawaranPerluRevisi($id);

        if (! $penawaran) {
            return $this->revisiTidakTersedia();
        }

        $request->validate([
            'judul'             => 'required|string|max:255',
            'deskripsi_inovasi' => 'required|string',
            'file_proposal'     => 'nullable|file|mimes:pdf,docx|max:10240',
        ], self::PESAN_VALIDASI);

        $proposal = $penawaran->proposal;
        $proposal->fill($request->only('judul', 'deskripsi_inovasi'));

        if ($request->hasFile('file_proposal')) {
            $proposal->file_proposal = $this->simpanFile($request, 'file_proposal', 'proposals');
        }

        if ($proposal->isClean()) {
            return back()->withErrors(['revisi' => 'Belum ada yang kamu ubah. Perbaiki dulu sesuai catatan pemerintah.']);
        }

        $this->simpanRevisi($proposal, $penawaran);

        return redirect()->route('umkm.inovasi.index')
            ->with('success', 'Perbaikan terkirim. Pemerintah akan meninjau penawaran ini lagi.');
    }

    private function simpanRevisi(Proposal $proposal, PenawaranPendanaan $penawaran)
    {
        $namaKolom = [
            'judul' => 'judul',
            'deskripsi_inovasi' => 'deskripsi inovasi',
            'file_proposal' => 'dokumen proposal',
        ];
        $yangDiubah = array_intersect_key($namaKolom, $proposal->getDirty());

        DB::transaction(function () use ($proposal, $penawaran) {
            $proposal->save();
            $penawaran->update(['status' => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH]);
        });

        RiwayatKolaborasi::catat($penawaran, RiwayatKolaborasi::JENIS_PERBAIKAN, [
            'aktor_peran'    => 'umkm',
            'aktor_nama'     => $proposal->umkm->nama_usaha,
            'keterangan'     => 'Memperbaiki ' . implode(', ', $yangDiubah) . '.',
            'status_sebelum' => PenawaranPendanaan::STATUS_REVISI,
            'status_sesudah' => PenawaranPendanaan::STATUS_MENUNGGU_PEMERINTAH,
        ]);
    }

    private function penawaranPerluRevisi($idProposal)
    {
        return PenawaranPendanaan::with(['proposal.umkm', 'investor'])
            ->where('id_proposal', $idProposal)
            ->where('status', PenawaranPendanaan::STATUS_REVISI)
            ->whereHas('proposal', fn ($query) => $query->where('id_UMKM', (int) session('auth_id')))
            ->first();
    }

    private function revisiTidakTersedia()
    {
        return redirect()->route('umkm.inovasi.index')
            ->with('error', 'Penawaran untuk proposal ini tidak sedang diminta revisi.');
    }

    public function riwayat()
    {
        $idUmkm = (int) session('auth_id');
        $status = request()->query('status');

        $statusDiizinkan = [
            'disetujui' => PenawaranPendanaan::STATUS_DISETUJUI,
            'ditolak' => PenawaranPendanaan::STATUS_DITOLAK,
        ];

        $query = Proposal::with([
            'penawaran' => function ($query) use ($status, $statusDiizinkan) {
                $query->with('investor')
                    ->whereIn('status', array_values($statusDiizinkan));

                if (isset($statusDiizinkan[$status])) {
                    $query->where('status', $statusDiizinkan[$status]);
                }
            },
        ])
            ->where('id_UMKM', $idUmkm)
            ->whereHas('penawaran', function ($query) use ($status, $statusDiizinkan) {
                $query->whereIn('status', array_values($statusDiizinkan));

                if (isset($statusDiizinkan[$status])) {
                    $query->where('status', $statusDiizinkan[$status]);
                }
            });

        $riwayatProposal = $query
            ->orderByDesc('tanggal_pengajuan')
            ->get();

        return view('umkm.riwayat.index', compact('riwayatProposal', 'status'));
        
    }
    
    public function showRiwayat($id)
    {
        $statusFinal = [
            PenawaranPendanaan::STATUS_DISETUJUI,
            PenawaranPendanaan::STATUS_DITOLAK,
        ];

        $proposal = Proposal::with([
            'penawaran' => function ($query) use ($statusFinal) {
                $query->with('investor')
                    ->whereIn('status', $statusFinal);
            },
        ])
            ->where('id_UMKM', (int) session('auth_id'))
            ->whereHas('penawaran', function ($query) use ($statusFinal) {
                $query->whereIn('status', $statusFinal);
            })
            ->findOrFail($id);

        return view('umkm.riwayat.show', compact('proposal'));
    }
}
