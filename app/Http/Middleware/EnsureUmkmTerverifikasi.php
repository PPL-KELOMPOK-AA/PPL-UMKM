<?php

namespace App\Http\Middleware;

use App\Models\Umkm;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hanya UMKM yang sudah diverifikasi pemerintah (PKS-18) yang boleh
 * mengajukan proposal pendanaan dan memilih penawaran investor.
 */
class EnsureUmkmTerverifikasi
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('auth_role') !== 'umkm') {
            return redirect()->route('login.pilih');
        }

        $umkm = Umkm::find(session('auth_id'));

        if (! $umkm) {
            return redirect()->route('login.pilih');
        }

        if (! $umkm->isTerverifikasi()) {
            $pesan = $umkm->status_verifikasi === Umkm::STATUS_DITOLAK
                ? 'Verifikasi usahamu ditolak. Perbaiki data profil/NIB terlebih dahulu agar dapat diajukan kembali.'
                : 'Akun usahamu masih menunggu verifikasi pemerintah. Fitur ini baru dapat digunakan setelah akun terverifikasi.';

            return redirect()->route('umkm.dashboard')->with('error', $pesan);
        }

        return $next($request);
    }
}
