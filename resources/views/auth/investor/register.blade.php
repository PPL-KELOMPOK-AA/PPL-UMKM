@extends('layouts.app')

@section('title', 'Daftar akun Investor - MitraUMKM')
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
    <a href="{{ route('investor.register') }}" class="aktif" aria-current="page">Investor</a>
    <a href="{{ route('umkm.register') }}">UMKM</a>
</nav>

@if (session('success'))
    <div class="pesan sukses" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="pesan" role="alert">Belum terdaftar. Periksa kolom yang ditandai merah.</div>
@endif

<form method="POST" action="{{ route('investor.register.process') }}">
    @csrf

    <fieldset class="bagian">
        <legend>Data investor</legend>

        <div class="kolom">
            <label for="nama_investor" class="form-label">Nama Investor</label>
            <input
                type="text"
                id="nama_investor"
                name="nama_investor"
                value="{{ old('nama_investor') }}"
                class="form-control @error('nama_investor') is-invalid @enderror"
                @error('nama_investor') aria-invalid="true" aria-describedby="salah-nama_investor" @enderror
                required
            >
            @error('nama_investor')
                <div class="invalid-feedback" id="salah-nama_investor">{{ $message }}</div>
            @enderror
        </div>

        <div class="kolom">
            <label for="jenis_investor" class="form-label">Jenis Investor</label>
            <select
                id="jenis_investor"
                name="jenis_investor"
                class="form-select @error('jenis_investor') is-invalid @enderror"
                @error('jenis_investor') aria-invalid="true" aria-describedby="salah-jenis_investor" @enderror
                required
            >
                <option value="">Pilih jenis</option>
                @foreach (['Individu', 'Perusahaan', 'Lembaga'] as $jenis)
                    <option value="{{ $jenis }}" @selected(old('jenis_investor') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
            @error('jenis_investor')
                <div class="invalid-feedback" id="salah-jenis_investor">{{ $message }}</div>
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

    <button type="submit" class="tombol-masuk">Daftar sebagai Investor</button>
</form>

<p class="daftar">Sudah punya akun? <a href="{{ route('investor.login') }}">Login di sini</a></p>
@endsection

@section('panel')
<aside class="panel langkah" aria-labelledby="judul-langkah">
    <h2 id="judul-langkah">Setelah kamu daftar</h2>
    <ol>
        <li>
            <strong>Tunggu verifikasi</strong>
            Pemerintah memeriksa profil investormu.
        </li>
        <li>
            <strong>Isi dana tersedia</strong>
            Tulis di profil jumlah dana yang siap kamu tanamkan.
        </li>
        <li>
            <strong>Kirim penawaran</strong>
            Pilih proposal UMKM, lalu tulis nilai danamu.
        </li>
        <li>
            <strong>Pantau proyek</strong>
            UMKM memperbarui checklist, kamu melihat progresnya.
        </li>
    </ol>
</aside>
@endsection
