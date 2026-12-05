@extends('layouts.umkm')

@section('title', 'Profil Akun')
@section('navbar-title', 'Profil Akun')

@section('content')

<div class="page-heading">
    <h1>Profil Akun</h1>
    <p>Kelola informasi akun dan identitas usaha kamu.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="dashboard-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Informasi Akun UMKM</h3>
            <p class="text-muted mb-0">
                Informasi akun yang terdaftar pada MitraUMKM.
            </p>
        </div>

        <a href="{{ route('umkm.profil.edit') }}"
           class="btn btn-primary">
            Edit Profil
        </a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="text-muted">Username</label>
            <p class="fw-semibold">{{ $umkm->username }}</p>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted">Nama Usaha</label>
            <p class="fw-semibold">{{ $umkm->nama_usaha }}</p>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted">Nomor Induk Berusaha (NIB)</label>
            <p class="fw-semibold">{{ $umkm->NIB }}</p>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted">Bidang Usaha</label>
            <p class="fw-semibold">{{ $umkm->bidang_usaha }}</p>
        </div>

        <div class="col-md-12 mb-3">
            <label class="text-muted">Alamat</label>
            <p class="fw-semibold">{{ $umkm->alamat }}</p>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-muted">Status Verifikasi</label>
            <p class="fw-semibold">
                @if($umkm->status_verifikasi === 'Terverifikasi')
                    <span class="badge bg-success">Terverifikasi</span>
                @elseif($umkm->status_verifikasi === 'Ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                @else
                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                @endif
            </p>
        </div>

        @if($umkm->status_verifikasi === 'Ditolak' && !empty($umkm->catatan_verifikasi))
            <div class="col-md-12 mb-3">
                <div class="alert alert-danger mb-0" style="border-radius: 12px;">
                    <strong>Alasan penolakan:</strong> {{ $umkm->catatan_verifikasi }}
                    <div class="small mt-1">Perbaiki data di <a href="{{ route('umkm.profil.edit') }}">Edit Profil</a> untuk mengajukan ulang verifikasi.</div>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
