@extends('layouts.investor')

@section('title', 'Progres Proyek: ' . $proposal->judul)
@section('navbar-title', 'Progres Proyek')

@section('content')

<style>
    .star-rating {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 6px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 28px;
        color: #cfd7e3;
        cursor: pointer;
        transition: color 0.15s ease, transform 0.15s ease;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #f59e0b;
    }

    .star-rating label:hover {
        transform: scale(1.08);
    }
</style>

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

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@include('partials.infografis-proyek-card', [
    'proposal'         => $proposal,
    'canEditChecklist' => false,
])

{{-- SECTION RATING UMKM: HANYA MUNCUL JIKA PROGRES PROYEK SUDAH 100% --}}
@if ($proposal->sudahSelesaiSeratusPersen())
    @if (! $proposal->ratingUmkm)
        <div class="dashboard-card p-4" style="border-radius: 16px;">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="stat-icon" style="width: 40px; height: 40px; background: #fff7e6; color: #d97706;">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-0" style="color: var(--navy);">Beri Rating Kinerja UMKM</h2>
                    <p class="text-muted small mb-0">
                        Proyek telah selesai 100%. Berikan penilaian untuk <strong>{{ $proposal->umkm->nama_usaha ?? 'UMKM' }}</strong>.
                    </p>
                </div>
            </div>

            <hr class="my-3">

            <form action="{{ route('investor.infografis.rating.store', $proposal->id_proposal) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small d-block">
                        Rating Bintang <span class="text-danger">*</span>
                    </label>

                    <div class="star-rating">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio"
                                   id="star-{{ $i }}"
                                   name="rating"
                                   value="{{ $i }}"
                                   {{ (int) old('rating') === $i ? 'checked' : '' }}
                                   required>
                            <label for="star-{{ $i }}" title="{{ $i }} Bintang">
                                <i class="bi bi-star-fill"></i>
                            </label>
                        @endfor
                    </div>
                    <div class="form-text small">Pilih 1 (kurang baik) hingga 5 (sangat memuaskan).</div>
                </div>

                <div class="mb-4">
                    <label for="ulasan" class="form-label fw-semibold small">
                        Deskripsi Singkat (Opsional)
                    </label>
                    <textarea name="ulasan"
                              id="ulasan"
                              rows="3"
                              maxlength="500"
                              class="form-control"
                              style="border-radius: 10px; font-size: 13.5px;"
                              placeholder="Tuliskan apresiasi atau catatan singkat mengenai pelaksanaan proyek oleh UMKM (opsional)...">{{ old('ulasan') }}</textarea>
                    <div class="form-text small">Maksimal 500 karakter.</div>
                </div>

                <button type="submit" class="btn-dashboard">
                    <i class="bi bi-send-check"></i> Kirim Rating UMKM
                </button>
            </form>
        </div>
    @endif
@endif

@endsection