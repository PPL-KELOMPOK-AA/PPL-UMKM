@extends('layouts.pemerintah')

@section('title', 'Edit Regulasi')
@section('navbar-title', 'Edit Regulasi')

@section('content')

{{-- PAGE HEADING & BACK BUTTON --}}
<div class="mb-4">
    <a href="{{ route('pemerintah.regulasi.index') }}" class="btn btn-outline-secondary btn-sm mb-2" style="border-radius: 8px;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Regulasi
    </a>
    <h1 class="h3 fw-bold text-dark mb-1">Edit Regulasi Usaha</h1>
    <p class="text-muted small mb-0">Perbarui rincian, kategori, atau tanggal ketentuan regulasi.</p>
</div>

{{-- ERROR MESSAGES --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="dashboard-card p-4">
            <form action="{{ route('pemerintah.regulasi.update', $regulasi->id_regulasi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Regulasi / Ketentuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $regulasi->judul) }}" required style="border-radius: 10px;">
                </div>

                <div class="mb-3">
                    <label for="jenis_regulasi" class="form-label fw-semibold">Kategori / Jenis Regulasi <span class="text-danger">*</span></label>
                    <select class="form-select" id="jenis_regulasi" name="jenis_regulasi" required style="border-radius: 10px;">
                        @php
                            $current = old('jenis_regulasi', $regulasi->jenis_regulasi);
                        @endphp
                        <option value="Hukum & Perizinan" {{ $current === 'Hukum & Perizinan' ? 'selected' : '' }}>Hukum & Perizinan</option>
                        <option value="Perjanjian Investasi" {{ $current === 'Perjanjian Investasi' ? 'selected' : '' }}>Perjanjian Investasi</option>
                        <option value="Kepatuhan UMKM" {{ $current === 'Kepatuhan UMKM' ? 'selected' : '' }}>Kepatuhan UMKM</option>
                        <option value="Teknologi & Digitalisasi" {{ $current === 'Teknologi & Digitalisasi' ? 'selected' : '' }}>Teknologi & Digitalisasi</option>
                        <option value="Lainnya" {{ $current === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal_berlaku" class="form-label fw-semibold">Tanggal Mulai Berlaku <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="tanggal_berlaku" name="tanggal_berlaku" value="{{ old('tanggal_berlaku', is_string($regulasi->tanggal_berlaku) ? $regulasi->tanggal_berlaku : $regulasi->tanggal_berlaku?->format('Y-m-d')) }}" required style="border-radius: 10px;">
                </div>

                <div class="mb-4">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Butir Ketentuan <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" maxlength="255" required style="border-radius: 10px;">{{ old('deskripsi', $regulasi->deskripsi) }}</textarea>
                    <div class="form-text">Maksimal 255 karakter sesuai spesifikasi kolom database.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="background: var(--navy); border-color: var(--navy); border-radius: 10px;">
                        <i class="bi bi-check-lg me-1"></i> Perbarui Regulasi
                    </button>
                    <a href="{{ route('pemerintah.regulasi.index') }}" class="btn btn-light px-4 py-2 text-muted" style="border-radius: 10px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection