<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\PenawaranPendanaan;
use App\Models\Proposal;
use App\Models\RatingUmkm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InfografisController extends Controller
{
    private const ACCESS_DENIED_MESSAGE = 'Anda tidak memiliki akses ke halaman ini.';

    /**
     * Menampilkan daftar infografis seluruh proyek yang sedang berjalan milik investor (view-only).
     */
    private function queryProposalInvestor(int $idInvestor): Builder
    {
        return Proposal::with([
            'umkm',
            'penawaranDisetujui.investor',
            'detailPekerjaan.subPekerjaan',
            'ratingUmkm',
        ])->whereHas('penawaran', function ($query) use ($idInvestor) {
            $query->where('id_investor', $idInvestor)
                ->where('status', PenawaranPendanaan::STATUS_DISETUJUI);
        });
    }

    public function index()
    {
        if (! session()->has('auth_role')) {
            return redirect()->route('login.pilih');
        }

        if (session('auth_role') !== 'investor') {
            abort(403, self::ACCESS_DENIED_MESSAGE);
        }

        $idInvestor = (int) session('auth_id');

        $proposals = $this->queryProposalInvestor($idInvestor)
            ->orderByDesc('created_at')
            ->get();

        return view('investor.infografis.index', compact('proposals'));
    }

    /**
     * Menampilkan infografis progres untuk satu proyek tertentu milik investor (view-only).
     */
    public function show($id)
    {
        if (! session()->has('auth_role')) {
            return redirect()->route('login.pilih');
        }

        if (session('auth_role') !== 'investor') {
            abort(403, self::ACCESS_DENIED_MESSAGE);
        }

        $idInvestor = (int) session('auth_id');

        $proposal = $this->queryProposalInvestor($idInvestor)
            ->where('id_proposal', $id)
            ->firstOrFail();

        return view('investor.infografis.show', compact('proposal'));
    }

    /**
     * Menyimpan rating dan deskripsi singkat (opsional) dari investor setelah proyek 100%.
     */
    public function storeRating(Request $request, $id)
    {
        if (! session()->has('auth_role')) {
            return redirect()->route('login.pilih');
        }

        if (session('auth_role') !== 'investor') {
            abort(403, self::ACCESS_DENIED_MESSAGE);
        }

        $idInvestor = (int) session('auth_id');

        $proposal = $this->queryProposalInvestor($idInvestor)
            ->where('id_proposal', $id)
            ->firstOrFail();

        if (! $proposal->sudahSelesaiSeratusPersen()) {
            return redirect()
                ->route('investor.infografis.show', $proposal->id_proposal)
                ->with('error', 'Rating hanya dapat diberikan setelah seluruh pekerjaan proyek selesai (100%).');
        }

        if ($proposal->ratingUmkm) {
            return redirect()
                ->route('investor.infografis.show', $proposal->id_proposal)
                ->with('error', 'Kamu sudah memberikan rating untuk proyek UMKM ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ulasan' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang terlebih dahulu (1 sampai 5).',
            'rating.integer'  => 'Rating harus berupa angka 1 sampai 5.',
            'rating.min'      => 'Rating minimal adalah 1 bintang.',
            'rating.max'      => 'Rating maksimal adalah 5 bintang.',
            'ulasan.max'      => 'Deskripsi singkat maksimal 500 karakter.',
        ]);

        RatingUmkm::create([
            'id_proposal' => $proposal->id_proposal,
            'id_investor' => $idInvestor,
            'id_UMKM'     => $proposal->id_UMKM,
            'rating'      => (int) $validated['rating'],
            'ulasan'      => isset($validated['ulasan']) && trim($validated['ulasan']) !== ''
                ? trim($validated['ulasan'])
                : null,
        ]);

        return redirect()
            ->route('investor.infografis.show', $proposal->id_proposal)
            ->with('success', 'Terima kasih! Rating dan ulasan untuk UMKM berhasil disimpan.');
    }
}