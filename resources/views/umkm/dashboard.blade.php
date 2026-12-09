@extends('layouts.umkm')

@section('title', 'Dashboard UMKM')
@section('navbar-title', 'Dashboard')

@section('content')

<div class="page-heading">
    <h1>Selamat datang kembali!</h1>
    <p>Kelola inovasi usahamu, pantau penawaran investor, dan kembangkan peluang kerja sama.</p>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@php
    $statusUmkm = $umkm->status_verifikasi ?? 'Menunggu Verifikasi';
    $ditolak = $statusUmkm === 'Ditolak';
    $terverifikasi = $statusUmkm === 'Terverifikasi';
@endphp

<div class="profile-alert"
     @if($ditolak) style="background:#fdeaea;border-color:#f5c6c3;" @elseif($terverifikasi) style="background:#e8f6ed;border-color:#c4e6cf;" @endif>
    <div class="profile-alert-content">
        <div class="alert-icon" @if($ditolak) style="color:#b3261e;" @elseif($terverifikasi) style="color:#328253;" @endif>
            <i class="bi {{ $ditolak ? 'bi-shield-x' : ($terverifikasi ? 'bi-shield-check' : 'bi-hourglass-split') }}"></i>
        </div>

        <div>
            <h3>Status Akun</h3>
            <p>
                Status akun usahamu saat ini: <strong>{{ $statusUmkm }}</strong>.
                @if($terverifikasi)
                    Usahamu sudah terverifikasi pemerintah dan dapat mengajukan proposal pendanaan.
                @elseif($ditolak)
                    Verifikasi ditolak. Perbaiki data profil/NIB lalu simpan untuk mengajukan ulang.
                @else
                    Pemerintah sedang meninjau profil dan legalitas (NIB) usahamu. Proposal pendanaan baru dapat diajukan setelah terverifikasi.
                @endif
            </p>
            @if($ditolak && !empty($umkm->catatan_verifikasi))
                <p class="mt-2" style="color:#b3261e;font-weight:600;">
                    Alasan penolakan: {{ $umkm->catatan_verifikasi }}
                </p>
            @endif
        </div>
    </div>

    <a href="{{ $ditolak ? route('umkm.profil.edit') : route('umkm.profil') }}" class="btn-dashboard">
        {{ $ditolak ? 'Perbaiki Profil' : 'Lihat Akun Saya' }} <i class="bi bi-arrow-right"></i>
    </a>
</div>

<div class="section-heading">
    <div>
        <h2>Ringkasan Aktivitas</h2>
        <p>Gambaran aktivitas inovasi dan kerja sama usahamu.</p>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-card-top">
                <span class="stat-label">Total Inovasi</span>
                <div class="stat-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>
            </div>
            <h3 class="stat-value">{{ $totalInovasi ?? 0 }}</h3>
            <p class="stat-description">Total inovasi yang telah kamu buat.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-card-top">
                <span class="stat-label">Inovasi Berjalan</span>
                <div class="stat-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <h3 class="stat-value">{{ $inovasiBerjalan ?? 0 }}</h3>
            <p class="stat-description">Inovasi yang sedang dalam proses kerja sama.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-card-top">
                <span class="stat-label">Penawaran Investor</span>
                <div class="stat-icon">
                    <i class="bi bi-handshake"></i>
                </div>
            </div>
            <h3 class="stat-value">{{ $totalPenawaran ?? 0 }}</h3>
            <p class="stat-description">Penawaran yang masuk untuk inovasimu.</p>
        </div>
    </div>

</div>

<div class="dashboard-card table-card">
    <div class="table-card-header">
        <div>
            <h2>Inovasi Saya</h2>
            <p>Pantau inovasi yang telah kamu daftarkan.</p>
        </div>

        <a href="{{ route('umkm.proposal.create') }}" class="btn-dashboard">
            Tambah Inovasi <i class="bi bi-plus-lg"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>Nama Inovasi</th>
                    <th>Kategori</th>
                    <th>Penawaran Investor</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($inovasis ?? [] as $inovasi)
                    <tr>
                        <td>
                            @if ($inovasi->id_proposal)
                                <a href="{{ route('umkm.inovasi.checklist', $inovasi->id_inovasi) }}"
                                   class="fw-semibold text-decoration-none"
                                   style="color: var(--navy);">
                                    {{ $inovasi->nama_inovasi }}
                                </a>
                            @else
                                <a href="{{ route('umkm.inovasi.index') }}"
                                   class="fw-semibold text-decoration-none"
                                   style="color: var(--navy);">
                                    {{ $inovasi->nama_inovasi }}
                                </a>
                            @endif
                        </td>
                        <td>{{ $inovasi->kategori }}</td>
                        <td>
                            @if ($inovasi->id_proposal)
                                {{ $penawaranPerProposal[$inovasi->id_proposal] ?? 0 }} Penawaran
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="status-badge">{{ $inovasi->status }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            <i class="bi bi-folder2-open"></i>
                            <p>Belum ada inovasi yang terdaftar.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
