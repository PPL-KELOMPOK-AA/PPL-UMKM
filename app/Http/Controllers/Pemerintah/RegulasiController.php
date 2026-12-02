<?php

namespace App\Http\Controllers\Pemerintah;

use App\Http\Controllers\Controller;
use App\Models\Regulasi;
use Illuminate\Http\Request;

class RegulasiController extends Controller
{
    /**
     * Menampilkan daftar regulasi yang dikelola pemerintah.
     */
    public function index()
    {
        $regulasis = Regulasi::orderBy('tanggal_berlaku', 'desc')->get();
        $totalRegulasi = $regulasis->count();

        return view('pemerintah.regulasi.index', compact('regulasis', 'totalRegulasi'));
    }

    /**
     * Menampilkan form tambah regulasi baru.
     */
    public function create()
    {
        return view('pemerintah.regulasi.create');
    }

    /**
     * Menampilkan rincian detail regulasi.
     */
    public function show($id)
    {
        $regulasi = Regulasi::findOrFail($id);
        return view('pemerintah.regulasi.show', compact('regulasi'));
    }

    /**
     * Menyimpan data regulasi baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'jenis_regulasi'  => 'required|string|max:255',
            'deskripsi'       => 'required|string|max:255',
            'tanggal_berlaku' => 'required|date',
        ]);

        Regulasi::create([
            'judul'           => $request->judul,
            'jenis_regulasi'  => $request->jenis_regulasi,
            'deskripsi'       => $request->deskripsi,
            'tanggal_berlaku' => $request->tanggal_berlaku,
        ]);

        return redirect()->route('pemerintah.regulasi.index')
            ->with('success', 'Regulasi baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit regulasi.
     */
    public function edit($id)
    {
        $regulasi = Regulasi::findOrFail($id);

        return view('pemerintah.regulasi.edit', compact('regulasi'));
    }

    /**
     * Memperbarui data regulasi.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'jenis_regulasi'  => 'required|string|max:255',
            'deskripsi'       => 'required|string|max:255',
            'tanggal_berlaku' => 'required|date',
        ]);

        $regulasi = Regulasi::findOrFail($id);
        $regulasi->update([
            'judul'           => $request->judul,
            'jenis_regulasi'  => $request->jenis_regulasi,
            'deskripsi'       => $request->deskripsi,
            'tanggal_berlaku' => $request->tanggal_berlaku,
        ]);

        return redirect()->route('pemerintah.regulasi.index')
            ->with('success', 'Regulasi berhasil diperbarui.');
    }

    /**
     * Menghapus regulasi.
     */
        /**
     * Menghapus regulasi (hanya jika belum digunakan pada progres/kepatuhan proyek).
     */
    public function destroy($id)
    {
        $regulasi = Regulasi::findOrFail($id);

        if ($regulasi->infografisProgres()->exists()) {
            return redirect()->route('pemerintah.regulasi.index')
                ->with('error', 'Regulasi tidak dapat dihapus karena sudah digunakan pada proyek kolaborasi.');
        }

        $regulasi->delete();

        return redirect()->route('pemerintah.regulasi.index')
            ->with('success', 'Regulasi berhasil dihapus.');
    }
}