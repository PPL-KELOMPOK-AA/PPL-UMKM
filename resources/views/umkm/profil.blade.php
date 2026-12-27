@extends('layouts.umkm')

@section('title', 'Profil Usaha')
@section('navbar-title', 'Profil Usaha')

@php
    $status = $umkm->status_verifikasi ?? 'Menunggu Verifikasi';

    [$jenisStatus, $arti] = match ($status) {
        'Terverifikasi' => ['', 'Kalau data di atas diubah, statusnya kembali ke Menunggu Verifikasi dan menu proposal terkunci sampai disetujui lagi.'],
        'Ditolak' => ['rejected', 'Status dikelola oleh pemerintah.'],
        default => ['pending', 'Pemerintah sedang memeriksa data usahamu. Menu proposal, riwayat, dan regulasi terbuka setelah disetujui.'],
    };
@endphp

@push('styles')
<style>
    .isian > .judul-password,
    .isian > .pemisah {
        margin: 4px 0 0;
        padding-top: 24px;
        border-top: 1px solid var(--border);
    }

    .isian > .judul-password {
        color: var(--navy);
        font-size: 16px;
        font-weight: 700;
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Profil Usaha</h1>
    <p>Kelola data usaha dan akunmu.</p>
</div>

@foreach (['error' => 'danger', 'success' => 'success', 'success_akun' => 'success'] as $kunci => $warna)
    @if (session($kunci))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($kunci) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-danger" role="alert">Belum tersimpan. Periksa kolom yang ditandai merah.</div>
@endif

@include('umkm.profil-edit')

@endsection
