@extends('layouts.app')

@section('title', 'Masuk ke MitraUMKM')

@php
$roleName = 'Investor';
$loginAction = route('investor.login.process');
$registerUrl = route('investor.register');

if ($role === 'pemerintah') {
    $roleName = 'Pemerintah';
    $loginAction = route('pemerintah.login.process');
    $registerUrl = null;
} elseif ($role === 'umkm') {
    $roleName = 'UMKM';
    $loginAction = route('umkm.login.process');
    $registerUrl = route('umkm.register');
}
@endphp

@push('styles')
<style>
    /* Cuplikan dashboard, cuma gambar: tidak bisa diklik dan dilewati pembaca layar */
    .cuplikan {
        --j-latar: #ffffff;
        --j-kartu: #f3f6fa;
        --j-garis: #d8e0ea;
        --j-redup: #56657a;
        --j-sorot: #1b3254;
        --j-sorot-teks: #ffffff;
        --j-sorot-redup: #dbe5f1;
        --j-tombol: #ffffff;
        --j-tombol-teks: #102037;
    }

    [data-bs-theme='dark'] .cuplikan {
        --j-latar: #0c0c0f;
        --j-kartu: #1b1b20;
        --j-garis: #2e2e35;
        --j-redup: #a3a5af;
        --j-sorot: #a9c8f5;
        --j-sorot-teks: #0b1626;
        --j-sorot-redup: #263a57;
        --j-tombol: #0b1626;
        --j-tombol-teks: #ffffff;
    }

    .jendela {
        max-width: 860px;
        height: 640px;
        position: absolute;
        z-index: 1;
        top: 76px;
        right: 52px;
        left: 52px;
        display: grid;
        grid-template-columns: 166px minmax(0, 1fr);
        margin: 0 auto;
        overflow: hidden;
        border-radius: 24px;
        background: var(--j-latar);
        font-size: 12px;
        box-shadow: 0 18px 50px rgba(5, 12, 24, 0.22);
    }

    .j-menu {
        padding: 24px 0 24px 18px;
    }

    .j-menu b {
        display: block;
        margin-bottom: 24px;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -0.035em;
    }

    .j-menu span {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 0;
    }

    .j-menu i {
        color: var(--j-redup);
        font-size: 14px;
    }

    .j-menu .kini,
    .j-menu .kini i {
        color: var(--aksen);
        font-weight: 700;
    }

    .j-isi {
        display: grid;
        align-content: start;
        gap: 16px;
        padding: 22px;
    }

    .j-salam {
        font-size: 23px;
        letter-spacing: -0.035em;
    }

    .j-salam strong {
        color: var(--aksen);
    }

    .j-sorot {
        padding: 22px 24px;
        border-radius: 20px;
        background: var(--j-sorot);
        color: var(--j-sorot-teks);
    }

    .j-sorot span {
        display: block;
        color: var(--j-sorot-redup);
    }

    .j-sorot strong {
        display: block;
        margin: 2px 0;
        font-size: 30px;
        letter-spacing: -0.04em;
        line-height: 1.25;
    }

    .j-sorot em {
        display: inline-block;
        margin-top: 14px;
        padding: 9px 16px;
        border-radius: 18px;
        background: var(--j-tombol);
        color: var(--j-tombol-teks);
        font-style: normal;
        font-weight: 700;
    }

    .j-kartu {
        padding: 18px 20px 8px;
        border-radius: 20px;
        background: var(--j-kartu);
    }

    .j-kartu > b {
        display: block;
        padding-bottom: 12px;
        font-size: 15px;
    }

    .j-baris {
        display: grid;
        grid-template-columns: minmax(0, 1.25fr) minmax(0, 1.1fr) minmax(0, 1fr);
        gap: 14px;
        padding: 11px 0;
        border-top: 1px solid var(--j-garis);
        font-weight: 600;
    }

    .j-baris small {
        display: block;
        color: var(--j-redup);
        font-size: 11px;
        font-weight: 400;
    }

    @media (max-width: 1199.98px) {
        .jendela {
            grid-template-columns: minmax(0, 1fr);
        }

        .j-menu {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<h1>Masuk sebagai</h1>

<nav class="peran" aria-label="Pilih jenis akun">
    @foreach (['investor' => 'Investor', 'pemerintah' => 'Pemerintah', 'umkm' => 'UMKM'] as $kode => $nama)
        <a href="{{ route($kode . '.login') }}"
           data-proses="{{ route($kode . '.login.process') }}"
           data-daftar="{{ $kode === 'pemerintah' ? '' : route($kode . '.register') }}"
           class="{{ $role === $kode ? 'aktif' : '' }}" @if ($role === $kode) aria-current="page" @endif>
            {{ $nama }}
        </a>
    @endforeach
</nav>

@if (session('success'))
    <div class="pesan sukses" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert-danger pesan" id="pesan-salah" role="alert">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ $loginAction }}" id="formMasuk">
    @csrf

    <div class="kolom">
        <label for="username" class="form-label">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            class="form-control @error('username') is-invalid @enderror"
            placeholder="Masukkan username"
            @error('username') aria-invalid="true" aria-describedby="pesan-salah" @enderror
            autocomplete="username"
            autocapitalize="none"
            required
            autofocus>
    </div>

    <div class="kolom">
        <label for="password" class="form-label">Password</label>
        <div class="sandi">
            <input
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Masukkan password"
                @error('password') aria-invalid="true" aria-describedby="pesan-salah" @enderror
                autocomplete="current-password"
                required>
            <button type="button" class="tombol-mata" aria-controls="password" aria-label="Tampilkan password" title="Tampilkan password">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="tombol-masuk">Masuk ke akun</button>
</form>

{{-- Akun pemerintah tidak bisa daftar sendiri, barisnya disembunyikan tanpa menggeser form --}}
<p class="daftar" id="barisDaftar" @style(['visibility: hidden' => !$registerUrl])>Belum memiliki akun? <a href="{{ $registerUrl }}">Daftar di sini</a></p>
@endsection

@push('scripts')
<script>
    // Ganti peran tanpa memuat ulang halaman
    const pilihanPeran = document.querySelectorAll('.peran a');

    pilihanPeran.forEach(function (tautan) {
        tautan.addEventListener('click', function (event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey) return;

            event.preventDefault();

            pilihanPeran.forEach(function (lain) {
                lain.classList.remove('aktif');
                lain.removeAttribute('aria-current');
            });
            tautan.classList.add('aktif');
            tautan.setAttribute('aria-current', 'page');

            document.getElementById('formMasuk').action = tautan.dataset.proses;

            const daftar = document.getElementById('barisDaftar');
            daftar.style.visibility = tautan.dataset.daftar ? 'visible' : 'hidden';
            daftar.querySelector('a').href = tautan.dataset.daftar;

            // Pesan salah milik peran sebelumnya tidak berlaku lagi
            document.querySelectorAll('.pesan').forEach((pesan) => pesan.remove());
            document.querySelectorAll('.is-invalid').forEach(function (isian) {
                isian.classList.remove('is-invalid');
                isian.removeAttribute('aria-invalid');
                isian.removeAttribute('aria-describedby');
            });

            history.replaceState(null, '', tautan.href);
        });
    });
</script>
@endpush

@section('panel')
<div class="panel cuplikan" aria-hidden="true">
    <div class="jendela">
        <div class="j-menu">
            <b>MitraUMKM</b>
            @foreach (['house-door' => 'Dashboard', 'person' => 'Profil Usaha', 'file-earmark-plus' => 'Ajukan Proposal', 'lightbulb' => 'Inovasi Saya', 'bar-chart-line' => 'Infografis Progres', 'clock-history' => 'Riwayat Inovasi', 'file-earmark-text' => 'Regulasi Usaha'] as $ikon => $menu)
                <span class="{{ $loop->first ? 'kini' : '' }}"><i class="bi bi-{{ $ikon }}"></i> {{ $menu }}</span>
            @endforeach
        </div>
        <div class="j-isi">
            <div class="j-salam">Selamat pagi, <strong>Kopi Lereng</strong></div>
            <div class="j-sorot">
                <span>Penawaran tertinggi untuk Kemasan Kopi Baru</span>
                <strong>Rp75.000.000</strong>
                <span>Cukup untuk menutup semua dana yang kamu butuhkan.</span>
                <em>Bandingkan dan pilih</em>
            </div>
            <div class="j-kartu">
                <b>Proposal yang diproses</b>
                <div class="j-baris"><span>Kemasan Kopi Baru</span><span><small>Dana dibutuhkan</small>Rp70.000.000</span><span><small>Status</small>2 penawaran</span></div>
            </div>
            <div class="j-kartu">
                <b>Proyek yang didanai</b>
                <div class="j-baris"><span>Pengering Biji Kopi Tenaga Surya</span><span><small>Dana disepakati</small>Rp75.000.000</span><span><small>Checklist</small>40% selesai</span></div>
                <div class="j-baris"><span>Kelas Barista Desa</span><span><small>Dana disepakati</small>Rp20.000.000</span><span><small>Checklist</small>100% selesai</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
