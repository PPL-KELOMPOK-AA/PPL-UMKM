@extends('layouts.investor')

@section('title', 'Pantau Investasi')

@section('content')

<div class="page-heading">
    <h1>Pantau Investasi</h1>
    <p>Progres proyek yang kamu danai. UMKM yang memperbarui checklist-nya.</p>
</div>

@forelse ($proposals as $proposal)
    @include('partials.infografis-proyek-card', [
        'proposal'         => $proposal,
        'canEditChecklist' => false,
    ])
@empty
    <div class="kartu kosong">
        <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
        <h2>Belum ada proyek</h2>
        <p>Proyek muncul di sini setelah pemerintah menyetujui penawaranmu.</p>
        <a href="{{ route('investor.penawaran.index') }}" class="btn-dashboard">Lihat status penawaran</a>
    </div>
@endforelse

@endsection
