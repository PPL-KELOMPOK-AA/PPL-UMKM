@extends('layouts.pemerintah')

@section('title', 'Kelola Regulasi Usaha')
@section('navbar-title', 'Regulasi Usaha')

@section('content')

{{-- PAGE HEADING --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div class="page-heading mb-0">
        <h1>Regulasi & Ketentuan Usaha</h1>
        <p>Kelola standar acuan kepatuhan, syarat hukum, dan ketentuan usaha bagi UMKM dan Investor.</p>
    </div>
    <div>
        <a href="{{ route('pemerintah.regulasi.create') }}" class="btn btn-primary" style="background: var(--navy); border-color: var(--navy); border-radius: 10px; padding: 10px 18px; font-weight: 600;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Regulasi Baru
        </a>
    </div>
</div>

{{-- FLASH MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="border-radius: 12px;">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- CARD STATISTIK RINGKAS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="dashboard-card stat-card">
            <div class="stat-card-top">
                <span class="stat-label">Total Regulasi Aktif</span>
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
            <h3 class="stat-value">{{ $totalRegulasi }}</h3>
            <p class="stat-description">Aturan & ketentuan yang berlaku di platform.</p>
        </div>
    </div>
</div>

{{-- TABEL REGULASI --}}
<div class="dashboard-card table-card">
    <div class="table-card-header">
        <div>
            <h2>Daftar Regulasi & Ketentuan</h2>
            <p>Daftar regulasi resmi yang menjadi acuan bagi UMKM dan Investor dalam kerja sama.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul Regulasi</th>
                    <th>Kategori / Jenis</th>
                    <th>Deskripsi Ringkas</th>
                    <th>Tanggal Berlaku</th>
                    <th style="text-align: right; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($regulasis as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $item->judul }}</span>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                {{ $item->jenis_regulasi }}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted" style="font-size: 13px;">{{ Str::limit($item->deskripsi, 60) }}</span>
                        </td>
                        <td>
                            <span class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $item->tanggal_berlaku ? \Carbon\Carbon::parse($item->tanggal_berlaku)->translatedFormat('d M Y') : '-' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('pemerintah.regulasi.show', $item->id_regulasi) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   style="border-radius: 8px;"
                                   title="Lihat Detail Regulasi">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('pemerintah.regulasi.edit', $item->id_regulasi) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   style="border-radius: 8px;"
                                   title="Edit Regulasi">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('pemerintah.regulasi.destroy', $item->id_regulasi) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus regulasi ini?');"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            style="border-radius: 8px;"
                                            title="Hapus Regulasi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <i class="bi bi-file-earmark-x fs-1 d-block mb-2 text-muted"></i>
                            <h3>Belum Ada Regulasi</h3>
                            <p class="text-muted">Pemerintah belum menambahkan ketentuan atau regulasi usaha.</p>
                            <a href="{{ route('pemerintah.regulasi.create') }}" class="btn btn-sm btn-primary mt-2" style="background: var(--navy); border-color: var(--navy); border-radius: 8px;">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Regulasi Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection