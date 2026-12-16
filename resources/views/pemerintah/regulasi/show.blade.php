@extends('layouts.pemerintah')

@section('title', 'Detail Regulasi: ' . $regulasi->judul)
@section('navbar-title', 'Detail Regulasi')

@section('content')

    {{-- PAGE HEADING & BACK BUTTON --}}
    <div class="mb-4">
        <a href="{{ route('pemerintah.regulasi.index') }}" class="btn btn-outline-secondary btn-sm mb-2"
            style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Regulasi
        </a>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1">{{ $regulasi->judul }}</h1>
                <p class="text-muted small mb-0">Rincian ketentuan acuan yang diterbitkan oleh pemerintah daerah.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pemerintah.regulasi.edit', $regulasi->id_regulasi) }}" class="btn btn-primary btn-sm"
                    style="background: var(--navy); border-color: var(--navy); border-radius: 8px;">
                    <i class="bi bi-pencil me-1"></i> Edit Regulasi
                </a>
                <form action="{{ route('pemerintah.regulasi.destroy', $regulasi->id_regulasi) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus regulasi ini?');" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius: 8px;">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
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
                <div class="p-3 bg-light rounded text-break"
                    style="border-left: 4px solid var(--navy); line-height: 1.8; font-size: 14px; color: #2c3e50; overflow-wrap: anywhere; word-break: break-word;">
                    {{ $regulasi->deskripsi }}
                </div>
            </div>

            <div class="dashboard-card p-4">
                <h6 class="fw-bold mb-2 text-dark">
                    <i class="bi bi-shield-check me-2 text-success"></i>Fungsi Pengawasan Pemerintah
                </h6>
                <p class="text-muted small mb-0">
                    Regulasi ini menjadi standar penilaian kepatuhan hukum (<em>compliance check</em>) bagi dinas dalam
                    memantau setiap proposal, penawaran, dan perjanjian kerja sama antara UMKM dan Investor di wilayah
                    daerah.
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
                    <span class="text-muted small d-block">Waktu Dibuat</span>
                    <span class="text-muted small">
                        <i class="bi bi-clock me-1"></i>
                        {{ $regulasi->created_at ? $regulasi->created_at->translatedFormat('d M Y, H:i') : '-' }}
                    </span>
                </div>

                <div class="pt-2 border-top">
                    <a href="{{ route('pemerintah.regulasi.index') }}" class="btn btn-outline-secondary w-100 btn-sm"
                        style="border-radius: 8px;">
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection