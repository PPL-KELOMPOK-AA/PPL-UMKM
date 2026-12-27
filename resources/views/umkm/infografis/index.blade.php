@extends('layouts.umkm')

@section('title', 'Infografis Progres')
@section('navbar-title', 'Infografis Progres')

@section('content')

<div class="page-heading">
    <h1>Infografis Progres</h1>
    <p>Dihitung otomatis dari checklist proyekmu. Investor melihat gambaran yang sama.</p>
</div>

@forelse ($proposals as $proposal)
    @include('partials.infografis-proyek-card', [
        'proposal'         => $proposal,
        'canEditChecklist' => true,
    ])
@empty
    <div class="kartu kosong">
        <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
        <h2>Belum ada proyek</h2>
        <p>Infografis muncul setelah penawaran yang kamu pilih disetujui pemerintah.</p>
        <a href="{{ route('umkm.inovasi.index') }}#penawaran" class="btn-dashboard">Lihat status proposal</a>
    </div>
@endforelse

@endsection
