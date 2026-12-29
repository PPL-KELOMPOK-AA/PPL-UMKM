<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

abstract class Controller
{
    /**
     * Cocokkan username dan password dengan akun di tabel yang diminta, lalu mulai session untuk role itu.
     * Kalau tidak cocok, pengguna kembali ke form login dengan pesan error.
     */
    protected function masukSebagai(Request $request, string $role, string $tabel): object
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $akun = DB::table($tabel)
            ->where('username', $request->username)
            ->first();

        if (! $akun || ! Hash::check($request->password, $akun->password)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'auth_role' => $role,
            'auth_username' => $akun->username,
        ]);

        return $akun;
    }

    /**
     * Simpan file upload ke Cloudinary dan kembalikan link-nya.
     * Kalau Cloudinary belum diisi, simpan di storage/app/public dan kembalikan path-nya.
     */
    protected function simpanFile(Request $request, string $kolom, string $folder): string
    {
        $file = $request->file($kolom);
        $cloudName = config('services.cloudinary.cloud_name');

        if (! $cloudName) {
            return $file->store($folder, 'public');
        }

        try {
            return Http::timeout(60)
                ->attach('file', $file->getContent(), $file->hashName())
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/auto/upload", [
                    'upload_preset' => config('services.cloudinary.upload_preset'),
                ])
                ->throw()
                ->json('secure_url');
        } catch (\Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                $kolom => 'File gagal diunggah. Coba lagi beberapa saat lagi.',
            ]);
        }
    }
}
