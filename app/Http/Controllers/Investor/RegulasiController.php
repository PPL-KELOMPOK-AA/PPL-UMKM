<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Regulasi;

class RegulasiController extends Controller
{
    /**
     * Menampilkan daftar regulasi dan ketentuan pendanaan bagi investor.
     */
    public function index()
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $regulasis = Regulasi::orderBy('tanggal_berlaku', 'desc')->get();
        return view('investor.regulasi.index', compact('regulasis'));
    }

    /**
     * Menampilkan rincian detail satu regulasi.
     */
    public function show($id)
    {
        if (session('auth_role') !== 'investor') {
            return redirect()->route('login.pilih');
        }

        $regulasi = Regulasi::findOrFail($id);
        return view('investor.regulasi.show', compact('regulasi'));
    }
}