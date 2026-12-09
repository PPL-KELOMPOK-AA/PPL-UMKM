@extends('layouts.investor')

@section('title', 'Pantau Progres Proyek')
@section('navbar-title', 'Pantau Progres Proyek')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1>Pantau Investasi &amp; Progres Proyek</h1>
        <p>Infografis perkembangan proyek UMKM yang kamu danai (akses lihat).</p>
    </div>

    <a href="{{ route('investor.penawaran.index') }}" class="btn-dashboard" style="background: #ffffff; color: var(--navy); border: 1px solid var(--border);">
        <i class="bi bi-send"></i> Penawaran Saya
    </a>
</div>

@forelse ($proposals as $proposal)
    @include('partials.infografis-proyek-card', [
        'proposal'         => $proposal,
        'canEditChecklist' => false,
    ])
@empty
    <div class="dashboard-card p-5 text-center">
        <i class="bi bi-bar-chart-line text-secondary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold mt-3" style="color: var(--navy);">Belum Ada Proyek Berjalan</h5>
        <p class="text-muted mb-0">
            Infografis progres akan ditampilkan setelah penawaranmu disetujui oleh pemerintah.
        </p>
    </div>
@endforelse

@endsection
