<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class ProfilController extends Controller
{
    // Menampilkan profil UMKM
    public function index()
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = DB::table('umkms')
            ->where('id_UMKM', session('auth_id'))
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        return view('umkm.profil', compact('umkm'));
    }

    // Form edit sekarang menyatu di halaman profil
    public function edit()
    {
        return redirect()->route('umkm.profil');
    }

    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = DB::table('umkms')
            ->where('id_UMKM', session('auth_id'))
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        $validated = $request->validate([
            // Username diubah lewat updateAkun, jadi di form ini boleh tidak dikirim
            'username' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('umkms', 'username')
                    ->ignore($umkm->id_UMKM, 'id_UMKM'),
            ],
            'nama_usaha' => 'required|string|max:255',
            // Format 13 digit hanya dicek bila NIB diubah: data lama (mis. NIB 9 digit)
            // tidak boleh membuat UMKM gagal menyimpan profil bila NIB-nya tidak disentuh.
            'NIB' => [
                'required',
                'string',
                'max:255',
                Rule::when($request->input('NIB') !== $umkm->NIB, [
                    'digits:13',
                    Rule::unique('umkms', 'NIB')->ignore($umkm->id_UMKM, 'id_UMKM'),
                ]),
            ],
            'bidang_usaha' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ], [
            'NIB.digits' => 'NIB harus terdiri dari 13 digit angka.',
            'NIB.unique' => 'NIB ini sudah terdaftar pada UMKM lain.',
        ]);

        $data = [
            'username' => $validated['username'] ?? $umkm->username,
            'nama_usaha' => $validated['nama_usaha'],
            'NIB' => $validated['NIB'],
            'bidang_usaha' => $validated['bidang_usaha'],
            'alamat' => $validated['alamat'],
            'updated_at' => now(),
        ];

        // PKS-18: data legalitas berubah (atau UMKM yang ditolak memperbaiki datanya)
        // => status kembali "Menunggu Verifikasi" agar ditinjau ulang oleh pemerintah.
        $dataLegalitasBerubah = $umkm->nama_usaha !== $validated['nama_usaha']
            || $umkm->NIB !== $validated['NIB']
            || $umkm->bidang_usaha !== $validated['bidang_usaha']
            || $umkm->alamat !== $validated['alamat'];

        $diajukanUlang = $umkm->status_verifikasi !== Umkm::STATUS_MENUNGGU
            && ($umkm->status_verifikasi === Umkm::STATUS_DITOLAK || $dataLegalitasBerubah);

        if ($diajukanUlang) {
            $data['status_verifikasi'] = Umkm::STATUS_MENUNGGU;
            $data['catatan_verifikasi'] = null;
            $data['tanggal_verifikasi'] = null;
            $data['diverifikasi_oleh'] = null;
        }

        DB::table('umkms')
            ->where('id_UMKM', $umkm->id_UMKM)
            ->update($data);

        return redirect()
            ->route('umkm.profil')
            ->with('success', $diajukanUlang
                ? 'Profil diperbarui dan diajukan ulang untuk verifikasi pemerintah.'
                : 'Profil berhasil diperbarui!');
    }

    // Menyimpan username dan password
    public function updateAkun(Request $request)
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = DB::table('umkms')
            ->where('id_UMKM', session('auth_id'))
            ->first();

        if (!$umkm) {
            return redirect()->route('login.pilih');
        }

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('umkms', 'username')
                    ->ignore($umkm->id_UMKM, 'id_UMKM'),
            ],
            'password_lama' => ['required', 'string'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'username.unique' => 'Username ini sudah dipakai.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        if (!Hash::check($validated['password_lama'], $umkm->password)) {
            return back()
                ->withErrors(['password_lama' => 'Password lama yang kamu masukkan salah.'])
                ->withInput($request->only('username'));
        }

        $data = [
            'username' => $validated['username'],
            'updated_at' => now(),
        ];

        if (!empty($validated['password_baru'])) {
            $data['password'] = Hash::make($validated['password_baru']);
        }

        DB::table('umkms')
            ->where('id_UMKM', $umkm->id_UMKM)
            ->update($data);

        session(['auth_username' => $validated['username']]);

        return redirect()
            ->route('umkm.profil')
            ->with('success_akun', 'Pengaturan akun berhasil diperbarui.');
    }
}
