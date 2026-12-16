@extends('layouts.investor')

@section('title', 'Detail Regulasi: ' . $regulasi->judul)
@section('navbar-title', 'Detail Regulasi')

@section('content')

{{-- PAGE HEADING & BACK BUTTON --}}
<div class="mb-4">
    <a href="{{ route('investor.regulasi.index') }}" class="btn btn-outline-secondary btn-sm mb-2" style="border-radius: 8px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Regulasi
    </a>
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">{{ $regulasi->judul }}</h1>
            <p class="text-muted small mb-0">Rincian standar acuan hukum dan ketentuan investasi yang berlaku.</p>
        </div>
        <div>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
                <i class="bi bi-shield-check me-1"></i> Berlaku Resmi
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- KOLOM KIRI: ISI LENGKAP KETENTUAN --}}
    <div class="col-lg-8" style="min-width: 0;">
        <div class="dashboard-card p-4 mb-4">
            <h5 class="fw-bold mb-3" style="color: var(--navy);">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Uraian Butir Regulasi
            </h5>
            <div class="p-3 bg-light rounded text-break" style="border-left: 4px solid var(--navy); line-height: 1.8; font-size: 14px; color: #2c3e50; overflow-wrap: anywhere; word-break: break-word;">
                {{ $regulasi->deskripsi }}
            </div>
        </div>

        <div class="dashboard-card p-4">
            <h6 class="fw-bold mb-2 text-dark">
                <i class="bi bi-info-circle me-2 text-primary"></i>Catatan Kepatuhan untuk Investor
            </h6>
            <p class="text-muted small mb-0">
                Setiap proposal atau penawaran pendanaan yang diajukan investor kepada UMKM wajib tunduk pada ketentuan di atas. Pelanggaran terhadap regulasi ini dapat mengakibatkan pembatalan kerja sama dan peninjauan kembali status verifikasi akun oleh pemerintah daerah.
            </p>
        </div>
    </div>

    {{-- KOLOM KANAN: METADATA REGULASI --}}
    <div class="col-lg-4">
        <div class="dashboard-card p-4">
            <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">
                Informasi Regulasi
            </h6>

            <div class="mb-3">
                <span class="text-muted small d-block">ID Regulasi</span>
                <span class="fw-bold text-dark">#REG-{{ str_pad($regulasi->id_regulasi, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="mb-3">
                <span class="text-muted small d-block">Kategori / Jenis</span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                    {{ $regulasi->jenis_regulasi }}
                </span>
            </div>

            <div class="mb-3">
                <span class="text-muted small d-block">Tanggal Mulai Berlaku</span>
                <span class="fw-semibold text-dark">
                    <i class="bi bi-calendar-event me-1 text-muted"></i>
                    {{ $regulasi->tanggal_berlaku ? \Carbon\Carbon::parse($regulasi->tanggal_berlaku)->translatedFormat('d F Y') : '-' }}
                </span>
            </div>

            <div class="mb-3">
                <span class="text-muted small d-block">Diterbitkan Oleh</span>
                <span class="fw-semibold text-dark">
                    <i class="bi bi-building me-1 text-muted"></i>
                    Pemerintah Daerah
                </span>
            </div>

            <div class="pt-2 border-top">
                <a href="{{ route('investor.regulasi.index') }}" class="btn btn-outline-secondary w-100 btn-sm" style="border-radius: 8px;">
                    Lihat Regulasi Lainnya
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
