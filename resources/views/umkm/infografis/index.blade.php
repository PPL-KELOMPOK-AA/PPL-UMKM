@extends('layouts.umkm')

@section('title', 'Infografis Progres Proyek')
@section('navbar-title', 'Infografis Progres Proyek')

@section('content')

<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1>Infografis Progres Proyek</h1>
        <p>Visualisasi otomatis pencapaian target, pekerjaan, dan sub-pekerjaan dari checklist program proyekmu.</p>
    </div>

    <a href="{{ route('umkm.inovasi.index') }}" class="btn-dashboard btn-dashboard-outline">
        <i class="bi bi-lightbulb"></i> Ke Inovasi Saya
    </a>
</div>

@forelse ($proposals as $proposal)
    @include('partials.infografis-proyek-card', [
        'proposal'         => $proposal,
        'canEditChecklist' => true,
    ])
@empty
    <div class="dashboard-card p-5 text-center">
        <i class="bi bi-bar-chart-line text-secondary" style="font-size: 3rem;"></i>
        <h5 class="fw-bold mt-3" style="color: var(--navy);">Belum Ada Proyek Berjalan</h5>
        <p class="text-muted mb-0">
            Infografis progres akan ditampilkan setelah proposal mendapatkan persetujuan pemerintah.
        </p>
    </div>
@endforelse

@endsection
