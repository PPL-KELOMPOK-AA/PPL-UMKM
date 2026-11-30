<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmkmCompareController extends Controller
{
    public function index()
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $umkms = DB::table('umkms')
            ->select(
                'id_UMKM',
                'nama_usaha',
                'bidang_usaha',
                'alamat',
                'status_verifikasi'
            )
            ->whereRaw('LOWER(TRIM(status_verifikasi)) = ?', ['terverifikasi'])
            ->orderBy('nama_usaha')
            ->get();

        return view('investor.umkm-compare.index', compact('umkms'));
    }

    public function compare(Request $request)
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $request->validate([
            'umkm_ids' => 'required|array|size:2',
            'umkm_ids.*' => 'required|integer|distinct',
        ]);

        $umkms = DB::table('umkms')
            ->whereIn('id_UMKM', $request->umkm_ids)
            ->whereRaw('LOWER(TRIM(status_verifikasi)) = ?', ['terverifikasi'])
            ->get();

        if ($umkms->count() !== 2) {
            return back()->withErrors([
                'umkm_ids' => 'Pilih tepat dua UMKM yang sudah terverifikasi.',
            ]);
        }

        $inovasis = DB::table('inovasis')
            ->whereIn('id_UMKM', $request->umkm_ids)
            ->get()
            ->groupBy('id_UMKM');

        return view('investor.umkm-compare.compare', compact(
            'umkms',
            'inovasis'
        ));
    }
}