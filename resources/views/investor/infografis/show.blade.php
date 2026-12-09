@extends('layouts.investor')

@section('title', 'Progres Proyek: ' . $proposal->judul)
@section('navbar-title', 'Progres Proyek')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <a href="{{ route('investor.penawaran.index') }}"
           class="btn btn-outline-secondary btn-sm mb-2"
           style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Penawaran Saya
        </a>
        <div class="page-heading mb-0">
            <h1>Infografis Progres Proyek</h1>
            <p>Laporan perkembangan pekerjaan proyek yang dijalankan oleh UMKM (hanya lihat).</p>
        </div>
    </div>

    <a href="{{ route('investor.dashboard') }}"
       class="btn-dashboard"
       style="background: #ffffff; color: var(--navy); border: 1px solid var(--border);">
        <i class="bi bi-grid-1x2"></i> Dashboard Investor
    </a>
</div>

@include('partials.infografis-proyek-card', [
    'proposal'         => $proposal,
    'canEditChecklist' => false,
])

@endsection
