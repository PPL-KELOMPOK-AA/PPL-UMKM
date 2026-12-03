<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Regulasi;

class RegulasiController extends Controller
{
    /**
     * Menampilkan daftar regulasi dan ketentuan usaha untuk UMKM.
     */
    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $regulasis = Regulasi::orderBy('tanggal_berlaku', 'desc')->get();
        return view('umkm.regulasi.index', compact('regulasis'));
    }

    /**
     * Menampilkan rincian detail satu regulasi.
     */
    public function show($id)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $regulasi = Regulasi::findOrFail($id);
        return view('umkm.regulasi.show', compact('regulasi'));
    }
}