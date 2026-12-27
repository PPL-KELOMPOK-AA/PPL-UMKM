@extends('layouts.app')

@section('title', 'Daftar akun UMKM - MitraUMKM')
@section('ukuran', 'lebar')

@push('styles')
<style>
    .langkah {
        align-content: center;
        padding: 40px clamp(32px, 4vw, 72px);
        color: #ffffff;
    }

    .langkah h2,
    .langkah ol {
        max-width: 440px;
        position: relative;
        z-index: 1;
    }

    .langkah h2 {
        margin: 0 0 28px;
        font-size: clamp(26px, 2.4vw, 36px);
        font-weight: 600;
        letter-spacing: -0.03em;
        line-height: 1.2;
    }

    .langkah ol {
        display: grid;
        gap: 22px;
        margin: 0;
        padding: 0;
        color: #dbe5f1;
        list-style: none;
        counter-reset: langkah;
    }

    .langkah li {
        position: relative;
        padding-left: 52px;
        counter-increment: langkah;
    }

    .langkah li::before {
        content: counter(langkah);
        width: 36px;
        height: 36px;
        position: absolute;
        top: 3px;
        left: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #a9c8f5;
        color: #0b1626;
        font-weight: 700;
    }

    .langkah strong {
        display: block;
        color: #ffffff;
        font-size: 16px;
    }

    @media (min-width: 992px) {
        .langkah {
            display: grid;
        }
    }
</style>
@endpush

@section('content')
<h1>Daftar sebagai</h1>

<nav class="peran dua" aria-label="Pilih jenis akun">
    <a href="{{ route('investor.register') }}">Investor</a>
    <a href="{{ route('umkm.register') }}" class="aktif" aria-current="page">UMKM</a>
</nav>

@if (session('success'))
    <div class="pesan sukses" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="pesan" role="alert">Belum terdaftar. Periksa kolom yang ditandai merah.</div>
@endif

<form method="POST" action="{{ route('umkm.register.process') }}">
    @csrf

    <fieldset class="bagian">
        <legend>Data usaha</legend>

        <div class="kolom penuh">
            <label for="nama_usaha" class="form-label">Nama Usaha</label>
            <input
                type="text"
                id="nama_usaha"
                name="nama_usaha"
                value="{{ old('nama_usaha') }}"
                class="form-control @error('nama_usaha') is-invalid @enderror"
                autocomplete="organization"
                @error('nama_usaha') aria-invalid="true" aria-describedby="salah-nama_usaha" @enderror
                required
            >
            @error('nama_usaha')
                <div class="invalid-feedback" id="salah-nama_usaha">{{ $message }}</div>
            @enderror
        </div>

        <div class="kolom">
            <label for="NIB" class="form-label">Nomor Induk Berusaha (NIB)</label>
            <input
                type="text"
                id="NIB"
                name="NIB"
                value="{{ old('NIB') }}"
                class="form-control @error('NIB') is-invalid @enderror"
                inputmode="numeric"
                maxlength="13"
                aria-describedby="@error('NIB') salah-NIB @else petunjuk-NIB @enderror"
                @error('NIB') aria-invalid="true" @enderror
                required
            >
            @error('NIB')
                <div class="invalid-feedback" id="salah-NIB">{{ $message }}</div>
            @else
                <span class="petunjuk" id="petunjuk-NIB">13 digit angka.</span>
            @enderror
        </div>

        <div class="kolom">
            <label for="bidang_usaha" class="form-label">Bidang Usaha</label>
            <input
                type="text"
                id="bidang_usaha"
                name="bidang_usaha"
                value="{{ old('bidang_usaha') }}"
                class="form-control @error('bidang_usaha') is-invalid @enderror"
                aria-describedby="@error('bidang_usaha') salah-bidang_usaha @else petunjuk-bidang_usaha @enderror"
                @error('bidang_usaha') aria-invalid="true" @enderror
                required
            >
            @error('bidang_usaha')
                <div class="invalid-feedback" id="salah-bidang_usaha">{{ $message }}</div>
            @else
                <span class="petunjuk" id="petunjuk-bidang_usaha">Contoh: kuliner, fesyen, kerajinan.</span>
            @enderror
        </div>

        <div class="kolom penuh">
            <label for="alamat" class="form-label">Alamat Usaha</label>
            <input
                type="text"
                id="alamat"
                name="alamat"
                value="{{ old('alamat') }}"
                class="form-control @error('alamat') is-invalid @enderror"
                autocomplete="street-address"
                @error('alamat') aria-invalid="true" aria-describedby="salah-alamat" @enderror
                required
            >
            @error('alamat')
                <div class="invalid-feedback" id="salah-alamat">{{ $message }}</div>
            @enderror
        </div>
    </fieldset>

    <fieldset class="bagian">
        <legend>Akun untuk masuk</legend>

        <div class="kolom penuh">
            <label for="username" class="form-label">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                class="form-control @error('username') is-invalid @enderror"
                autocomplete="username"
                autocapitalize="none"
                @error('username') aria-invalid="true" aria-describedby="salah-username" @enderror
                required
            >
            @error('username')
                <div class="invalid-feedback" id="salah-username">{{ $message }}</div>
            @enderror
        </div>

        <div class="kolom">
            <label for="password" class="form-label">Password</label>
            <div class="sandi">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    minlength="8"
                    autocomplete="new-password"
                    aria-describedby="@error('password') salah-password @else petunjuk-password @enderror"
                    @error('password') aria-invalid="true" @enderror
                    required
                >
                <button type="button" class="tombol-mata" aria-controls="password" aria-label="Tampilkan password" title="Tampilkan password">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <div class="invalid-feedback" id="salah-password">{{ $message }}</div>
            @else
                <span class="petunjuk" id="petunjuk-password">Minimal 8 karakter.</span>
            @enderror
        </div>

        <div class="kolom">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="sandi">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
                <button type="button" class="tombol-mata" aria-controls="password_confirmation" aria-label="Tampilkan konfirmasi password" title="Tampilkan konfirmasi password">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </fieldset>

    <button type="submit" class="tombol-masuk">Daftar sebagai UMKM</button>
</form>

<p class="daftar">Sudah punya akun? <a href="{{ route('umkm.login') }}">Login di sini</a></p>
@endsection

@section('panel')
<aside class="panel langkah" aria-labelledby="judul-langkah">
    <h2 id="judul-langkah">Setelah kamu daftar</h2>
    <ol>
        <li>
            <strong>Tunggu verifikasi</strong>
            Pemerintah memeriksa NIB dan data usahamu.
        </li>
        <li>
            <strong>Ajukan proposal</strong>
            Tulis inovasimu dan dana yang kamu butuhkan.
        </li>
        <li>
            <strong>Pilih investor</strong>
            Bandingkan penawaran yang masuk, lalu pilih satu.
        </li>
        <li>
            <strong>Jalankan proyek</strong>
            Proyek dimulai setelah pemerintah menyetujui kerja samanya.
        </li>
    </ol>
</aside>
@endsection
