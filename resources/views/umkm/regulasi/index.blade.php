@extends('layouts.umkm')

@section('title', 'Regulasi & Ketentuan Usaha')
@section('navbar-title', 'Regulasi Usaha')

@section('content')

{{-- PAGE HEADING --}}
<div class="page-heading mb-4">
    <h1 class="h3 fw-bold text-dark mb-1">Regulasi & Ketentuan Usaha</h1>
    <p class="text-muted small mb-0">Pelajari standar aturan, perizinan, dan ketentuan resmi dari pemerintah sebelum memulai kolaborasi dengan investor.</p>
</div>

{{-- DAFTAR KARTU REGULASI --}}
<div class="row g-3">
    @forelse($regulasis as $item)
        <div class="col-md-6">
            <div class="dashboard-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                            <i class="bi bi-tag me-1"></i>{{ $item->jenis_regulasi }}
                        </span>
                        <small class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->translatedFormat('d M Y') : '-' }}
                        </small>
                    </div>

                    <h5 class="fw-bold text-dark mb-2">{{ $item->judul }}</h5>
                    <p class="text-muted mb-3" style="font-size: 13px; line-height: 1.6;">
                        {{ Str::limit($item->deskripsi, 120) }}
                    </p>
                </div>

                <div class="pt-2 border-top">
                    <a href="{{ route('umkm.regulasi.show', $item->id_regulasi) }}" class="btn btn-outline-primary btn-sm w-100" style="border-radius: 8px;">
                        <i class="bi bi-eye me-1"></i> Baca Rincian Regulasi
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="dashboard-card text-center p-5">
                <i class="bi bi-file-earmark-text fs-1 text-muted mb-2 d-block"></i>
                <h5 class="fw-bold text-dark">Belum Ada Regulasi</h5>
                <p class="text-muted small mb-0">Pemerintah belum menerbitkan regulasi atau ketentuan usaha saat ini.</p>
            </div>
        </div>
    @endforelse
</div>

@endsection
